@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">

        <form action="{{ route('transactions.index') }}"
              method="GET">

            <!-- Pencarian Transaksi -->
            <div class="mb-3">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="No. Transaksi (TRX-...)"
                       value="{{ request('search') }}">
            </div>

            <!-- Filter Kasir -->
            <div class="mb-3">
                <label class="form-label mb-1 fw-bold">
                    Kasir
                </label>

                <select name="user_id" class="form-select">
                    <option value="">Semua Kasir</option>

                    @foreach($kasirs as $kasir)
                        <option value="{{ $kasir->id }}"
                            {{ request('user_id') == $kasir->id ? 'selected' : '' }}>
                            {{ $kasir->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Rentang Tanggal -->
            <div class="d-flex align-items-end gap-3">

                <div style="flex: 1;">
                    <label class="form-label mb-1 fw-bold">
                        Dari Tanggal
                    </label>

                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ request('start_date') }}">
                </div>

                

                <div style="flex: 1;">
                    <label class="form-label mb-1 fw-bold">
                        Sampai Tanggal
                    </label>

                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ request('end_date') }}">
                </div>

                <div>
                    <button type="submit"
                            class="btn btn-secondary">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'payment_method', 'user_id', 'start_date', 'end_date']))
                        <a href="{{ route('transactions.index') }}"
                           class="btn btn-outline-danger">
                            Reset
                        </a>
                    @endif
                </div>

            </div>

        </form>

    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal & Waktu</th>
                    <th>Kasir</th>
                    <th class="text-center">Meja</th>
                    <th class="text-center">Jml Item</th>
                    <th>Total Belanja</th>
                    <th class="text-center">Metode Bayar</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-bold">{{ $trx->transaction_code }}</td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user->name ?? 'Kasir' }}</td>
                        <td class="text-center">{{ $trx->table_number ?? '-' }}</td>
                        <td class="text-center">{{ $trx->items->sum('quantity') }}</td>
                        <td class="fw-bold text-success">{{ $trx->formatted_total }}</td>
                        <td class="text-center">{!! $trx->payment_method_badge !!}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('transactions.receipt', $trx->id) }}" class="btn btn-outline-primary" title="Cetak Struk">
                                    <i class="bi bi-printer"></i> Struk
                                </a>
                                <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
