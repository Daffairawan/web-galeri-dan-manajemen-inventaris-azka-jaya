<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AzkaJayaSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_correctly(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Rasa Khas Lampung');
        $this->get('/katalog')->assertStatus(200)->assertSee('Katalog Produk');
        $this->get('/tentang-kami')->assertStatus(200)->assertSee('Tentang Toko Oleh-Oleh Azka Jaya');
        $this->get('/kontak')->assertStatus(200)->assertSee('Lokasi &amp; Informasi Kontak', false);
    }

    public function test_catalog_search_category_filter_and_product_detail(): void
    {
        $this->get('/katalog?search=Cokelat')
            ->assertStatus(200)
            ->assertSee('Keripik Pisang Kepok Cokelat Lumer');

        $this->get('/katalog?category=kopi-lampung')
            ->assertStatus(200)
            ->assertSee('Kopi Robusta Petik Merah Liwa 250g');

        $this->get('/katalog?price_range=above_50')
            ->assertStatus(200)
            ->assertSee('Dompet Tenun Tapis Lampung');

        $this->get('/produk/keripik-pisang-kepok-cokelat-lumer')
            ->assertStatus(200)
            ->assertSee('Keripik Pisang Kepok Cokelat Lumer')
            ->assertSee('Cokelat Lumer');
    }

    public function test_guest_and_non_admin_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->post('/login', [
            'login' => 'admin@azkajaya.id',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Grafik Barang Masuk');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_crud_category_and_product_preserving_history(): void
    {
        $admin = User::where('email', 'admin@azkajaya.id')->firstOrFail();
        $this->actingAs($admin);

        // Create Category
        $this->post('/admin/categories', [
            'name' => 'Oleh-Oleh Premium',
            'description' => 'Paket hantaran premium khas Lampung',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('name', 'Oleh-Oleh Premium')->firstOrFail();

        // Create Product
        $this->post('/admin/products', [
            'category_id' => $category->id,
            'code' => 'PRM-001',
            'name' => 'Paket Hampers Siger',
            'description' => 'Paket lengkap oleh-oleh Lampung.',
            'price' => 150000,
            'stock' => 100,
            'min_stock' => 10,
            'variant' => 'Reguler, Eksklusif',
            'weight' => '1 kg',
            'shelf_life' => '3 Bulan',
            'is_active' => '1',
        ])->assertRedirect('/admin/products');

        $product = Product::where('code', 'PRM-001')->firstOrFail();
        $this->assertEquals(100, $product->stock);

        // Edit Product
        $this->put("/admin/products/{$product->id}", [
            'category_id' => $category->id,
            'code' => 'PRM-001',
            'name' => 'Paket Hampers Siger Spesial',
            'description' => 'Paket lengkap oleh-oleh Lampung edisi spesial.',
            'price' => 165000,
            'min_stock' => 10,
            'is_active' => '1',
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Paket Hampers Siger Spesial',
            'price' => 165000,
        ]);

        // Record Stock In before deleting
        $this->post('/admin/barang-masuk', [
            'transaction_number' => 'TRX-TEST-IN-001',
            'date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 50,
            'description' => 'Tambah stok awal',
        ])->assertRedirect('/admin/barang-masuk');

        $product->refresh();
        $this->assertEquals(150, $product->stock);

        // Delete Product (soft delete)
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/admin/products');
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        // History still intact and viewable
        $this->get('/admin/riwayat')
            ->assertStatus(200)
            ->assertSee('TRX-TEST-IN-001')
            ->assertSee('Paket Hampers Siger Spesial');
    }

    public function test_stock_in_out_logic_and_negative_stock_prevention(): void
    {
        $admin = User::where('email', 'admin@azkajaya.id')->firstOrFail();
        $this->actingAs($admin);

        $product = Product::where('code', 'KP-CKL-001')->firstOrFail();
        $initialStock = $product->stock; // 42

        // Stock In +50
        $this->post('/admin/barang-masuk', [
            'transaction_number' => 'TRX-LOGIC-IN-01',
            'date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 50,
            'description' => 'Restok pengujian',
        ])->assertRedirect('/admin/barang-masuk');

        $product->refresh();
        $this->assertEquals($initialStock + 50, $product->stock);

        // Duplicate transaction number rejected
        $this->post('/admin/barang-masuk', [
            'transaction_number' => 'TRX-LOGIC-IN-01',
            'date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 10,
        ])->assertSessionHasErrors('transaction_number');

        // Stock Out -30
        $this->post('/admin/barang-keluar', [
            'transaction_number' => 'TRX-LOGIC-OUT-01',
            'date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 30,
            'description' => 'Penjualan pengujian',
        ])->assertRedirect('/admin/barang-keluar');

        $product->refresh();
        $this->assertEquals($initialStock + 20, $product->stock);

        // Exceeding stock rejected (cannot become negative)
        $this->post('/admin/barang-keluar', [
            'transaction_number' => 'TRX-LOGIC-OUT-02',
            'date' => now()->toDateString(),
            'product_id' => $product->id,
            'quantity' => 9999,
            'description' => 'Melebihi stok',
        ])->assertSessionHasErrors('quantity');

        $product->refresh();
        $this->assertEquals($initialStock + 20, $product->stock);
        $this->assertDatabaseMissing('stock_transactions', [
            'transaction_number' => 'TRX-LOGIC-OUT-02',
        ]);
    }

    public function test_reports_export_and_settings(): void
    {
        $admin = User::where('email', 'admin@azkajaya.id')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin/laporan')->assertStatus(200)->assertSee('Laporan Transaksi Inventaris');

        $csvResponse = $this->get('/admin/laporan/export-csv');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));

        $this->put('/admin/pengaturan', [
            'store_name' => 'Azka Jaya Lampung',
            'store_tagline' => 'Toko Oleh-Oleh Khas Lampung',
            'store_description' => 'Deskripsi toko terbarui.',
            'address' => 'Jl. Raden Intan No. 45, Bandar Lampung',
            'whatsapp' => '+62 812-7890-4455',
            'email' => 'halo@azkajaya.id',
            'opening_hours' => '08.00 - 21.00 WIB',
        ])->assertRedirect('/admin/pengaturan');

        $this->assertDatabaseHas('store_settings', [
            'key' => 'store_name',
            'value' => 'Azka Jaya Lampung',
        ]);
    }
}
