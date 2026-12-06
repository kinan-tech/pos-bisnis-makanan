@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna & Role')

@section('content')

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

        <div>
            <h6 class="mb-1 fw-bold">
                Daftar Pengguna Sistem POS
            </h6>

            <small class="text-muted">
                Kelola pengguna dan pembagian role sistem.
            </small>
        </div>

        <a href="{{ route('users.create') }}"
           class="btn btn-primary btn-sm">
            Tambah Pengguna Baru
        </a>

    </div>


    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th style="width: 50px;">#</th>

                    <th>Nama Pengguna</th>

                    <th>Alamat Email</th>

                    <th>Peran (Role)</th>

                    <th>Terdaftar Sejak</th>

                    <th class="text-center" style="width: 160px;">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                @foreach($users as $idx => $user)

                    <tr>

                        <td>
                            {{ $users->firstItem() + $idx }}
                        </td>


                        <td class="fw-bold text-dark">
                            {{ $user->name }}
                        </td>


                        <td>
                            {{ $user->email }}
                        </td>


                        <td>

                            @if($user->role === 'admin')

                                <span class="badge bg-primary">
                                    Admin / Pemilik
                                </span>

                            @elseif($user->role === 'kasir')

                                <span class="badge bg-success">
                                    Kasir
                                </span>

                            @elseif($user->role === 'admin_dapur')

                                <span class="badge bg-primary">
                                    Admin Dapur
                                </span>

                            @elseif($user->role === 'admin_pembersih_meja')

                                <span class="badge bg-success">
                                    Admin Pembersih Meja
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Belum Ditentukan
                                </span>

                            @endif

                        </td>


                        <td>
                            <small class="text-muted">
                                {{ $user->created_at->format('d/m/Y') }}
                            </small>
                        </td>


                        <td class="text-center">

                            <a href="{{ route('users.edit', $user->id) }}"
                               class="btn btn-sm btn-primary me-1">
                                Edit
                            </a>

                            @if($user->id !== Auth::id())

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>


    <div class="card-footer bg-white">

        {{ $users->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
