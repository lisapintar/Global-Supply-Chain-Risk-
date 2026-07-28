@extends('layouts.app')
@section('title', 'Dasbor')
@section('breadcrumb', 'Dasbor')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#0d6efd22;color:#58a6ff"><i class="fas fa-globe"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $totalCountries }}</div>
                    <div class="text-muted small">Countries</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#ffa50022;color:#e3b341"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ round($avgRisk, 1) }}</div>
                    <div class="text-muted small">Rata-rata Risiko</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f8514922;color:#ff7b72"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $highRiskCount }}</div>
                    <div class="text-muted small">Risiko Tinggi</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#6f42c122;color:#d2a8ff"><i class="fas fa-newspaper"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $newsCount }}</div>
                    <div class="text-muted small">Berita Tersimpan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- World Map -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-map me-2 text-primary"></i>Peta Risiko Global</span>
                <span class="badge bg-secondary">Live</span>
            </div>
            <div class="card-body p-0">
                <div id="worldMap" style="height:380px;border-radius:0 0 10px 10px;"></div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bell me-2 text-warning"></i>Peringatan</span>
                @if($unreadAlerts > 0)
                    <span class="badge bg-danger">{{ $unreadAlerts }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($alerts as $alert)
                <div class="p-3 border-bottom" style="border-color:#21262d!important">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="badge risk-{{ $alert->severity }}">{{ strtoupper($alert->severity) }}</span>
                        <span class="text-muted" style="font-size:.7rem">{{ $alert->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 small">{{ $alert->message }}</p>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                    <p class="mb-0 small">Tidak ada peringatan aktif</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Risk Scores Table + Chart -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2 text-info"></i>Skor Risiko Terbaru</span>
                <a href="{{ route('risk.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Country</th>
                            <th>Weather</th>
                            <th>Inflation</th>
                            <th>Currency</th>
                            <th>News</th>
                            <th>Total</th>
                            <th>Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riskScores as $r)
                        <tr>
                            <td>
                                <a href="{{ route('countries.show', $r->country_code) }}" class="text-decoration-none text-white">
                                    {{ $r->country->name ?? $r->country_code }}
                                </a>
                            </td>
                            <td>{{ round($r->weather_score) }}</td>
                            <td>{{ round($r->inflation_score) }}</td>
                            <td>{{ round($r->currency_score) }}</td>
                            <td>{{ round($r->news_score) }}</td>
                            <td class="fw-bold">{{ round($r->total_score, 1) }}</td>
                            <td><span class="badge risk-{{ $r->risk_level }}">{{ strtoupper($r->risk_level) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada skor risiko. <a href="{{ route('risk.index') }}">Hitung sekarang</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-success"></i>Distribusi Risiko</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="riskChart" style="max-height:280px"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Map
const map = L.map('worldMap', { zoomControl: true, scrollWheelZoom: false }).setView([20, 0], 2);
L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '© CartoDB', maxZoom: 19
}).addTo(map);

const riskColors = { low: '#0d6efd', medium: '#e3b341', high: '#ff7b72', critical: '#d2a8ff', unknown: '#666' };
const mapData = @json($mapData);

mapData.forEach(c => {
    if (!c.lat || !c.lng) return;
    const color = riskColors[c.risk_level] || '#666';
    L.circleMarker([c.lat, c.lng], {
        radius: 8, fillColor: color, color: '#fff', weight: 1, opacity: 0.9, fillOpacity: 0.7
    }).addTo(map).bindPopup(`
        <strong>${c.name}</strong><br>
        Risk Level: <span style="color:${color}">${(c.risk_level||'unknown').toUpperCase()}</span><br>
        Score: ${c.risk_score || 'N/A'}
    `);
});

// Risk Chart
const scores = @json($riskScores);
const labels = scores.map(r => r.country?.name || r.country_code).slice(0, 8);
const values = scores.map(r => parseFloat(r.total_score)).slice(0, 8);
const bgColors = scores.slice(0, 8).map(r => {
    const m = { low:'#0d6efd', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff' };
    return m[r.risk_level] || '#666';
});

new Chart(document.getElementById('riskChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{ label: 'Risk Score', data: values, backgroundColor: bgColors, borderRadius: 6 }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: '#8b949e', font: { size: 10 } }, grid: { color: '#21262d' } },
            y: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' }, max: 100 }
        }
    }
});
</script>
@endpush

