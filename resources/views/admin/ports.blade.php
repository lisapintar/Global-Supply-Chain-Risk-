@extends('layouts.app')
@section('title', 'Kelola Pelabuhan')
@section('breadcrumb', 'Admin / Pelabuhan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-anchor me-2 text-warning"></i>Manajemen Dataset Pelabuhan</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPortModal">
            <i class="fas fa-plus me-1"></i>Tambah Pelabuhan
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Nama Pelabuhan</th><th>Country</th><th>Coordinates</th><th>Type</th><th>Harbor</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach($ports as $port)
                <tr>
                    <td class="fw-bold">{{ $port->port_name }}</td>
                    <td><span class="badge bg-dark">{{ $port->country_code }}</span> {{ $port->country_name }}</td>
                    <td class="text-muted small">{{ $port->lat }}, {{ $port->lng }}</td>
                    <td>{{ $port->port_type ?? '—' }}</td>
                    <td>{{ $port->harbor_size ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.ports.delete', $port) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus pelabuhan ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $ports->links() }}</div>
</div>

<!-- Tambah Pelabuhan Modal -->
<div class="modal fade" id="addPortModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background:#161b22;border:1px solid #21262d">
            <div class="modal-header" style="border-color:#21262d">
                <h5 class="modal-title">Tambah Pelabuhan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.ports.store') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label">Nama Pelabuhan</label>
                            <input type="text" name="port_name" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Kode Negara</label>
                            <input type="text" name="country_code" class="form-control" maxlength="5" required placeholder="e.g. ID">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Nama Negara</label>
                            <input type="text" name="country_name" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" name="lat" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" name="lng" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Port Type</label>
                            <input type="text" name="port_type" class="form-control" placeholder="Container">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Harbor Size</label>
                            <select name="harbor_size" class="form-select">
                                <option value="Large">Large</option>
                                <option value="Medium">Medium</option>
                                <option value="Small">Small</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        <i class="fas fa-plus me-1"></i>Tambah Pelabuhan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

