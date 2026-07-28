@extends('layouts.app')
@section('title', 'Skor Risiko')
@section('breadcrumb', 'Skor Risiko')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Skor Risiko Rantai Pasok</h5>
    <button class="btn btn-primary btn-sm" id="calcAllBtn">
        <i class="fas fa-sync me-1"></i>Hitung Semua Negara
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-info"></i>Peringkat Skor Risiko</div>
            <div class="card-body"><canvas id="rankingChart" height="150"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Distribusi Tingkat Risiko</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="distChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-table me-2"></i>Data Risiko Semua Negara</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Country</th>
                    <th>Weather <small class="text-muted">×25%</small></th>
                    <th>Inflation <small class="text-muted">×30%</small></th>
                    <th>Currency <small class="text-muted">×15%</small></th>
                    <th>News <small class="text-muted">×30%</small></th>
                    <th>Total</th>
                    <th>Level</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="riskTableBody">
                @forelse($riskScores as $i => $r)
                <tr id="row-{{ $r->country_code }}">
                    <td class="text-muted">{{ $i + 1 }}</td>
                    <td>
                        <a href="{{ route('countries.show', $r->country_code) }}" class="text-decoration-none text-white fw-bold">
                            {{ $r->country->name ?? $r->country_code }}
                        </a>
                        <div class="text-muted small">{{ $r->calculated_at?->diffForHumans() }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:4px">
                                <div class="progress-bar bg-info" style="width:{{ $r->weather_score }}%"></div>
                            </div>
                            <span class="small">{{ round($r->weather_score) }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:4px">
                                <div class="progress-bar bg-warning" style="width:{{ $r->inflation_score }}%"></div>
                            </div>
                            <span class="small">{{ round($r->inflation_score) }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:4px">
                                <div class="progress-bar bg-success" style="width:{{ $r->currency_score }}%"></div>
                            </div>
                            <span class="small">{{ round($r->currency_score) }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:4px">
                                <div class="progress-bar bg-danger" style="width:{{ $r->news_score }}%"></div>
                            </div>
                            <span class="small">{{ round($r->news_score) }}</span>
                        </div>
                    </td>
                    <td class="fw-bold fs-6">{{ round($r->total_score, 1) }}</td>
                    <td><span class="badge risk-{{ $r->risk_level }}">{{ strtoupper($r->risk_level) }}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary calc-btn" data-code="{{ $r->country_code }}">
                            <i class="fas fa-sync"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data risiko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Countries not yet calculated -->
@if($countries->count() > $riskScores->count())
<div class="card mt-3">
    <div class="card-header text-warning"><i class="fas fa-clock me-2"></i>Negara Tanpa Data Risiko</div>
    <div class="card-body">
        @php $scoredCodes = $riskScores->pluck('country_code')->toArray(); @endphp
        <div class="d-flex flex-wrap gap-2">
            @foreach($countries as $c)
                @if(!in_array($c->code, $scoredCodes))
                <button class="btn btn-sm btn-outline-warning calc-btn" data-code="{{ $c->code }}">
                    <i class="fas fa-calculator me-1"></i>{{ $c->name }}
                </button>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const riskScores = @json($riskScores);
const colors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff' };

// Ranking Chart
new Chart(document.getElementById('rankingChart'), {
    type: 'bar',
    data: {
        labels: riskScores.slice(0,10).map(r => r.country?.name || r.country_code),
        datasets: [{
            label: 'Risk Score',
            data: riskScores.slice(0,10).map(r => parseFloat(r.total_score)),
            backgroundColor: riskScores.slice(0,10).map(r => colors[r.risk_level] || '#666'),
            borderRadius: 6
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } },
        scales: { x: { ticks: { color:'#8b949e' }, grid: { color:'#21262d' } },
                  y: { ticks: { color:'#8b949e' }, grid: { color:'#21262d' }, max: 100 } } }
});

// Distribution Pie
const counts = { low: 0, medium: 0, high: 0, critical: 0 };
riskScores.forEach(r => { if (counts[r.risk_level] !== undefined) counts[r.risk_level]++; });
new Chart(document.getElementById('distChart'), {
    type: 'doughnut',
    data: {
        labels: ['Low', 'Medium', 'High', 'Critical'],
        datasets: [{ data: Object.values(counts), backgroundColor: Object.values(colors) }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color:'#8b949e', font: { size: 11 } } } } }
});

// Calculate single
document.querySelectorAll('.calc-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const code = this.dataset.code;
        const orig = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        this.disabled = true;

        fetch(`/risk/calculate/${code}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) { location.reload(); }
            else { this.innerHTML = orig; this.disabled = false; }
        })
        .catch(() => { this.innerHTML = orig; this.disabled = false; });
    });
});

// Calculate All
document.getElementById('calcAllBtn').addEventListener('click', async function() {
    const codes = @json($countries->pluck('code'));
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Calculating...';
    const token = document.querySelector('meta[name="csrf-token"]').content;

    for (const code of codes) {
        try {
            await fetch(`/risk/calculate/${code}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token }
            });
        } catch(e) {}
    }
    location.reload();
});
</script>
@endpush

