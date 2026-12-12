<?php

use App\Models\Mahasiswa;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('dashboard displays UAS navbar, Home, welcome text, and API sections', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSee('UAS_Bahrudin Yusup Caruban')
        ->assertSee('Home')
        ->assertSee('Keranjang')
        ->assertSee('Transaksi')
        ->assertSee('selamat datang informasi')
        ->assertSee('/api/products');

    $this->actingAs($user)->get('/keranjang')
        ->assertOk()
        ->assertSee('Keranjang Transaksi')
        ->assertSee('/api/cart');

    $this->actingAs($user)->get('/transaksi')
        ->assertOk()
        ->assertSee('Riwayat & Bukti Transaksi', false)
        ->assertSee('/api/transactions');
});

test('mahasiswa image upload stores image on public disk', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('mahasiswa.store'), [
        'nim' => '240001',
        'nama_mahasiswa' => 'Budi Santoso',
        'alamat' => 'Jakarta',
        'image' => UploadedFile::fake()->image('foto.jpg'),
    ]);

    $response->assertRedirect(route('mahasiswa.index'));
    $mhs = Mahasiswa::firstOrFail();
    expect($mhs->image)->not->toBeNull();
    Storage::disk('public')->assertExists($mhs->image);
});

test('product image upload stores image on public disk and product index has no bootstrap override', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('product'))
        ->assertOk()
        ->assertDontSee('bootstrap@5.3.2');

    $this->actingAs($user)->post(route('product.store'), [
        'name' => 'Mouse Gaming',
        'descriptions' => 'Mouse wireless',
        'price' => 250000,
        'image' => UploadedFile::fake()->image('produk.jpg'),
    ])->assertRedirect(route('product'));

    $product = Product::firstOrFail();
    expect($product->image)->not->toBeNull();
    Storage::disk('public')->assertExists($product->image);
});

test('product API, cart CRUD API, transaction checkout, and PDF receipt work', function () {
    $product = Product::create([
        'name' => 'Laptop Pro',
        'descriptions' => 'Laptop kerja',
        'price' => 10000000,
    ]);

    $this->getJson('/api/products')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Laptop Pro');

    $cartRes = $this->postJson('/api/cart', [
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertCreated();

    $cartId = $cartRes->json('data.id');

    $this->putJson("/api/cart/{$cartId}", ['quantity' => 3])
        ->assertOk()
        ->assertJsonPath('data.quantity', 3);

    $trxRes = $this->postJson('/api/transactions', [
        'customer_name' => 'Andi',
    ])->assertCreated()
        ->assertJsonPath('data.total_price', 30000000);

    $trxId = $trxRes->json('data.id');

    $this->get(route('transaction.cetakPdf', $trxId))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->putJson("/api/transactions/{$trxId}", ['customer_name' => 'Budi'])
        ->assertOk()
        ->assertJsonPath('data.customer_name', 'Budi');

    $this->deleteJson("/api/transactions/{$trxId}")
        ->assertOk();

    $this->getJson('/api/cart')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});
