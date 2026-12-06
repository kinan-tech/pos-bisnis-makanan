@extends('layouts.app')

@section('title', 'Manajemen Meja')

@section('content')

<style>
    .table-card {
        border: 1px solid #dee2e6;
        border-radius: 12px;
        transition: 0.2s ease;
    }

    .table-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .dining-layout {
        display: grid;
        grid-template-columns: 27px 1fr 27px;
        grid-template-rows: 27px 65px 27px;
        gap: 5px;
        align-items: center;
        justify-items: center;
        max-width: 180px;
        margin: 10px auto 12px;
    }

    .dining-table {
        grid-column: 2;
        grid-row: 2;
        width: 100%;
        height: 65px;
        background: #a87950;
        border: 4px solid #8d633f;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 21px;
        font-weight: 800;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.15);
    }

    .chair {
        width: 23px;
        height: 23px;
        background: #adb5bd;
        border: 2px solid #868e96;
        border-radius: 6px;
    }

    .chair-top {
        grid-column: 2;
        grid-row: 1;
    }

    .chair-bottom {
        grid-column: 2;
        grid-row: 3;
    }

    .chair-left {
        grid-column: 1;
        grid-row: 2;
    }

    .chair-right {
        grid-column: 3;
        grid-row: 2;
    }

    .table-status-tersedia .chair {
        background: #198754;
        border-color: #146c43;
    }

    .table-status-terisi .chair {
        background: #dc3545;
        border-color: #b02a37;
    }

    .table-status-perlu_dibersihkan .chair {
        background: #ffc107;
        border-color: #d39e00;
    }

    @media (max-width: 576px) {
        .dining-layout {
            max-width: 200px;
        }
    }
</style>

<div class="card shadow-sm border-0 mb-4">

    {{-- HEADER --}}
    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1 fw-bold">
                    Manajemen Meja
                </h5>

                <small class="text-muted">
                    Pantau status meja dan kebersihan meja pelanggan.
                </small>
            </div>
        </div>

    </div>


    {{-- RINGKASAN --}}
    @php
        $totalMeja = $tables->count();
        $tersedia = $tables->where('status', 'tersedia')->count();
        $terisi = $tables->where('status', 'terisi')->count();
        $perluDibersihkan = $tables->where('status', 'perlu_dibersihkan')->count();
    @endphp


    <div class="card-body">

        <div class="row g-3 mb-4">

            <div class="col-md-3">

                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <small class="text-muted">
                            Total Meja
                        </small>

                        <h3 class="mb-0 fw-bold">
                            {{ $totalMeja }}
                        </h3>

                    </div>
                </div>

            </div>


            <div class="col-md-3">

                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <small class="text-muted">
                            Siap Digunakan
                        </small>

                        <h3 class="mb-0 fw-bold text-success">
                            {{ $tersedia }}
                        </h3>

                    </div>
                </div>

            </div>


            <div class="col-md-3">

                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <small class="text-muted">
                            Sedang Terisi
                        </small>

                        <h3 class="mb-0 fw-bold text-danger">
                            {{ $terisi }}
                        </h3>

                    </div>
                </div>

            </div>


            <div class="col-md-3">

                <div class="card border-0 bg-light h-100">
                    <div class="card-body">

                        <small class="text-muted">
                            Perlu Dibersihkan
                        </small>

                        <h3 class="mb-0 fw-bold text-warning">
                            {{ $perluDibersihkan }}
                        </h3>

                    </div>
                </div>

            </div>

        </div>


        {{-- DAFTAR MEJA --}}
        <div class="row g-3">

        @forelse($tables as $table)

            <div class="col-6 col-md-4 col-xl-3">

                <div class="card table-card h-100 shadow-sm">

                    <div class="card-body text-center p-3">

                        {{-- NOMOR MEJA --}}
                        <h5 class="fw-bold mb-2">
                            {{ $table->table_number }}
                        </h5>

                        {{-- STATUS --}}
                        @if($table->status === 'tersedia')

                            <span class="badge bg-success">
                                Siap Digunakan
                            </span>

                        @elseif($table->status === 'terisi')

                            <span class="badge bg-danger">
                                Terisi
                            </span>

                        @elseif($table->status === 'perlu_dibersihkan')

                            <span class="badge"
                                style="background-color: #ffc107; color: #000;">
                                Perlu Dibersihkan
                            </span>

                        @endif

                        {{-- VISUAL MEJA --}}
                        <div class="dining-layout table-status-{{ $table->status }}">

                        <div class="chair chair-top"></div>

                        <div class="chair chair-left"></div>

                        <div class="dining-table">
                            {{ str_pad(preg_replace('/\D/', '', $table->table_number) ?: $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="chair chair-right"></div>

                        <div class="chair chair-bottom"></div>

                        </div>

                        {{-- DESKRIPSI --}}
                        @if($table->status === 'tersedia')

                            <p class="text-muted small mb-3">
                                Meja siap digunakan oleh pelanggan.
                            </p>

                        @elseif($table->status === 'terisi')

                            <p class="text-muted small mb-3">
                                Meja sedang digunakan pelanggan.
                            </p>

                        @elseif($table->status === 'perlu_dibersihkan')

                            <p class="text-muted small mb-3">
                                Meja perlu dibersihkan sebelum digunakan kembali.
                            </p>

                        @endif

                        {{-- ACTION --}}
                        @if($table->status === 'tersedia')

                            <div class="alert alert-success mb-0 small">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Meja siap digunakan
                            </div>

                        @elseif($table->status === 'terisi')

                            <form action="{{ route('tables.dirty', $table) }}"
                                method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-warning w-100">

                                    Tandai Perlu Dibersihkan

                                </button>

                            </form>

                        @elseif($table->status === 'perlu_dibersihkan')

                            <form action="{{ route('tables.clean', $table) }}"
                                method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success w-100">

                                    Tandai Sudah Dibersihkan

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning mb-0">
                    <strong>Belum ada data meja.</strong>

                    <div class="small mt-1">
                        Belum ada meja yang tercatat di sistem.
                    </div>
                </div>

            </div>

        @endforelse

        </div>

    </div>

</div>

@endsection
