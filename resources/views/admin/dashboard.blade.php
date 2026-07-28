@extends('layouts.app')
@section('title', 'Dasbor Admin')
@section('breadcrumb', 'Admin / Dasbor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-cog me-2 text-warning"></i>Panel Kontrol Admin</h5>
    <span class="badge bg-warning text-dark">Mode Admin</span>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Total Pengguna',    'value'=>$stats['users'],    'icon'=>'fa-users',         'color'=>'#0d6efd'],
        ['label'=>'Pelabuhan di DB',    'value'=>$stats['ports'],    'icon'=>'fa-anchor',        'color'=>'#e3b341'],
        ['label'=>'Articles',       'value'=>$stats['articles'], 'icon'=>'fa-file-alt',      'color'=>'#3fb950'],
        ['label'=>'Peringatan Belum Dibaca',  'value'=>$stats['alerts'],   'icon'=>'fa-bell',          'color'=>'#ff7b72'],
        ['label'=>'Analisis Risiko',  'value'=>$stats['risks'],    'icon'=>'fa-shield-alt',    'color'=>'#d2a8ff'],
    ] as $stat)
    <div class="col-6 col-md">
        <div class="card text-center p-3">
            <i class="fas {{ $stat['icon'] }} fa-2x mb-2" style="color:{{ $stat['color'] }}"></i>
            <div class="fs-4 fw-bold">{{ $stat['value'] }}</div>
            <div class="text-muted small">{{ $stat['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- Pengguna Terbaru -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-2"></i>Pengguna Terbaru</span>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
                    <tbody>
                        @foreach($recentUsers as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td class="text-muted small">{{ $u->email }}</td>
                            <td><span class="badge {{ $u->role === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' }}">{{ ucfirst($u->role) }}</span></td>
                            <td class="text-muted small">{{ $u->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bell me-2 text-warning"></i>Peringatan Risiko</span>
                @if($stats['alerts'] > 0)
                <button class="btn btn-sm btn-outline-secondary" id="markAllRead">
                    <i class="fas fa-check me-1"></i>Tandai Semua Dibaca
                </button>
                @endif
            </div>
            <div style="max-height:300px;overflow-y:auto">
                @forelse($recentAlerts as $alert)
                <div class="p-3 border-bottom {{ $alert->is_read ? 'opacity-50' : '' }}" style="border-color:#21262d!important">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="badge risk-{{ $alert->severity }}">{{ strtoupper($alert->severity) }}</span>
                        <span class="text-muted" style="font-size:.7rem">{{ $alert->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="small">{{ $alert->message }}</div>
                </div>
                @empty
                <div class="p-4 text-center text-muted"><i class="fas fa-check-circle text-success"></i> Tidak ada peringatan</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3 mt-2">
    <div class="col">
        <div class="card">
            <div class="card-header">Aksi Cepat</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary"><i class="fas fa-users me-1"></i>Kelola Pengguna</a>
                <a href="{{ route('admin.ports') }}" class="btn btn-outline-warning"><i class="fas fa-anchor me-1"></i>Kelola Pelabuhan</a>
                <a href="{{ route('risk.index') }}" class="btn btn-outline-danger"><i class="fas fa-calculator me-1"></i>Mesin Risiko</a>
                <a href="{{ route('articles.create') }}" class="btn btn-outline-success"><i class="fas fa-plus me-1"></i>Artikel Baru</a>
                <button class="btn btn-outline-info" id="syncCountriesBtn">
                    <i class="fas fa-sync me-1"></i>Sinkron Negara (REST API)
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('markAllRead')?.addEventListener('click', function() {
    fetch('{{ route('admin.alerts.read') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    }).then(() => location.reload());
});

document.getElementById('syncCountriesBtn')?.addEventListener('click', function() {
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Syncing...';
    this.disabled = true;
    fetch('/countries/sync-api')
        .then(r => r.json())
        .then(data => {
            alert('Sinkronisasi selesai! Diperbarui: ' + data.updated + ' negara.');
            this.innerHTML = '<i class="fas fa-sync me-1"></i>Sinkron Negara (REST API)';
            this.disabled = false;
        })
        .catch(() => {
            this.innerHTML = '<i class="fas fa-sync me-1"></i>Sinkron Negara (REST API)';
            this.disabled = false;
        });
});
</script>
@endpush

