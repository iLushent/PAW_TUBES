<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** Memastikan route, view, kolom, dan alur transaksi saling cocok tanpa error. */
class SinkronisasiTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;
    private User $pembeli;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->owner = User::where('email', 'owner@pisangijo.test')->firstOrFail();
        $this->staff = User::where('email', 'staf@pisangijo.test')->firstOrFail();
        $this->pembeli = User::where('email', 'pembeli@pisangijo.test')->firstOrFail();
    }

    // ---------- enum & konstanta ----------

    public function test_enum_status_sama_dengan_konstanta_order(): void
    {
        $this->assertSame(Order::STATUSES, OrderStatus::options());
    }

    public function test_aturan_perpindahan_status(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Diproses));
        $this->assertTrue(OrderStatus::Diproses->canTransitionTo(OrderStatus::Selesai));
        $this->assertFalse(OrderStatus::Pending->canTransitionTo(OrderStatus::Selesai));
        $this->assertSame([], OrderStatus::Selesai->nextStatuses());
        $this->assertSame([], OrderStatus::Dibatalkan->nextStatuses());
    }

    // ---------- semua halaman GET terbuka tanpa error ----------

    public function test_semua_route_get_tanpa_parameter_tidak_error_untuk_tiap_role(): void
    {
        $uris = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()) && ! str_contains($r->uri(), '{') && ! str_starts_with($r->uri(), 'up') && ! str_starts_with($r->uri(), 'storage'))
            ->map(fn ($r) => '/'.ltrim($r->uri(), '/'))
            ->unique()->values();

        $this->assertGreaterThan(10, $uris->count());

        foreach ([null, $this->pembeli, $this->staff, $this->owner] as $user) {
            $user ? $this->actingAs($user) : auth()->logout();
            foreach ($uris as $uri) {
                $res = $this->get($uri);
                $this->assertLessThan(500, $res->getStatusCode(), ($user?->role ?? 'guest')." {$uri} -> ".$res->getStatusCode());
            }
        }
    }

    public function test_halaman_dengan_parameter_terbuka(): void
    {
        $order = Order::where('user_id', $this->pembeli->id)->first();
        $product = Product::first();

        $this->get('/menu/'.$product->id)->assertOk();

        $this->actingAs($this->pembeli)->get('/pesanan/'.$order->id)->assertOk();

        $staffOrder = Order::where('staff_id', $this->staff->id)->whereDate('created_at', today())->first()
            ?? Order::first();
        $this->actingAs($this->owner)->get('/staff/pesanan/'.$staffOrder->id)->assertOk();
        $this->actingAs($this->owner)->get('/admin/products/'.$product->id.'/edit')->assertOk();
        $this->actingAs($this->owner)->get('/admin/users/'.$this->staff->id.'/edit')->assertOk();
        // form harus punya tag <form> dengan action yang benar (bukan cuma 200 OK)
        $this->actingAs($this->owner)->get('/admin/products/create')->assertOk()
            ->assertSee('action="'.route('admin.products.store').'"', false)->assertSee('Simpan produk');
        $this->actingAs($this->owner)->get('/admin/products/'.$product->id.'/edit')->assertSee('name="_method" value="PUT"', false);
        $this->actingAs($this->owner)->get('/admin/users/create')->assertOk()
            ->assertSee('action="'.route('admin.users.store').'"', false)->assertSee('Simpan pengguna');
        $this->actingAs($this->owner)->get('/admin/users/'.$this->staff->id.'/edit')->assertSee('name="_method" value="PUT"', false);
        $this->actingAs($this->owner)->get('/staff/pesanan/export-pdf')->assertOk();
        $this->actingAs($this->owner)->get('/admin/laporan/export-pdf')->assertOk();
        $this->actingAs($this->owner)->get('/admin/laporan/export')->assertOk();
    }

    // ---------- login & hak akses ----------

    public function test_login_tiap_role_menuju_halaman_yang_benar(): void
    {
        $this->post('/login', ['email' => 'owner@pisangijo.test', 'password' => 'Owner1234'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect('/admin');
        $this->post('/logout');

        $this->post('/login', ['email' => 'staf@pisangijo.test', 'password' => 'Staf1234']);
        $this->get('/dashboard')->assertRedirect('/staff/pesanan');
        $this->post('/logout');

        $this->post('/login', ['email' => 'pembeli@pisangijo.test', 'password' => 'Pembeli1234']);
        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_login_salah_dan_validasi(): void
    {
        $this->post('/login', ['email' => 'owner@pisangijo.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_hak_akses_dibedakan_per_role(): void
    {
        $this->actingAs($this->pembeli)->get('/admin')->assertForbidden();
        $this->actingAs($this->pembeli)->get('/staff/pesanan')->assertForbidden();
        $this->actingAs($this->staff)->get('/admin')->assertForbidden();
        $this->actingAs($this->staff)->get('/admin/users')->assertForbidden();
        $this->actingAs($this->staff)->get('/staff/pesanan')->assertOk();
        $this->actingAs($this->owner)->get('/admin/users')->assertOk();
        $this->actingAs($this->staff)->get('/keranjang')->assertForbidden();
    }

    public function test_registrasi_pembeli(): void
    {
        $this->post('/daftar', [
            'name' => 'Budi', 'email' => 'budi@test.id', 'phone' => '081234567890',
            'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123',
        ])->assertRedirect('/menu');

        $this->assertSame('pembeli', User::where('email', 'budi@test.id')->value('role'));
    }

    // ---------- keranjang & checkout (pembeli) ----------

    public function test_pembeli_keranjang_checkout_dan_batal(): void
    {
        $p = Product::where('stock', '>', 5)->first();
        $stokAwal = $p->stock;

        $this->actingAs($this->pembeli);
        $this->post('/keranjang/'.$p->id, ['quantity' => 2])->assertSessionHasNoErrors();
        $this->get('/keranjang')->assertOk()->assertSee($p->name);
        $this->get('/checkout')->assertOk();

        $this->post('/checkout', [
            'phone' => '081234567890', 'address' => 'Jl. Uji No. 1',
            'pickup_date' => today()->toDateString(), 'payment_method' => 'tunai',
        ])->assertSessionHasNoErrors();

        $order = Order::latest('id')->first();
        $this->assertSame('pending', $order->status);
        $this->assertSame($p->price * 2, $order->total);
        $this->assertSame($stokAwal - 2, $p->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['order_id' => $order->id, 'type' => 'out', 'quantity' => 2]);

        $this->get('/pesanan')->assertOk();
        $this->get('/pesanan/'.$order->id)->assertOk();

        $this->post('/pesanan/'.$order->id.'/batal')->assertSessionHas('success');
        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame($stokAwal, $p->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['order_id' => $order->id, 'type' => 'in']);
        $this->assertSame($this->pembeli->id, $order->fresh()->cancelled_by);
    }

    // ---------- input pesanan oleh staf + alur status ----------

    public function test_staf_input_pesanan_dan_ubah_status(): void
    {
        $p = Product::where('stock', '>', 5)->first();
        $stokAwal = $p->stock;

        $this->actingAs($this->staff);
        $this->get('/staff/pesanan/input-baru')->assertOk();

        $this->post('/staff/pesanan/input-baru', [
            'customer_name' => 'Pelanggan Uji', 'payment_method' => 'tunai',
            'payment_status' => 'lunas', 'status' => 'pending',
            'items' => [$p->id => 3],
        ])->assertRedirect('/staff/pesanan')->assertSessionHasNoErrors();

        $order = Order::latest('id')->first();
        $this->assertSame($p->price * 3, $order->total);
        $this->assertSame($this->staff->id, $order->staff_id);
        $this->assertSame($stokAwal - 3, $p->fresh()->stock);
        $this->assertSame(1, $order->items()->count());

        $this->get('/staff/pesanan/'.$order->id)->assertOk();
        $this->get('/staff/pesanan')->assertOk()->assertSee($order->code);

        // pending -> selesai ditolak
        $this->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'selesai'])->assertSessionHas('error');
        $this->assertSame('pending', $order->fresh()->status);

        $this->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'diproses'])->assertSessionHas('success');
        $this->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'selesai'])->assertSessionHas('success');
        $this->assertSame('selesai', $order->fresh()->status);

        // status akhir tidak bisa diubah lagi
        $this->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'dibatalkan'])->assertSessionHas('error');

        $this->patch('/staff/pesanan/'.$order->id.'/pembayaran', ['payment_status' => 'belum_bayar'])->assertSessionHas('success');
    }

    public function test_staf_batalkan_pesanan_stok_kembali_dan_tercatat(): void
    {
        $p = Product::where('stock', '>', 5)->first();
        $stokAwal = $p->stock;

        $this->actingAs($this->staff)->post('/staff/pesanan/input-baru', [
            'customer_name' => 'Uji Batal', 'payment_method' => 'transfer',
            'payment_status' => 'belum_bayar', 'status' => 'diproses', 'items' => [$p->id => 4],
        ])->assertSessionHasNoErrors();
        $order = Order::latest('id')->first();

        $this->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'dibatalkan', 'cancel_reason' => 'Pelanggan batal'])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('dibatalkan', $order->status);
        $this->assertSame($stokAwal, $p->fresh()->stock);
        $this->assertSame($this->staff->id, $order->cancelled_by);
        $this->assertNotNull($order->cancelled_at);
        $this->assertSame('Pelanggan batal', $order->cancel_reason);
        $this->assertSame(2, StockMovement::where('order_id', $order->id)->count());
    }

    public function test_validasi_input_pesanan(): void
    {
        $p = Product::where('stock', '>', 0)->first();
        $this->actingAs($this->staff);

        // tidak ada item > 0
        $this->post('/staff/pesanan/input-baru', [
            'customer_name' => 'X', 'payment_method' => 'tunai', 'payment_status' => 'lunas',
            'status' => 'pending', 'items' => [$p->id => 0],
        ])->assertSessionHasErrors('items');

        // stok tidak cukup
        $this->post('/staff/pesanan/input-baru', [
            'customer_name' => 'X', 'payment_method' => 'tunai', 'payment_status' => 'lunas',
            'status' => 'pending', 'items' => [$p->id => $p->stock + 1],
        ])->assertSessionHasErrors('items');

        // nama kosong
        $this->post('/staff/pesanan/input-baru', [
            'payment_method' => 'tunai', 'payment_status' => 'lunas', 'status' => 'pending', 'items' => [$p->id => 1],
        ])->assertSessionHasErrors('customer_name');

        // status awal dibatalkan ditolak
        $this->post('/staff/pesanan/input-baru', [
            'customer_name' => 'X', 'payment_method' => 'tunai', 'payment_status' => 'lunas',
            'status' => 'dibatalkan', 'items' => [$p->id => 1],
        ])->assertSessionHasErrors('status');
    }

    public function test_staf_tidak_bisa_membuka_pesanan_staf_lain_atau_hari_lain(): void
    {
        $lama = Order::whereDate('created_at', '<', today())->first();
        $this->actingAs($this->staff)->get('/staff/pesanan/'.$lama->id)->assertForbidden();
    }

    // ---------- admin: produk, kategori, pengguna, laporan ----------

    public function test_owner_crud_produk_dan_kategori(): void
    {
        $this->actingAs($this->owner);
        $cat = Category::first();

        $this->post('/admin/products', [
            'name' => 'Produk Uji', 'category_id' => $cat->id, 'price' => 10000, 'cost_price' => 5000, 'stock' => 12,
        ])->assertRedirect('/admin/products');
        $product = Product::where('name', 'Produk Uji')->firstOrFail();

        $this->put('/admin/products/'.$product->id, [
            'name' => 'Produk Uji 2', 'category_id' => $cat->id, 'price' => 11000, 'cost_price' => 5000, 'stock' => 10, 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame(11000, $product->fresh()->price);

        $this->get('/admin/products?q=Uji&stok=menipis')->assertOk();
        $this->delete('/admin/products/'.$product->id)->assertRedirect('/admin/products');
        $this->assertNull(Product::find($product->id));

        $this->get('/admin/categories')->assertOk();
        $this->post('/admin/categories', ['name' => 'Kategori Uji'])->assertSessionHasNoErrors();
        $k = Category::where('name', 'Kategori Uji')->firstOrFail();
        $this->put('/admin/categories/'.$k->id, ['name' => 'Kategori Uji 2'])->assertSessionHasNoErrors();
        $this->delete('/admin/categories/'.$k->id)->assertSessionHasNoErrors();
    }

    public function test_owner_kelola_pengguna(): void
    {
        $this->actingAs($this->owner);

        $this->post('/admin/users', [
            'name' => 'Kasir Baru', 'email' => 'kasir@test.id', 'phone' => '081234567891',
            'role' => 'staff', 'password' => 'Kasir12345',
        ])->assertRedirect('/admin/users');
        $u = User::where('email', 'kasir@test.id')->firstOrFail();

        // email duplikat
        $this->post('/admin/users', ['name' => 'X', 'email' => 'kasir@test.id', 'role' => 'staff', 'password' => 'Kasir12345'])
            ->assertSessionHasErrors('email');

        // update tanpa ganti password + email sendiri tidak dianggap duplikat
        $this->put('/admin/users/'.$u->id, [
            'name' => 'Kasir Baru 2', 'email' => 'kasir@test.id', 'role' => 'staff', 'password' => '',
        ])->assertRedirect('/admin/users');
        $this->assertSame('Kasir Baru 2', $u->fresh()->name);

        $this->get('/admin/users?q=Kasir&role=staff')->assertOk();
        $this->delete('/admin/users/'.$u->id)->assertSessionHas('success');

        // owner tidak bisa menurunkan role sendiri / menghapus diri sendiri
        $this->put('/admin/users/'.$this->owner->id, [
            'name' => 'Owner', 'email' => $this->owner->email, 'role' => 'staff',
        ])->assertSessionHasErrors('role');
        $this->delete('/admin/users/'.$this->owner->id)->assertSessionHas('error');
    }

    public function test_dashboard_dan_laporan_owner(): void
    {
        $this->actingAs($this->owner);
        $this->get('/admin')->assertOk();
        $this->get('/admin/laporan')->assertOk();
        $this->get('/admin/laporan?status=selesai&dari='.today()->subDays(30)->toDateString().'&sampai='.today()->toDateString())->assertOk();
        $this->get('/admin/laporan/export')->assertOk();
    }

    public function test_profil_bisa_disimpan(): void
    {
        $this->actingAs($this->pembeli)->put('/profil', [
            'name' => 'Nama Baru', 'phone' => '081299998888', 'address' => 'Alamat baru',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame('Nama Baru', $this->pembeli->fresh()->name);
        $this->assertSame('pembeli@pisangijo.test', $this->pembeli->fresh()->email);
    }

    public function test_staf_input_pesanan_tanpa_telepon_dan_alamat(): void
    {
        $p = Product::where('stock', '>', 2)->first();

        $this->actingAs($this->staff)->post('/staff/pesanan/input-baru', [
            'customer_name' => 'Tanpa Kontak', 'payment_method' => 'tunai',
            'payment_status' => 'lunas', 'status' => 'selesai', 'items' => [$p->id => 1],
        ])->assertSessionHasNoErrors();

        $this->assertSame('080000000000', Order::latest('id')->first()->phone);
    }

    public function test_profil_dan_halaman_publik(): void
    {
        $this->get('/')->assertOk();
        $this->get('/menu?q=pisang&kategori=1&harga_min=1000&harga_max=20000&urut=termurah')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/daftar')->assertOk();
        $this->get('/halaman-tidak-ada')->assertNotFound();

        foreach ([$this->pembeli, $this->staff, $this->owner] as $u) {
            $this->actingAs($u)->get('/profil')->assertOk();
        }
    }
}
