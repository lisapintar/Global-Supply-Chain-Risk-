@extends('layouts.app')
@section('title', 'Monitor Pelabuhan')
@section('breadcrumb', 'Dasbor Lokasi Pelabuhan')

@section('content')
<div class="row g-3">
    <!-- Sidebar -->
    <div class="col-md-3">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-search me-2"></i>Cari Pelabuhan</div>
            <div class="card-body">
                <input type="text" id="portSearch" class="form-control mb-2" placeholder="Nama pelabuhan...">
                <select id="countryFilter" class="form-select mb-2">
                    <option value="">Semua Negara</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary btn-sm w-100" id="searchBtn">
                    <i class="fas fa-search me-1"></i>Search
                </button>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Daftar Pelabuhan</span>
                <span class="badge bg-secondary" id="portCount">0</span>
            </div>
            <div id="portList" style="max-height:450px;overflow-y:auto">
                <div class="p-3 text-center text-muted small">Memuat pelabuhan...</div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="col-md-9">
        <div class="card">
            <div class="card-header"><i class="fas fa-anchor me-2 text-info"></i>Peta Pelabuhan Dunia</div>
            <div class="card-body p-0">
                <div id="portMap" style="height:640px;border-radius:0 0 10px 10px;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const map = L.map('portMap', { scrollWheelZoom: true }).setView([20, 60], 3);
L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '© CartoDB', maxZoom: 19
}).addTo(map);

const portIcon = L.divIcon({
    html: '<div style="background:#e3b341;width:12px;height:12px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 6px #e3b341"></div>',
    iconSize: [12, 12], className: ''
});

let markers = [];

function loadPorts(search = '', country = '') {
    const url = `/api/ports?search=${encodeURIComponent(search)}&country=${encodeURIComponent(country)}`;
    fetch(url)
        .then(r => r.json())
        .then(ports => {
            // Clear markers
            markers.forEach(m => m.remove());
            markers = [];

            document.getElementById('portCount').textContent = ports.length;

            const listEl = document.getElementById('portList');
            if (ports.length === 0) {
                listEl.innerHTML = '<div class="p-3 text-center text-muted small">Tidak ada pelabuhan ditemukan.</div>';
                return;
            }

            listEl.innerHTML = ports.map(p => `
                <div class="p-2 border-bottom port-item" style="border-color:#21262d!important;cursor:pointer" onclick="flyTo(${p.lat}, ${p.lng}, '${p.port_name}')">
                    <div class="fw-bold small">⚓ ${p.port_name}</div>
                    <div class="text-muted" style="font-size:.72rem">${p.country_name} · ${p.port_type || 'Port'}</div>
                </div>
            `).join('');

            ports.forEach(p => {
                if (!p.lat || !p.lng) return;
                const m = L.marker([p.lat, p.lng], { icon: portIcon })
                    .addTo(map)
                    .bindPopup(`
                        <strong>⚓ ${p.port_name}</strong><br>
                        <span class="text-muted">${p.country_name}</span><br>
                        Type: ${p.port_type || 'N/A'}<br>
                        Harbor: ${p.harbor_size || 'N/A'}
                    `);
                markers.push(m);
            });
        });
}

function flyTo(lat, lng, name) {
    map.flyTo([lat, lng], 8, { animate: true, duration: 1.5 });
}

document.getElementById('searchBtn').addEventListener('click', () => {
    loadPorts(document.getElementById('portSearch').value, document.getElementById('countryFilter').value);
});

document.getElementById('portSearch').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') loadPorts(this.value, document.getElementById('countryFilter').value);
});

// Initial load
loadPorts();
</script>
@endpush

