<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin & Kasir
        $admin = User::create([
            'name' => 'Pemilik Bisnis (Admin)',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $kasir = User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // 2. Buat Kategori
        $katMakanan = Category::create(['name' => 'Makanan Utama']);
        $katMinuman = Category::create(['name' => 'Minuman']);
        $katCemilan = Category::create(['name' => 'Cemilan & Snack']);
        $katPaket = Category::create(['name' => 'Paket Hemat']);

        // 3. Buat Produk Makanan Sesuai Spesifikasi Tugas
        $products = [
            [
                'category_id' => $katMakanan->id,
                'name' => 'Mie Goreng Spesial',
                'price' => 15000,
                'stock' => 25,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'category_id' => $katMakanan->id,
                'name' => 'Nasi Goreng Spesial',
                'price' => 18000,
                'stock' => 30,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'category_id' => $katMakanan->id,
                'name' => 'Ayam Geprek Sambal Bawang',
                'price' => 17000,
                'stock' => 20,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'category_id' => $katMinuman->id,
                'name' => 'Es Teh Manis',
                'price' => 5000,
                'stock' => 50,
                'unit' => 'cup',
                'status' => 'active',
            ],
            [
                'category_id' => $katMinuman->id,
                'name' => 'Es Jeruk Peras Segar',
                'price' => 7000,
                'stock' => 35,
                'unit' => 'cup',
                'status' => 'active',
            ],
            [
                'category_id' => $katMinuman->id,
                'name' => 'Kopi Susu Gula Aren',
                'price' => 12000,
                'stock' => 20,
                'unit' => 'cup',
                'status' => 'active',
            ],
            [
                'category_id' => $katCemilan->id,
                'name' => 'Kentang Goreng Crispy',
                'price' => 10000,
                'stock' => 15,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'category_id' => $katCemilan->id,
                'name' => 'Pisang Bakar Coklat Keju',
                'price' => 12000,
                'stock' => 12,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'category_id' => $katPaket->id,
                'name' => 'Paket Geprek + Es Teh',
                'price' => 20000,
                'stock' => 15,
                'unit' => 'paket',
                'status' => 'active',
            ],
            // Contoh produk stok menipis (indikator peringatan)
            [
                'category_id' => $katMakanan->id,
                'name' => 'Nasi Bakar Cumi Pedas',
                'price' => 22000,
                'stock' => 3,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            // Contoh produk stok habis (indikator stok habis)
            [
                'category_id' => $katMakanan->id,
                'name' => 'Sop Iga Sapi Spesial',
                'price' => 35000,
                'stock' => 0,
                'unit' => 'porsi',
                'status' => 'active',
            ],
        ];

        $createdProducts = [];
        foreach ($products as $pData) {
            $product = Product::create($pData);
            $createdProducts[$product->name] = $product;

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'description' => 'Saldo stok awal sistem',
                    'user_id' => $admin->id,
                ]);
            }
        }

        // 4. Buat Contoh Transaksi Awal (Sesuai Contoh Soal)
        $todayDate = date('Ymd');

        // TRX 1: 2 Mie Goreng (15.000) + 2 Es Teh (5.000) = 40.000 (Cash 50.000, Kembali 10.000)
        $pMie = $createdProducts['Mie Goreng Spesial'];
        $pTeh = $createdProducts['Es Teh Manis'];

        $trx1 = \App\Models\Transaction::create([
            'transaction_code' => 'TRX-' . $todayDate . '-0001',
            'user_id' => $kasir->id,
            'total_amount' => 40000,
            'payment_method' => 'cash',
            'paid_amount' => 50000,
            'change_amount' => 10000,
            'status' => 'completed',
            'note' => 'Meja 02',
        ]);

        \App\Models\TransactionItem::create([
            'transaction_id' => $trx1->id,
            'product_id' => $pMie->id,
            'product_name' => $pMie->name,
            'price' => 15000,
            'quantity' => 2,
            'subtotal' => 30000,
        ]);
        $stockBefore = $pMie->stock;
        $pMie->decrement('stock', 2);
        StockMovement::create([
            'product_id' => $pMie->id,
            'type' => 'sale',
            'quantity' => -2,
            'stock_before' => $stockBefore,
            'stock_after' => $pMie->stock,
            'description' => "Penjualan transaksi {$trx1->transaction_code}",
            'user_id' => $kasir->id,
        ]);

        \App\Models\TransactionItem::create([
            'transaction_id' => $trx1->id,
            'product_id' => $pTeh->id,
            'product_name' => $pTeh->name,
            'price' => 5000,
            'quantity' => 2,
            'subtotal' => 10000,
        ]);
        $stockBefore = $pTeh->stock;
        $pTeh->decrement('stock', 2);
        StockMovement::create([
            'product_id' => $pTeh->id,
            'type' => 'sale',
            'quantity' => -2,
            'stock_before' => $stockBefore,
            'stock_after' => $pTeh->stock,
            'description' => "Penjualan transaksi {$trx1->transaction_code}",
            'user_id' => $kasir->id,
        ]);

        // TRX 2: 1 Ayam Geprek (17.000) + 1 Kopi Susu (12.000) = 29.000 (QRIS)
        $pGeprek = $createdProducts['Ayam Geprek Sambal Bawang'];
        $pKopi = $createdProducts['Kopi Susu Gula Aren'];

        $trx2 = \App\Models\Transaction::create([
            'transaction_code' => 'TRX-' . $todayDate . '-0002',
            'user_id' => $kasir->id,
            'total_amount' => 29000,
            'payment_method' => 'cash',
            'paid_amount' => 29000,
            'change_amount' => 0,
            'status' => 'completed',
            'note' => 'Takeaway',
        ]);
        \App\Models\TransactionItem::create([
            'transaction_id' => $trx2->id,
            'product_id' => $pGeprek->id,
            'product_name' => $pGeprek->name,
            'price' => 17000,
            'quantity' => 1,
            'subtotal' => 17000,
        ]);
        $pGeprek->decrement('stock', 1);

        \App\Models\TransactionItem::create([
            'transaction_id' => $trx2->id,
            'product_id' => $pKopi->id,
            'product_name' => $pKopi->name,
            'price' => 12000,
            'quantity' => 1,
            'subtotal' => 12000,
        ]);
        $pKopi->decrement('stock', 1);
    }
}
