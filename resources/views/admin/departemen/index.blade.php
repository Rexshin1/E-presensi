@extends('layouts.app')

@section('title', 'Master Data Departemen')

@section('content')
<div class="row mb-6">
    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Master Data Departemen</h3>
            <p class="text-muted mb-0 small">Kelola departemen untuk pengelompokan karyawan.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#departemenModal">
            <i class="ti ti-plus me-1"></i> Tambah Departemen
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
                <h5 class="mb-1"><i class="ti ti-building text-primary me-1"></i>Daftar Departemen</h5>
                <span class="small text-muted">{{ $departemen->count() }} total departemen</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 data-table">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Nama Departemen</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departemen as $item)
                        <tr>
                            <td class="px-4 fw-semibold">{{ $item->nama }}</td>
                            <td class="text-muted">{{ $item->keterangan ?: '-' }}</td>
                            <td><span class="badge rounded-pill {{ $item->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                            <td class="text-end px-4 text-nowrap">
                                <button class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#editDepartemen{{ $item->id }}" title="Edit departemen"><i class="ti ti-edit"></i></button>
                                <form action="{{ route('admin.departemen.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus departemen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Hapus departemen"><i class="ti ti-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <div class="modal fade" id="editDepartemen{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.departemen.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header"><h5 class="modal-title">Edit Departemen</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <div class="mb-3"><label class="form-label">Nama departemen</label><input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required></div>
                                            <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3">{{ $item->keterangan }}</textarea></div>
                                            <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="aktif" @selected($item->status === 'aktif')>Aktif</option><option value="nonaktif" @selected($item->status === 'nonaktif')>Nonaktif</option></select></div>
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

<div class="modal fade" id="departemenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.departemen.store') }}" method="POST">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Departemen</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama departemen</label><input type="text" name="nama" class="form-control" required></div>
                    <div><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3"></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Departemen</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
