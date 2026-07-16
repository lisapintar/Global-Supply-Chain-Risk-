@extends('layouts.app')
@section('title', 'Country Comparison')
@section('breadcrumb', 'Country Comparison Engine')

@section('content')
<!-- Selector -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-code-compare me-2 text-primary"></i>Select Countries to Compare</div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Country 1</label>
                <select id="country1" class="form-select">
                    <option value="">— Select —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 text-center">
                <div class="fw-bold text-muted fs-4">VS</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Country 2</label>
                <select id="country2" class="form-select">
                    <option value="">— Select —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" id="compareBtn">
                    <i class="fas fa-balance-scale me-2"></i>Compare
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading -->
<div id="loadingDiv" class="text-center py-5" style="display:none">
    <div class="spinner-border text-primary mb-3"></div>
    <div class="text-muted">Fetching data from multiple sources...</div>
</div>

<!-- Results -->
<div id="results" style="display:none">
    <!-- Country Headers -->
    <div class="row g-3 mb-3" id="countryHeaders"></div>

    <!-- Comparison Table -->
    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><i class="fas fa-table me-2"></i>Metric Comparison</div>
                <div class="table-responsive">
                    <table class="table mb-0" id="compTable">
                        <thead><tr>
                            <th>Metric</th>
                            <th id="h1">Country 1</th>
                            <th id="h2">Country 2</th>
                            <th>Winner</th>
                        </tr></thead>
                        <tbody id="compBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-radar me-2"></i>Radar Comparison</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="radarChart" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Empty State -->
<div id="emptyState" class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-balance-scale fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Select two countries to compare</h5>
        <p class="text-muted small">Compare GDP, inflation, risk levels, weather, and currency side by side</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
let radarChart = null;

document.getElementById('compareBtn').addEventListener('click', function() {
    const c1 = document.getElementById('country1').value;
    const c2 = document.getElementById('country2').value;
    if (!c1 || !c2) { alert('Please select two different countries.'); return; }
    if (c1 === c2) { alert('Please select two different countries.'); return; }

    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('results').style.display = 'none';
    document.getElementById('loadingDiv').style.display = 'block';

    fetch('/compare', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ country1: c1, country2: c2 })
    })
    .then(r => r.json())
    .then(data => {
        renderResults(data.country1, data.country2);
        document.getElementById('loadingDiv').style.display = 'none';
        document.getElementById('results').style.display = 'block';
    })
    .catch(() => {
        document.getElementById('loadingDiv').style.display = 'none';
        document.getElementById('emptyState').style.display = 'block';
    });
});

