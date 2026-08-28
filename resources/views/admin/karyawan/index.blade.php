@extends('layouts.app')

@section('title', 'Master Data Karyawan')

@section('content')
<div class="row mb-6">
    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Master Data Karyawan</h3>
            <p class="text-muted mb-0 small">Kelola data karyawan yang dapat melakukan absensi.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#karyawanModal">
            <i class="ti ti-plus me-1"></i> Tambah Karyawan
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ti ti-circle-check me-1"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Data belum tersimpan.</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-lg">
    <div class="card-body p-0">
        <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
            <div>
                <h5 class="mb-1"><i class="ti ti-users text-primary me-1"></i>Daftar Karyawan</h5>
                <span class="small text-muted">{{ $karyawan->count() }} total karyawan</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 data-table">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Karyawan</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($karyawan as $user)
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="small text-muted">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->jabatan ?: '-' }}</td>
                            <td>{{ $user->departemen ?: '-' }}</td>
                            <td>{{ $user->no_hp ?: '-' }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $user->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="text-end px-4 text-nowrap">
                                <button class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#editKaryawan{{ $user->id }}" title="Edit karyawan">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <form action="{{ route('admin.karyawan.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data karyawan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Hapus karyawan"><i class="ti ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editKaryawan{{ $user->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.karyawan.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header"><h5 class="modal-title">Edit Karyawan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            @include('admin.karyawan.form', ['user' => $user, 'isEdit' => true, 'departemen' => $departemen])
                                        </div>
                                        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Perubahan</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="karyawanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.karyawan.store') }}" method="POST">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Karyawan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">@include('admin.karyawan.form', ['user' => null, 'isEdit' => false, 'departemen' => $departemen])</div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Karyawan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
