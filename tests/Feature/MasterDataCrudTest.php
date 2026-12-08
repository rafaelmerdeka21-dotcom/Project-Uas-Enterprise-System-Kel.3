<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    }

    public function test_category_crud(): void
    {
        $response = $this->actingAs($this->admin)->post(route('categories.store'), [
            'code' => 'CAT-NEW',
            'name' => 'Kategori Baru',
            'description' => 'Deskripsi Kategori',
        ]);
        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['code' => 'CAT-NEW']);

        $category = Category::where('code', 'CAT-NEW')->first();

        $this->actingAs($this->admin)->put(route('categories.update', $category), [
            'code' => 'CAT-NEW',
            'name' => 'Kategori Diperbarui',
            'description' => 'Deskripsi Baru',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Kategori Diperbarui']);

        $this->actingAs($this->admin)->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_supplier_crud(): void
    {
        $response = $this->actingAs($this->admin)->post(route('suppliers.store'), [
            'code' => 'SUP-NEW',
            'name' => 'Pemasok Mandiri',
            'phone' => '081234567890',
            'email' => 'mandiri@supplier.test',
            'address' => 'Jl. Pemasok No. 1',
        ]);
        $response->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['code' => 'SUP-NEW']);

        $supplier = Supplier::where('code', 'SUP-NEW')->first();

        $this->actingAs($this->admin)->put(route('suppliers.update', $supplier), [
            'code' => 'SUP-NEW',
            'name' => 'Pemasok Mandiri Perkasa',
            'phone' => '081234567899',
            'email' => 'mandiri@supplier.test',
            'address' => 'Jl. Pemasok No. 2',
        ])->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('suppliers', ['name' => 'Pemasok Mandiri Perkasa']);

        $this->actingAs($this->admin)->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_customer_crud(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'code' => 'CUST-NEW',
            'name' => 'Pelanggan Setia',
            'phone' => '081234567888',
            'email' => 'setia@customer.test',
            'address' => 'Jl. Mawar No. 10',
        ]);
        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['code' => 'CUST-NEW']);

        $customer = Customer::where('code', 'CUST-NEW')->first();

        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'code' => 'CUST-NEW',
            'name' => 'Pelanggan Sangat Setia',
            'phone' => '081234567888',
            'email' => 'setia@customer.test',
            'address' => 'Jl. Mawar No. 12',
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['name' => 'Pelanggan Sangat Setia']);

        $this->actingAs($this->admin)->delete(route('customers.destroy', $customer))
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_product_crud(): void
    {
        $category = Category::create(['code' => 'CAT-ELK', 'name' => 'Elektronik']);

        $response = $this->actingAs($this->admin)->post(route('products.store'), [
            'category_id' => $category->id,
            'code' => 'PRD-NEW-01',
            'name' => 'Kabel Type-C 100W',
            'description' => 'Fast charging cable',
            'purchase_price' => 25000,
            'selling_price' => 45000,
            'stock' => 15,
            'min_stock' => 5,
            'unit' => 'pcs',
        ]);
        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['code' => 'PRD-NEW-01', 'stock' => 15]);

        $this->assertDatabaseHas('stock_movements', [
            'reference_type' => 'initial',
            'quantity' => 15,
            'type' => 'in',
        ]);

        $product = Product::where('code', 'PRD-NEW-01')->first();

        $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'code' => 'PRD-NEW-01',
            'name' => 'Kabel Type-C 100W Braided',
            'purchase_price' => 27000,
            'selling_price' => 50000,
            'min_stock' => 5,
            'unit' => 'pcs',
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Kabel Type-C 100W Braided']);

        $this->actingAs($this->admin)->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_image_update_stores_new_image_and_deletes_previous_managed_image(): void
    {
        config(['filesystems.product_images_disk' => 's3']);
        Storage::fake('s3');
        Storage::disk('s3')->put('products/previous.jpg', 'previous image');

        $category = Category::create(['code' => 'CAT-IMG', 'name' => 'Foto']);
        $product = Product::create([
            'category_id' => $category->id,
            'code' => 'PRD-IMG-01',
            'name' => 'Produk Foto',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'products/previous.jpg',
        ]);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'code' => $product->code,
            'name' => $product->name,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => UploadedFile::fake()->image('replacement.jpg'),
        ]);

        $response->assertRedirect(route('products.index'));
        $product->refresh();

        $this->assertNotSame('products/previous.jpg', $product->image);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'image' => $product->image]);
        Storage::disk('s3')->assertExists($product->image);
        Storage::disk('s3')->assertMissing('products/previous.jpg');
        $this->assertSame(Storage::disk('s3')->url($product->image), $product->imageUrl());
    }

    public function test_product_image_update_accepts_png_at_five_megabytes(): void
    {
        config(['filesystems.product_images_disk' => 's3']);
        Storage::fake('s3');

        $product = Product::create([
            'code' => 'PRD-IMG-05',
            'name' => 'Produk PNG',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
        ]);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'code' => $product->code,
            'name' => $product->name,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => UploadedFile::fake()->image('product.png')->size(5120),
        ]);

        $response->assertRedirect(route('products.index'));
        Storage::disk('s3')->assertExists($product->fresh()->image);
    }

    public function test_product_image_over_five_megabytes_is_rejected_without_replacing_existing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/existing.jpg', 'existing image');

        $product = Product::create([
            'code' => 'PRD-IMG-06',
            'name' => 'Produk Batas Ukuran',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'products/existing.jpg',
        ]);

        $response = $this->actingAs($this->admin)
            ->followingRedirects()
            ->from(route('products.edit', $product))
            ->put(route('products.update', $product), [
                'code' => $product->code,
                'name' => $product->name,
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 1,
                'unit' => 'pcs',
                'image' => UploadedFile::fake()->image('too-large.jpg')->size(5121),
            ]);

        $response->assertOk()
            ->assertSee('Ukuran gambar maksimal 5 MB.');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Batas Ukuran',
            'image' => 'products/existing.jpg',
        ]);
        Storage::disk('public')->assertExists('products/existing.jpg');
    }

    public function test_svg_product_image_is_rejected(): void
    {
        $product = Product::create([
            'code' => 'PRD-IMG-07',
            'name' => 'Produk Tanpa SVG',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
        ]);

        $response = $this->actingAs($this->admin)
            ->followingRedirects()
            ->from(route('products.edit', $product))
            ->put(route('products.update', $product), [
                'code' => $product->code,
                'name' => $product->name,
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 1,
                'unit' => 'pcs',
                'image' => UploadedFile::fake()->createWithContent(
                    'vector.svg',
                    '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
                ),
            ]);

        $response->assertOk()
            ->assertSee('Berkas gambar harus berupa foto valid.');
    }

    public function test_jpeg_content_with_svg_extension_is_rejected(): void
    {
        $product = Product::create([
            'code' => 'PRD-IMG-08',
            'name' => 'Produk Ekstensi Tidak Sesuai',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
        ]);
        $fakeJpeg = UploadedFile::fake()->image('product.jpg');
        $renamedSvg = new UploadedFile($fakeJpeg->getPathname(), 'product.svg', 'image/jpeg', null, true);

        $response = $this->actingAs($this->admin)
            ->followingRedirects()
            ->from(route('products.edit', $product))
            ->put(route('products.update', $product), [
                'code' => $product->code,
                'name' => $product->name,
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 1,
                'unit' => 'pcs',
                'image' => $renamedSvg,
            ]);

        $response->assertOk()
            ->assertSee('Format foto harus JPG, PNG, atau WEBP.');
    }

    public function test_product_update_without_an_image_keeps_the_existing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/existing.jpg', 'existing image');

        $product = Product::create([
            'code' => 'PRD-IMG-02',
            'name' => 'Produk Tetap',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'products/existing.jpg',
        ]);

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'code' => $product->code,
            'name' => 'Produk Tetap Diperbarui',
            'purchase_price' => 10000,
            'selling_price' => 16000,
            'min_stock' => 1,
            'unit' => 'pcs',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Tetap Diperbarui',
            'image' => 'products/existing.jpg',
        ]);
        Storage::disk('public')->assertExists('products/existing.jpg');
    }

    public function test_invalid_product_image_shows_validation_error_and_preserves_existing_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/existing.jpg', 'existing image');

        $product = Product::create([
            'code' => 'PRD-IMG-03',
            'name' => 'Produk Dengan Foto',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'products/existing.jpg',
        ]);

        $response = $this->actingAs($this->admin)
            ->followingRedirects()
            ->from(route('products.edit', $product))
            ->put(route('products.update', $product), [
                'code' => $product->code,
                'name' => $product->name,
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 1,
                'unit' => 'pcs',
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ]);

        $response->assertOk()
            ->assertSee('Berkas gambar harus berupa foto valid.');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'image' => 'products/existing.jpg']);
        Storage::disk('public')->assertExists('products/existing.jpg');
    }

    public function test_product_image_storage_exception_shows_validation_error_without_updating_product(): void
    {
        config(['filesystems.product_images_disk' => 'unconfigured']);

        $product = Product::create([
            'code' => 'PRD-IMG-04',
            'name' => 'Produk Tetap Saat Storage Gagal',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'uploads/products/existing.jpg',
        ]);

        $response = $this->actingAs($this->admin)
            ->followingRedirects()
            ->from(route('products.edit', $product))
            ->put(route('products.update', $product), [
                'code' => $product->code,
                'name' => 'Nama Tidak Boleh Tersimpan',
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 1,
                'unit' => 'pcs',
                'image' => UploadedFile::fake()->image('replacement.jpg'),
            ]);

        $response->assertOk()
            ->assertSee('Foto produk gagal disimpan. Periksa konfigurasi penyimpanan foto, lalu coba lagi.');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Tetap Saat Storage Gagal',
            'image' => 'uploads/products/existing.jpg',
        ]);
    }

    public function test_product_detail_route_returns_method_not_allowed_without_show_action(): void
    {
        $product = Product::create([
            'code' => 'PRD-NO-SHOW',
            'name' => 'Produk Tanpa Halaman Detail',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
        ]);

        $this->actingAs($this->admin)
            ->get('/products/'.$product->id)
            ->assertMethodNotAllowed();
    }

    public function test_product_edit_keeps_legacy_public_image_url(): void
    {
        $product = Product::create([
            'code' => 'PRD-LEGACY-IMG',
            'name' => 'Produk Dengan Foto Lama',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
            'image' => 'uploads/products/legacy.jpg',
        ]);

        $this->actingAs($this->admin)
            ->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee(asset('uploads/products/legacy.jpg'), false);
    }

    public function test_user_management_crud(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasirbaru@ems.test',
            'password' => 'password123',
            'role' => 'staff',
            'phone' => '081299990000',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'kasirbaru@ems.test', 'role' => 'staff']);

        $user = User::where('email', 'kasirbaru@ems.test')->first();

        $this->actingAs($this->admin)->put(route('users.update', $user), [
            'name' => 'Kasir Baru Senior',
            'email' => 'kasirbaru@ems.test',
            'role' => 'admin',
            'phone' => '081299990000',
            'status' => 'active',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['name' => 'Kasir Baru Senior', 'role' => 'admin']);

        // Admin cannot delete himself
        $this->actingAs($this->admin)->delete(route('users.destroy', $this->admin))
            ->assertSessionHas('error');

        // Delete user
        $this->actingAs($this->admin)->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