function renderResults(c1, c2) {
    const riskColors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff', unknown:'#666' };

    // Headers
    document.getElementById('countryHeaders').innerHTML = `
        <div class="col-6">
            <div class="card text-center p-3" style="border-color:#0d6efd">
                <img src="${c1.flag_url || ''}" alt="${c1.code}" style="height:40px;margin:0 auto 10px;border-radius:4px">
                <h5 class="mb-1">${c1.name}</h5>
                <span class="badge" style="background:${riskColors[c1.risk_level] || '#666'}22;color:${riskColors[c1.risk_level] || '#666'};border:1px solid ${riskColors[c1.risk_level] || '#666'}">
                    ${(c1.risk_level || 'unknown').toUpperCase()} RISK — ${c1.risk_score}
                </span>
            </div>
        </div>
        <div class="col-6">
            <div class="card text-center p-3" style="border-color:#6f42c1">
                <img src="${c2.flag_url || ''}" alt="${c2.code}" style="height:40px;margin:0 auto 10px;border-radius:4px">
                <h5 class="mb-1">${c2.name}</h5>
                <span class="badge" style="background:${riskColors[c2.risk_level] || '#666'}22;color:${riskColors[c2.risk_level] || '#666'};border:1px solid ${riskColors[c2.risk_level] || '#666'}">
                    ${(c2.risk_level || 'unknown').toUpperCase()} RISK — ${c2.risk_score}
                </span>
            </div>
        </div>
    `;

    document.getElementById('h1').textContent = c1.name;
    document.getElementById('h2').textContent = c2.name;

    // Table
    const gdp1 = c1.gdp ? (c1.gdp / 1e9).toFixed(0) + 'B' : 'N/A';
    const gdp2 = c2.gdp ? (c2.gdp / 1e9).toFixed(0) + 'B' : 'N/A';
    const metrics = [
        { label: '💰 GDP (USD)', v1: c1.gdp, v2: c2.gdp, fmt1: '$'+gdp1, fmt2: '$'+gdp2, higher: 'better' },
        { label: '📈 Inflation %', v1: c1.inflation, v2: c2.inflation, fmt1: c1.inflation ? c1.inflation.toFixed(1)+'%' : 'N/A', fmt2: c2.inflation ? c2.inflation.toFixed(1)+'%' : 'N/A', higher: 'worse' },
        { label: '⚠️ Total Risk Score', v1: c1.risk_score, v2: c2.risk_score, fmt1: c1.risk_score, fmt2: c2.risk_score, higher: 'worse' },
        { label: '🌩 Weather Risk', v1: c1.weather_score, v2: c2.weather_score, fmt1: c1.weather_score, fmt2: c2.weather_score, higher: 'worse' },
        { label: '💱 Currency Risk', v1: c1.currency_score, v2: c2.currency_score, fmt1: c1.currency_score, fmt2: c2.currency_score, higher: 'worse' },
        { label: '📰 News Risk', v1: c1.news_score, v2: c2.news_score, fmt1: c1.news_score, fmt2: c2.news_score, higher: 'worse' },
        { label: '🌡 Temperature', v1: c1.weather?.temperature, v2: c2.weather?.temperature, fmt1: (c1.weather?.temperature||'N/A')+'°C', fmt2: (c2.weather?.temperature||'N/A')+'°C', higher: null },
        { label: '💨 Wind Speed', v1: c1.weather?.wind_speed, v2: c2.weather?.wind_speed, fmt1: (c1.weather?.wind_speed||'N/A')+' km/h', fmt2: (c2.weather?.wind_speed||'N/A')+' km/h', higher: 'worse' },
        { label: '💱 Currency Rate (vs USD)', v1: null, v2: null, fmt1: (c1.currency_rate||'N/A')+' '+c1.currency_code, fmt2: (c2.currency_rate||'N/A')+' '+c2.currency_code, higher: null },
    ];

    document.getElementById('compBody').innerHTML = metrics.map(m => {
        let winner = '—';
        if (m.v1 !== null && m.v2 !== null && m.v1 !== undefined && m.v2 !== undefined) {
            if (m.higher === 'better') winner = m.v1 > m.v2 ? `<span class="badge bg-primary">${c1.name}</span>` : `<span class="badge" style="background:#6f42c1">${c2.name}</span>`;
            else if (m.higher === 'worse') winner = m.v1 < m.v2 ? `<span class="badge bg-primary">${c1.name}</span>` : `<span class="badge" style="background:#6f42c1">${c2.name}</span>`;
        }
        return `<tr>
            <td class="small">${m.label}</td>
            <td class="fw-bold text-info">${m.fmt1}</td>
            <td class="fw-bold" style="color:#d2a8ff">${m.fmt2}</td>
            <td>${winner}</td>
        </tr>`;
    }).join('');

    // Radar Chart
    if (radarChart) radarChart.destroy();
    radarChart = new Chart(document.getElementById('radarChart'), {
        type: 'radar',
        data: {
            labels: ['Total Risk', 'Weather', 'Inflation', 'Currency', 'News', 'Pop. Score'],
            datasets: [
                {
                    label: c1.name,
                    data: [c1.risk_score||0, c1.weather_score||0, c1.inflation_score||0, c1.currency_score||0, c1.news_score||0, Math.min(100, (c1.population||0)/1e7)],
                    borderColor: '#0d6efd', backgroundColor: '#0d6efd22', pointBackgroundColor: '#0d6efd'
                },
                {
                    label: c2.name,
                    data: [c2.risk_score||0, c2.weather_score||0, c2.inflation_score||0, c2.currency_score||0, c2.news_score||0, Math.min(100, (c2.population||0)/1e7)],
                    borderColor: '#6f42c1', backgroundColor: '#6f42c122', pointBackgroundColor: '#6f42c1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: { r: { min: 0, max: 100, ticks: { color:'#8b949e', stepSize: 20 }, grid: { color:'#21262d' }, pointLabels: { color:'#8b949e', font:{size:10} }, angleLines: { color:'#21262d' } } },
            plugins: { legend: { labels: { color: '#8b949e' } } }
        }
    });
}
</script>
@endpush
