<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_receives_answer_using_gemini_read_tools(): void
    {
        $this->freezeTime();

        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        Product::create([
            'code' => 'PRD-AI-001',
            'name' => 'Kopi Arabika',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 2,
            'min_stock' => 5,
            'unit' => 'pcs',
        ]);

        Sale::create([
            'invoice_number' => 'INV-AI-001',
            'user_id' => $admin->id,
            'sale_date' => now(),
            'total_amount' => 125000,
            'paid_amount' => 125000,
            'change_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'functionCall' => [
                                'name' => 'search_products',
                                'args' => ['stock_status' => 'low'],
                            ],
                        ]],
                    ],
                ]],
            ])
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Stok Kopi Arabika menipis (sisa 2 pcs, minimum 5 pcs).',
                        ]],
                    ],
                ]],
            ]);

        $response = $this->actingAs($admin)->postJson(route('admin.assistant.store'), [
            'message' => 'Barang apa yang stoknya menipis?',
        ]);

        $response->assertOk()
            ->assertJsonPath('answer', 'Stok Kopi Arabika menipis (sisa 2 pcs, minimum 5 pcs).')
            ->assertJsonCount(0, 'pending_actions');

        Http::assertSent(function (Request $request): bool {
            return str_contains($request->url(), 'generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent')
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key');
        });
    }

    public function test_write_action_requires_admin_confirmation_before_mutating_database(): void
    {
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $product = Product::create([
            'code' => 'PRD-OPN-01',
            'name' => 'Gula Pasir',
            'purchase_price' => 12000,
            'selling_price' => 16000,
            'stock' => 10,
            'min_stock' => 3,
            'unit' => 'kg',
        ]);

        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'functionCall' => [
                                'name' => 'adjust_stock',
                                'args' => [
                                    'product_id' => $product->id,
                                    'physical_stock' => 8,
                                    'reason' => 'Opname gudang pagi',
                                ],
                            ],
                        ]],
                    ],
                ]],
            ])
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Usulan penyesuaian stok Gula Pasir sudah disiapkan. Silakan konfirmasi.',
                        ]],
                    ],
                ]],
            ]);

        $response = $this->actingAs($admin)->postJson(route('admin.assistant.store'), [
            'message' => 'Sesuaikan stok Gula Pasir jadi 8 kg karena opname gudang pagi.',
        ]);

        $response->assertOk()
            ->assertJsonCount(1, 'pending_actions')
            ->assertJsonPath('pending_actions.0.title', 'Penyesuaian Stok (Opname)');

        // Database must NOT be mutated before confirmation
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
        $this->assertDatabaseCount('stock_movements', 0);

        $token = $response->json('pending_actions.0.action_token');

        $confirmResponse = $this->actingAs($admin)->postJson(route('admin.assistant.confirm'), [
            'action_token' => $token,
            'decision' => 'confirm',
        ]);

        $confirmResponse->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('canceled', false);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity' => 2,
            'stock_before' => 10,
            'stock_after' => 8,
        ]);
    }

    public function test_admin_can_cancel_pending_write_action_without_database_changes(): void
    {
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'functionCall' => [
                                'name' => 'create_category',
                                'args' => [
                                    'code' => 'CAT-NEW',
                                    'name' => 'Minuman',
                                ],
                            ],
                        ]],
                    ],
                ]],
            ])
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Silakan konfirmasi pembuatan kategori Minuman.',
                        ]],
                    ],
                ]],
            ]);

        $response = $this->actingAs($admin)->postJson(route('admin.assistant.store'), [
            'message' => 'Tambahkan kategori Minuman kode CAT-NEW',
        ]);

        $token = $response->json('pending_actions.0.action_token');

        $this->actingAs($admin)->postJson(route('admin.assistant.confirm'), [
            'action_token' => $token,
            'decision' => 'cancel',
        ])
            ->assertOk()
            ->assertJsonPath('canceled', true);

        $this->assertSame(0, Category::count());
    }

    public function test_admin_dashboard_shows_gemini_setup_state_when_api_key_is_missing(): void
    {
        config(['services.gemini.api_key' => null]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSeeText('Asisten pengelolaan AI')
            ->assertSeeText('GEMINI_API_KEY');
    }

    public function test_staff_is_forbidden_from_using_admin_assistant_and_does_not_see_drawer(): void
    {
        Http::preventStrayRequests();

        $staff = User::factory()->create([
            'role' => 'staff',
            'status' => 'active',
        ]);

        $this->actingAs($staff)
            ->postJson(route('admin.assistant.store'), ['message' => 'Ringkas stok'])
            ->assertForbidden();

        $this->actingAs($staff)
            ->getJson(route('admin.assistant.history'))
            ->assertForbidden();

        $this->actingAs($staff)
            ->postJson(route('admin.assistant.confirm'), ['action_token' => 'abc', 'decision' => 'confirm'])
            ->assertForbidden();

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('data-assistant-drawer-root', false);

        Http::assertNothingSent();
    }

    public function test_guest_is_unauthenticated_from_admin_assistant(): void
    {
        Http::preventStrayRequests();

        $this->postJson(route('admin.assistant.store'), ['message' => 'Ringkas stok'])
            ->assertUnauthorized();

        Http::assertNothingSent();
    }

    public function test_assistant_rejects_empty_and_overlong_questions(): void
    {
        Http::preventStrayRequests();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.assistant.store'), ['message' => ' '])
            ->assertUnprocessable()
            ->assertInvalid(['message']);

        $this->actingAs($admin)
            ->postJson(route('admin.assistant.store'), ['message' => str_repeat('a', 1201)])
            ->assertUnprocessable()
            ->assertInvalid(['message' => 'Pertanyaan maksimal 1.200 karakter.']);

        Http::assertNothingSent();
    }

    public function test_assistant_returns_service_unavailable_when_api_key_is_missing(): void
    {
        config(['services.gemini.api_key' => null]);
        Http::preventStrayRequests();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.assistant.store'), ['message' => 'Ringkas penjualan hari ini'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Asisten AI belum aktif. Admin perlu mengatur GEMINI_API_KEY.');

        Http::assertNothingSent();
    }

    public function test_assistant_hides_gemini_error_details_when_provider_rejects_request(): void
    {
        config(['services.gemini.api_key' => 'invalid-test-key']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['status' => 'PERMISSION_DENIED', 'message' => 'secret error detail'],
            ], 403),
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.assistant.store'), ['message' => 'Ringkas penjualan hari ini']);

        $response->assertStatus(502)
            ->assertJsonPath('message', 'Asisten AI gagal memproses permintaan. Periksa konfigurasi Gemini.')
            ->assertDontSee('secret error detail')
            ->assertDontSee('PERMISSION_DENIED');
    }

    public function test_assistant_returns_service_unavailable_when_gemini_connection_fails(): void
    {
        config(['services.gemini.api_key' => 'test-gemini-key']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::failedConnection(),
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.assistant.store'), ['message' => 'Ringkas penjualan hari ini'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan asisten AI tidak dapat dijangkau saat ini. Coba lagi nanti.');
    }
}
