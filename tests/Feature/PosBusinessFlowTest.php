<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosBusinessFlowTest extends TestCase
{
    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_be_redirected_based_on_role()
    {
        $admin = User::where('email', 'admin@pos.com')->first();
        $responseAdmin = $this->post(route('login.post'), [
            'email' => 'admin@pos.com',
            'password' => 'password',
        ]);
        $responseAdmin->assertRedirect(route('dashboard'));

        $this->post(route('logout'));

        $kasir = User::where('email', 'kasir@pos.com')->first();
        $responseKasir = $this->post(route('login.post'), [
            'email' => 'kasir@pos.com',
            'password' => 'password',
        ]);
        $responseKasir->assertRedirect(route('pos.index'));
    }

    public function test_kasir_can_checkout_and_stock_reduces_automatically()
    {
        $kasir = User::where('email', 'kasir@pos.com')->first();
        $product = Product::where('stock', '>', 5)->first();

        $stockBefore = $product->stock;
        $qtyToBuy = 2;

        $response = $this->actingAs($kasir)->postJson(route('transactions.store'), [
            'items' => [
                ['id' => $product->id, 'qty' => $qtyToBuy]
            ],
            'payment_method' => 'cash',
            'paid_amount' => $product->price * $qtyToBuy + 10000,
            'note' => 'Test Transaksi POS Kasir',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verifikasi stok berkurang di database
        $product->refresh();
        $this->assertEquals($stockBefore - $qtyToBuy, $product->stock);

        // Verifikasi transaksi tercatat
        $this->assertDatabaseHas('transactions', [
            'user_id' => $kasir->id,
            'payment_method' => 'cash',
        ]);

        // Verifikasi riwayat stok bertambah jenis sale
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'sale',
            'stock_before' => $stockBefore,
            'stock_after' => $stockBefore - $qtyToBuy,
        ]);
    }

    public function test_cannot_checkout_when_stock_insufficient()
    {
        $kasir = User::where('email', 'kasir@pos.com')->first();
        $product = Product::where('stock', '>', 0)->first();

        $qtyExcess = $product->stock + 100;

        $response = $this->actingAs($kasir)->postJson(route('transactions.store'), [
            'items' => [
                ['id' => $product->id, 'qty' => $qtyExcess]
            ],
            'payment_method' => 'cash',
            'paid_amount' => 9999999,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }
}
