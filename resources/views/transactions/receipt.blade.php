<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $transaction->transaction_code }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }

        .receipt-card {
            width: 380px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 1.75rem;
            font-family: 'Courier Prime', monospace;
            color: #000000;
            border: 1px dashed #cbd5e1;
        }

        .dashed-line {
            border-top: 1px dashed #000000;
            margin: 0.75rem 0;
        }

        .double-line {
            border-top: 2px dashed #000000;
            margin: 0.75rem 0;
        }

        .receipt-table td {
            padding: 2px 0;
            font-size: 0.85rem;
        }

        .action-bar {
            width: 380px;
            margin-bottom: 1.5rem;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .action-bar, .no-print {
                display: none !important;
            }
            .receipt-card {
                width: 100%;
                max-width: 80mm;
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi di Layar Komputer -->
    <div class="action-bar no-print d-flex gap-2 justify-content-between align-items-center">
        <a href="{{ route('pos.index') }}" class="btn btn-outline-secondary btn-sm">
            Transaksi Baru
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.index') }}" class="btn btn-light btn-sm border">
                Riwayat
            </a>
            <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Kotak Struk Digital Kasir -->
    <div class="receipt-card" id="printableReceipt">
        <div class="text-center mb-2">
            <h5 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;">CONTOH STRUK</h5>
            <div style="font-size: 0.75rem;">Jl. Tersesat sekali ini No. 88, Malang</div>
            <div style="font-size: 0.75rem;">Telp / WA: 0812-3456-7890</div>
        </div>

        <div class="dashed-line"></div>

        <table style="width: 100%; font-size: 0.8rem;">
            <tr>
                <td>No. TRX</td>
                <td class="text-end fw-bold">{{ $transaction->transaction_code }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="text-end">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="text-end">{{ $transaction->user->name ?? 'Kasir' }}</td>
            </tr>

            @if($transaction->table_number)
            <tr>
                <td>Meja</td>
                <td class="text-end fw-bold" style="font-size: 22px;">
                    {{ $transaction->table_number }}
                </td>
            </tr>
            @endif
                        
            @if($transaction->note)
            <tr>
                <td>Catatan</td>
                <td class="text-end">{{ $transaction->note }}</td>
            </tr>
            @endif
        </table>

        <div class="dashed-line"></div>

        <!-- Tabel Item Makanan -->
        <table class="receipt-table" style="width: 100%;">
            <tbody>
                @foreach($transaction->items as $item)
                    <tr>
                        <td colspan="2" class="fw-bold">{{ $item->product_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-2">{{ $item->quantity }} × {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="dashed-line"></div>

        <table style="width: 100%; font-size: 0.85rem;">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-end">
                        Rp {{ number_format($transaction->total_amount + $transaction->discount_amount, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td class="text-danger">Diskon</td>
                    <td class="text-end text-danger">
                        - Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                    </td>
                </tr>
            <tr>
                <td class="fw-bold">TOTAL BELANJA</td>
                <td class="text-end fw-bold fs-6">{{ $transaction->formatted_total }}</td>
            </tr>
            <tr>
                <td>Metode Bayar</td>
                <td class="text-end">
                    @if($transaction->payment_method === 'qris')
                        QRIS
                    @else
                        TUNAI
                    @endif
                </td>
            </tr>
            <tr>
                <td>Uang Diterima</td>
                <td class="text-end">{{ $transaction->formatted_paid }}</td>
            </tr>
            <tr>
                <td class="fw-bold">KEMBALIAN</td>
                <td class="text-end fw-bold">{{ $transaction->formatted_change }}</td>
            </tr>
        </table>

        <div class="double-line"></div>

        <div class="text-center mt-3" style="font-size: 0.75rem;">
            <div>TERIMA KASIH ATAS KUNJUNGAN ANDA!</div>
            <div>Selamat Menikmati Hidangan Kami</div>
            <div class="mt-2 text-muted" style="font-size: 0.65rem;">*** Layanan POS Bisnis Makanan ***</div>
        </div>
    </div>

</body>
</html>
