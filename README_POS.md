# Aplikasi Web POS (Point of Sale) Bisnis Makanan

Aplikasi sistem kasir dan manajemen bisnis makanan/kuliner skala kecil dan menengah berbasis **Laravel**, **Blade + Bootstrap 5**, dan **MySQL**.

---

## 1. Fitur Utama Sistem (Sesuai Spesifikasi Tugas)

1. **Dashboard Utama**:
   - Total penjualan hari ini (Rp)
   - Jumlah transaksi hari ini
   - Omzet bulan berjalan
   - Indikator peringatan stok menipis (≤ 5) dan stok habis (0)
   - Rincian omzet per metode bayar (Cash, Transfer, QRIS, E-Wallet)
   - Tabel transaksi terbaru

2. **Manajemen Produk / Menu**:
   - Tambah, Edit, Hapus/Nonaktifkan menu makanan/minuman
   - Kategori menu, harga jual (Rp), satuan porsi/cup, stok awal
   - Filter pencarian dan kategori

3. **Manajemen Stok & Barang Masuk**:
   - Monitoring stok produk (Aman, Menipis, Habis)
   - Formulir **Barang Masuk** dengan kalkulasi otomatis: `Stok Baru = Stok Awal + Jumlah Masuk`
   - Log riwayat perubahan stok (`stock_movements`) mencatat barang masuk, penjualan kasir, dan operator pencatat

4. **Kasir / POS (Point of Sale)**:
   - Pencarian menu cepat & filter kategori
   - Keranjang belanja dinamis real-time (Tambah/Kurang qty, hapus item, hitung subtotal & total otomatis)
   - Validasi stok: Produk stok habis tidak dapat dipesan, jumlah pesanan tidak dapat melebihi stok tersedia

5. **Pembayaran & Transaksi Aman**:
   - Metode pembayaran: Tunai (Cash), Transfer Bank, QRIS, E-Wallet
   - Kalkulator otomatis nominal bayar, tombol uang cepat (+20k, +50k, +100k, Uang Pas), dan perhitungan kembalian
   - **Database Transaction (`DB::transaction`)**: Simpan transaksi + detail item + kurangi stok fisik + catat riwayat stok dilakukan secara atomik untuk mencegah inkonsistensi data jika terjadi kegagalan sistem

6. **Struk Digital Kasir Thermal**:
   - Format struk standar kasir kuliner (58mm / 80mm)
   - Mencantumkan nomor transaksi, tanggal, nama kasir, daftar menu, harga, total, bayar, kembalian
   - Tombol **Cetak Struk / Simpan ke PDF (`window.print()`)**

7. **Pencatatan Keuangan**:
   - Ringkasan omzet hari ini, minggu ini, bulan ini, tahun ini, dan total lifetime
   - Distribusi persentase metode pembayaran

8. **Rekap Harian & Bulanan**:
   - **Rekap Harian**: Filter per tanggal, total transaksi, total porsi terjual, rincian omzet per metode bayar, daftar struk
   - **Rekap Bulanan**: Filter bulan & tahun, grafik interaktif omzet per hari (Chart.js), 5 menu terlaris bulan tersebut, tabel rekap harian

9. **Laporan Analisis Produk**:
   - 10 Menu paling laris (Top Selling)
   - Daftar menu stok kritis (habis & menipis)
   - Status performa seluruh menu makanan

10. **Role & Hak Akses (Multi-Role Authentication)**:
    - **Admin / Pemilik**: Akses penuh ke seluruh menu, stok, keuangan, rekap, dan manajemen user
    - **Kasir**: Khusus transaksi kasir, pembayaran, struk, dan riwayat penjualan

---

## 2. Akun Default Pengujian

| Peran (Role) | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin / Pemilik** | `admin@pos.com` | `password` | Akses Semua Modul, Stok, Keuangan, Laporan |
| **Kasir** | `kasir@pos.com` | `password` | Khusus Penjualan, Pembayaran & Struk |

> *Pada halaman login tersedia tombol sekali klik (Quick Fill) untuk memudahkan pengujian.*

---

## 3. Cara Menjalankan Aplikasi Secara Lokal

### Langkah 1: Pastikan Laragon Aktif
Buka aplikasi **Laragon**, lalu klik tombol **"Start All"** (pastikan Apache & MySQL berjalan di port 3306).

### Langkah 2: Jalankan Server Laravel
Buka Terminal / Command Prompt / PowerShell, arahkan ke folder ini:
```bash
cd "C:\Users\Kinan Naufal Labiib\Downloads\POS bisnis Makanan"
php artisan serve
```

### Langkah 3: Buka di Browser
Akses link berikut melalui browser (Chrome / Edge / Firefox):
[http://localhost:8000](http://localhost:8000)

---

## 4. Struktur Database Relasional

- `users` (id, name, email, password, role ['admin', 'kasir'], timestamps)
- `categories` (id, name, timestamps)
- `products` (id, category_id, name, price, stock, unit, status ['active', 'inactive'], image, timestamps)
- `stock_movements` (id, product_id, type ['in', 'sale', 'adjustment'], quantity, stock_before, stock_after, description, user_id, timestamps)
- `transactions` (id, transaction_code, user_id, total_amount, payment_method ['cash', 'transfer', 'qris', 'ewallet'], paid_amount, change_amount, status, note, timestamps)
- `transaction_items` (id, transaction_id, product_id, product_name, price, quantity, subtotal, timestamps)

---

## 5. Poin Penting untuk Presentasi / Ujian Tugas

1. **Kenapa menggunakan Database Transaction saat Checkout?**  
   Karena proses kasir melibatkan beberapa query sekaligus: membuat data `transactions`, menyimpan rincian `transaction_items`, memotong `products.stock`, dan mencatat `stock_movements`. Dengan `DB::transaction()`, jika salah satu query gagal, seluruh proses dibatalkan (rollback) sehingga stok tidak akan berkurang secara keliru.

2. **Bagaimana jika harga produk di masa depan diubah?**  
   Tabel `transaction_items` menyimpan kolom `price` dan `product_name` secara statis saat transaksi berlangsung. Sehingga jika admin mengubah harga menu di kemudian hari, riwayat laporan keuangan lama tidak akan berubah.

3. **Bagaimana aturan stok habis vs stok menipis?**  
   - Stok = 0: Ditandai "HABIS", tombol pesanan terkunci dan kasir tidak bisa memproses menu tersebut.
   - Stok 1 - 5: Ditandai peringatan "MENIPIS" di dashboard dan laporan agar pemilik segera melakukan restok melalui modul Barang Masuk.
