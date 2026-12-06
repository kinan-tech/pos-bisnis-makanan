@extends('layouts.app')

@section('title', 'Rekap Penjualan Bulanan')
@section('page-title', 'Laporan Rekap Penjualan Bulanan')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('reports.monthly') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Pilih Bulan:</label>
                <select name="month" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        @php
                            $monthVal = str_pad($m, 2, '0', STR_PAD_LEFT);
                            $monthName = Carbon\Carbon::create(null, $m, 1)->translatedFormat('F');
                        @endphp
                        <option value="{{ $monthVal }}" {{ $selectedMonth == $monthVal ? 'selected' : '' }}>
                            {{ $monthName }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Pilih Tahun:</label>
                <select name="year" class="form-select">
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                            Tahun {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-auto align-self-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Tampilkan Rekap
                </button>
            </div>
            <div class="col text-end align-self-end">
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">

    {{-- Card Total Pendapatan --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Total Pendapatan
                </small>

                <h4 class="fw-bold text-success mt-2 mb-1">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h4>

                <small class="text-muted">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->translatedFormat('F Y') }}
                </small>
            </div>
        </div>
    </div>

    {{-- Card Total Transaksi --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Total Transaksi
                </small>

                <h4 class="fw-bold text-primary mt-2 mb-1">
                    {{ $totalTransactions }} Transaksi
                </h4>

                <small class="text-muted">
                    <i class="bi bi-receipt me-1"></i>
                    Bulan berjalan
                </small>
            </div>
        </div>
    </div>

    {{-- Card Rata-rata Penjualan --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Rata-rata Penjualan / Hari
                </small>

                <h4 class="fw-bold text-warning mt-2 mb-1">
                    Rp {{ number_format(count($dailyBreakdown) > 0 ? $totalRevenue / count($dailyBreakdown) : 0, 0, ',', '.') }}
                </h4>

                <small class="text-muted">
                    <i class="bi bi-graph-up me-1"></i>
                    Per hari aktif
                </small>
            </div>
        </div>
    </div>

    {{-- Card Total Produk Terjual --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Total Produk Terjual 1 Bulan
                </small>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <h5 class="fw-bold text-warning mb-1">
                            {{ $totalSingleItemsSold }}
                        </h5>
                        <small class="text-muted">Produk Tunggal</small>
                    </div>

                    <div class="text-end">
                        <h5 class="fw-bold text-primary mb-1">
                            {{ $totalPackageItemsSold }}
                        </h5>
                        <small class="text-muted">Produk Paket</small>
                    </div>
                </div>

                <hr class="my-2">

                <small class="text-muted">
                    Total: {{ $totalSingleItemsSold + $totalPackageItemsSold }} produk
                </small>
            </div>
        </div>
    </div>

</div>

<!-- Grafik Perkembangan Penjualan Harian (Chart.js) -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Grafik Perkembangan Penjualan Harian ({{ Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->translatedFormat('F Y') }})</h6>
    </div>
    <div class="card-body">
        <canvas id="monthlySalesChart" height="90"></canvas>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Top 5 Produk Terlaris Bulan Ini -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy me-2 text-warning"></i>5 Menu Makanan Paling Banyak Terjual</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Menu</th>
                            <th class="text-center">Jumlah Terjual</th>
                            <th class="text-end">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $idx => $prod)
                            <tr>
                                <td><span class="fw-semibold">{{ $idx + 1 }}</span></td>
                                <td class="fw-semibold">{{ $prod->product_name }}</td>
                                <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $prod->total_qty }} Porsi</span></td>
                                <td class="text-end fw-bold">Rp {{ number_format($prod->total_sales, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi di bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Rekap Penjualan Harian dalam Bulan Tersebut -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-calendar3 me-2 text-primary"></i>Rincian Penjualan per Tanggal</h6>
    </div>
    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light sticky-top">
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th class="text-center">Jumlah Transaksi</th>
                    <th class="text-end">Total Penjualan (Omzet)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyBreakdown as $day)
                    <tr>
                        <td class="fw-semibold">{{ $day['date'] }}</td>
                        <td>{{ $day['day_name'] }}</td>
                        <td class="text-center">{{ $day['transactions_count'] }}</td>
                        <td class="text-end fw-bold {{ $day['revenue'] > 0 ? 'text-success' : 'text-muted' }}">
                            Rp {{ number_format($day['revenue'], 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('monthlySalesChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const data = {!! json_encode($chartData) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.map(l => 'Tgl ' + l),
                datasets: [{
                    label: 'Omzet Penjualan (Rp)',
                    data: data,
                    borderColor: '#ea580c',
                    backgroundColor: 'rgba(234, 88, 12, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Penjualan: Rp ' + Number(context.raw).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
