<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardSalesChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_aggregated_sales_for_the_last_six_months(): void
    {
        $this->freezeTime();
        $today = now()->startOfDay();
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->createSale($admin, $today->copy()->setTime(9, 0), 15_000, 'INV-CHART-001');
        $this->createSale($admin, $today->copy()->setTime(10, 0), 25_000, 'INV-CHART-002');
        $this->createSale($admin, $today->copy()->startOfMonth()->subDay()->setTime(11, 0), 20_000, 'INV-CHART-003');
        $this->createSale($admin, $today->copy()->startOfMonth()->subMonths(6)->addDays(29)->setTime(12, 0), 90_000, 'INV-CHART-004');

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('salesChart', function (array $chart): bool {
                return count($chart) === 6
                    && $chart[0]['amount'] === 0.0
                    && $chart[4]['amount'] === 20_000.0
                    && $chart[5]['amount'] === 40_000.0
                    && $chart[5]['height'] === 100.0;
            })
            ->assertViewHas('salesChartTotal', 60_000.0)
            ->assertViewHas('salesChartHasData', true)
            ->assertSeeText('Tren penjualan')
            ->assertSeeText('Total periode');
    }

    public function test_dashboard_shows_an_empty_state_when_the_period_has_no_sales(): void
    {
        $this->freezeTime();
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('salesChartHasData', false)
            ->assertViewHas('salesChart', function (array $chart): bool {
                return count($chart) === 6
                    && array_sum(array_column($chart, 'amount')) === 0.0;
            })
            ->assertSeeText('Belum ada transaksi penjualan selama enam bulan terakhir.');
    }

    public function test_staff_dashboard_only_uses_the_authenticated_staff_sales(): void
    {
        $this->freezeTime();
        $today = now()->startOfDay();
        $staff = User::factory()->create([
            'role' => 'staff',
            'status' => 'active',
        ]);
        $otherStaff = User::factory()->create([
            'role' => 'staff',
            'status' => 'active',
        ]);

        $staffSale = $this->createSale($staff, $today->copy()->setTime(9, 0), 15_000, 'INV-STAFF-001');
        $this->createSale($otherStaff, $today->copy()->setTime(10, 0), 50_000, 'INV-OTHER-001');

        $response = $this->actingAs($staff)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard.staff')
            ->assertViewHas('todaySalesAmount', fn ($amount): bool => (float) $amount === 15_000.0)
            ->assertViewHas('todaySalesCount', 1)
            ->assertViewHas('recentSales', fn ($sales): bool => $sales->count() === 1 && $sales->first()->is($staffSale))
            ->assertSee('INV-STAFF-001', false)
            ->assertDontSee('INV-OTHER-001', false);
    }

    private function createSale(User $user, Carbon $saleDate, int $amount, string $invoiceNumber): Sale
    {
        return Sale::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => $user->id,
            'sale_date' => $saleDate,
            'total_amount' => $amount,
            'paid_amount' => $amount,
            'change_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);
    }
}
