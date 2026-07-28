@extends('layouts.app')
@section('title', 'Perbandingan Negara')
@section('breadcrumb', 'Mesin Perbandingan Negara')

@section('content')
<!-- Selector -->
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-code-compare me-2 text-primary"></i>Pilih Negara untuk Dibandingkan</div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Negara 1</label>
                <select id="country1" class="form-select">
                    <option value="">— Pilih —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 text-center">
                <div class="fw-bold text-muted fs-4">VS</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Negara 2</label>
                <select id="country2" class="form-select">
                    <option value="">— Pilih —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" id="compareBtn">
                    <i class="fas fa-balance-scale me-2"></i>Bandingkan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading -->
<div id="loadingDiv" class="text-center py-5" style="display:none">
    <div class="spinner-border text-primary mb-3"></div>
    <div class="text-muted">Mengambil data dari berbagai sumber API...</div>
    <div class="text-muted small mt-1">Cuaca · Nilai Tukar · World Bank · Skor Risiko</div>
</div>

<!-- Results -->
<div id="results" style="display:none">
    <!-- Country Headers -->
    <div class="row g-3 mb-4" id="countryHeaders"></div>

    <!-- Kartu Data Utama -->
    <div class="row g-3 mb-4" id="mainDataCards"></div>

    <!-- Cuaca -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-cloud-sun me-2 text-info"></i>Perbandingan Cuaca Saat Ini</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table mb-0" id="weatherTable">
                    <thead><tr>
                        <th>Indikator Cuaca</th>
                        <th id="wh1">Negara 1</th>
                        <th id="wh2">Negara 2</th>
                        <th>Lebih Baik</th>
                    </tr></thead>
                    <tbody id="weatherBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Ekonomi & Risiko -->
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-line me-2 text-success"></i>Perbandingan Ekonomi & Risiko</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr>
                            <th>Indikator</th>
                            <th id="eh1">Negara 1</th>
                            <th id="eh2">Negara 2</th>
                            <th>Lebih Baik</th>
                        </tr></thead>
                        <tbody id="econBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-radar me-2"></i>Grafik Radar Risiko</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="radarChart" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Kesimpulan -->
    <div class="card" id="conclusionCard">
        <div class="card-header"><i class="fas fa-trophy me-2 text-warning"></i>Kesimpulan Perbandingan</div>
        <div class="card-body" id="conclusionBody"></div>
    </div>
</div>

<!-- Empty State -->
<div id="emptyState" class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-balance-scale fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Pilih dua negara untuk dibandingkan</h5>
        <p class="text-muted small">Bandingkan PDB, inflasi, nilai tukar, cuaca, dan skor risiko secara berdampingan</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
let radarChart = null;
const riskColors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff', unknown:'#666' };
const riskLabel  = { low:'Rendah', medium:'Sedang', high:'Tinggi', critical:'Kritis', unknown:'Tidak Diketahui' };

document.getElementById('compareBtn').addEventListener('click', function() {
    const c1 = document.getElementById('country1').value;
    const c2 = document.getElementById('country2').value;
    if (!c1 || !c2) { alert('Pilih dua negara yang berbeda.'); return; }
    if (c1 === c2)  { alert('Pilih dua negara yang berbeda.'); return; }

    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('results').style.display    = 'none';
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
        document.getElementById('results').style.display    = 'block';
    })
    .catch(() => {
        document.getElementById('loadingDiv').style.display = 'none';
        document.getElementById('emptyState').style.display = 'block';
    });
});

function badge(level) {
    const col = riskColors[level] || '#666';
    return `<span class="badge" style="background:${col}22;color:${col};border:1px solid ${col}">${riskLabel[level] || level}</span>`;
}

function winner(v1, v2, name1, name2, lowerIsBetter = false) {
    if (v1 === null || v2 === null || v1 === 0 || v2 === 0) return '—';
    const win = lowerIsBetter ? (v1 < v2 ? name1 : name2) : (v1 > v2 ? name1 : name2);
    const col = win === name1 ? '#58a6ff' : '#d2a8ff';
    return `<span class="badge" style="background:${col}22;color:${col};border:1px solid ${col}">🏆 ${win}</span>`;
}

function renderResults(c1, c2) {
    // === HEADERS ===
    document.getElementById('countryHeaders').innerHTML = `
        <div class="col-6">
            <div class="card text-center p-3" style="border-color:#0d6efd">
                <img src="${c1.flag_url}" alt="${c1.code}" style="height:50px;margin:0 auto 10px;border-radius:4px">
                <h5 class="mb-1">${c1.name}</h5>
                <div class="text-muted small">${c1.capital} · ${c1.region}</div>
                ${badge(c1.risk_level)}
                <div class="mt-1 text-muted small">Skor Risiko: <strong>${c1.risk_score}</strong></div>
            </div>
        </div>
        <div class="col-6">
            <div class="card text-center p-3" style="border-color:#6f42c1">
                <img src="${c2.flag_url}" alt="${c2.code}" style="height:50px;margin:0 auto 10px;border-radius:4px">
                <h5 class="mb-1">${c2.name}</h5>
                <div class="text-muted small">${c2.capital} · ${c2.region}</div>
                ${badge(c2.risk_level)}
                <div class="mt-1 text-muted small">Skor Risiko: <strong>${c2.risk_score}</strong></div>
            </div>
        </div>
    `;

    // === KARTU DATA UTAMA ===
    const cards = [
        { icon:'fa-coins',      label:'Nilai Tukar (1 USD)',  v1: c1.currency_rate_formatted, v2: c2.currency_rate_formatted, color:'#58a6ff' },
        { icon:'fa-chart-line', label:'PDB',                  v1: c1.gdp_formatted,           v2: c2.gdp_formatted,           color:'#3fb950' },
        { icon:'fa-percent',    label:'Inflasi',              v1: c1.inflation_formatted,      v2: c2.inflation_formatted,     color:'#e3b341' },
        { icon:'fa-users',      label:'Populasi',             v1: c1.population_formatted,     v2: c2.population_formatted,    color:'#d2a8ff' },
        { icon:'fa-ship',       label:'Ekspor',               v1: c1.exports_formatted,        v2: c2.exports_formatted,       color:'#ff7b72' },
        { icon:'fa-boxes',      label:'Impor',                v1: c1.imports_formatted,        v2: c2.imports_formatted,       color:'#ffa657' },
    ];

    document.getElementById('mainDataCards').innerHTML = cards.map(card => `
        <div class="col-md-4">
            <div class="card p-3">
                <div class="text-muted small mb-2"><i class="fas ${card.icon} me-1" style="color:${card.color}"></i>${card.label}</div>
                <div class="row text-center">
                    <div class="col-5">
                        <div class="fw-bold" style="color:#58a6ff;font-size:.9rem">${card.v1 || 'N/A'}</div>
                        <div class="text-muted" style="font-size:.7rem">${c1.name}</div>
                    </div>
                    <div class="col-2 text-muted d-flex align-items-center justify-content-center">VS</div>
                    <div class="col-5">
                        <div class="fw-bold" style="color:#d2a8ff;font-size:.9rem">${card.v2 || 'N/A'}</div>
                        <div class="text-muted" style="font-size:.7rem">${c2.name}</div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');

    // === CUACA ===
    document.getElementById('wh1').textContent = c1.name;
    document.getElementById('wh2').textContent = c2.name;

    const stormRiskVal = { 'RENDAH':1, 'LOW':1, 'SEDANG':2, 'MEDIUM':2, 'TINGGI':3, 'HIGH':3 };
    const weatherRows = [
        { label:'🌡 Suhu',             v1fmt: c1.temperature,      v2fmt: c2.temperature,      v1: parseFloat(c1.temperature), v2: parseFloat(c2.temperature), lower: true  },
        { label:'💨 Kecepatan Angin',  v1fmt: c1.wind_speed,       v2fmt: c2.wind_speed,       v1: parseFloat(c1.wind_speed),  v2: parseFloat(c2.wind_speed),  lower: true  },
        { label:'🌧 Curah Hujan',      v1fmt: c1.rainfall,         v2fmt: c2.rainfall,         v1: parseFloat(c1.rainfall),    v2: parseFloat(c2.rainfall),    lower: true  },
        { label:'⚡ Risiko Badai',     v1fmt: c1.storm_risk,       v2fmt: c2.storm_risk,       v1: stormRiskVal[c1.storm_risk]||1, v2: stormRiskVal[c2.storm_risk]||1, lower: true },
        { label:'🌤 Kondisi',          v1fmt: c1.weather_condition, v2fmt: c2.weather_condition, v1: null, v2: null, lower: false },
    ];

    document.getElementById('weatherBody').innerHTML = weatherRows.map(r => `
        <tr>
            <td>${r.label}</td>
            <td class="fw-bold" style="color:#58a6ff">${r.v1fmt}</td>
            <td class="fw-bold" style="color:#d2a8ff">${r.v2fmt}</td>
            <td>${winner(r.v1, r.v2, c1.name, c2.name, r.lower)}</td>
        </tr>
    `).join('');

    // === EKONOMI & RISIKO ===
    document.getElementById('eh1').textContent = c1.name;
    document.getElementById('eh2').textContent = c2.name;

    const econRows = [
        { label:'💰 PDB (USD)',        v1fmt: c1.gdp_formatted,       v2fmt: c2.gdp_formatted,       v1: c1.gdp,       v2: c2.gdp,       lower: false },
        { label:'📈 Inflasi (%)',       v1fmt: c1.inflation_formatted,  v2fmt: c2.inflation_formatted,  v1: c1.inflation, v2: c2.inflation, lower: true  },
        { label:'🚢 Ekspor',           v1fmt: c1.exports_formatted,    v2fmt: c2.exports_formatted,    v1: c1.exports,   v2: c2.exports,   lower: false },
        { label:'📦 Impor',            v1fmt: c1.imports_formatted,    v2fmt: c2.imports_formatted,    v1: c1.imports,   v2: c2.imports,   lower: false },
        { label:'👥 Populasi',         v1fmt: c1.population_formatted, v2fmt: c2.population_formatted, v1: c1.population,v2: c2.population,lower: false },
        { label:'💱 Kurs (vs USD)',     v1fmt: c1.currency_rate_formatted, v2fmt: c2.currency_rate_formatted, v1: null, v2: null, lower: false },
        { label:'⚠️ Skor Risiko Total', v1fmt: c1.risk_score,          v2fmt: c2.risk_score,          v1: c1.risk_score,v2: c2.risk_score,lower: true  },
        { label:'🌩 Risiko Cuaca',     v1fmt: c1.weather_score,       v2fmt: c2.weather_score,       v1: c1.weather_score, v2: c2.weather_score, lower: true },
        { label:'📊 Risiko Inflasi',   v1fmt: c1.inflation_score,     v2fmt: c2.inflation_score,     v1: c1.inflation_score, v2: c2.inflation_score, lower: true },
        { label:'💹 Risiko Mata Uang', v1fmt: c1.currency_score,      v2fmt: c2.currency_score,      v1: c1.currency_score, v2: c2.currency_score, lower: true },
        { label:'📰 Risiko Berita',    v1fmt: c1.news_score,          v2fmt: c2.news_score,          v1: c1.news_score, v2: c2.news_score, lower: true },
    ];

    document.getElementById('econBody').innerHTML = econRows.map(r => `
        <tr>
            <td class="small">${r.label}</td>
            <td class="fw-bold" style="color:#58a6ff">${r.v1fmt || 'N/A'}</td>
            <td class="fw-bold" style="color:#d2a8ff">${r.v2fmt || 'N/A'}</td>
            <td>${winner(r.v1, r.v2, c1.name, c2.name, r.lower)}</td>
        </tr>
    `).join('');

    // === RADAR CHART ===
    if (radarChart) radarChart.destroy();
    radarChart = new Chart(document.getElementById('radarChart'), {
        type: 'radar',
        data: {
            labels: ['Risiko Total','Cuaca','Inflasi','Mata Uang','Berita','Populasi (×10M)'],
            datasets: [
                {
                    label: c1.name,
                    data: [
                        c1.risk_score || 0, c1.weather_score || 0,
                        c1.inflation_score || 0, c1.currency_score || 0,
                        c1.news_score || 0, Math.min(100, (c1.population || 0) / 1e7)
                    ],
                    borderColor: '#0d6efd', backgroundColor: '#0d6efd22', pointBackgroundColor: '#0d6efd'
                },
                {
                    label: c2.name,
                    data: [
                        c2.risk_score || 0, c2.weather_score || 0,
                        c2.inflation_score || 0, c2.currency_score || 0,
                        c2.news_score || 0, Math.min(100, (c2.population || 0) / 1e7)
                    ],
                    borderColor: '#6f42c1', backgroundColor: '#6f42c122', pointBackgroundColor: '#6f42c1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: { r: {
                min: 0, max: 100,
                ticks: { color:'#8b949e', stepSize:20 },
                grid: { color:'#21262d' },
                pointLabels: { color:'#8b949e', font:{size:10} },
                angleLines: { color:'#21262d' }
            }},
            plugins: { legend: { labels: { color:'#8b949e' } } }
        }
    });

    // === KESIMPULAN ===
    const safer = c1.risk_score <= c2.risk_score ? c1 : c2;
    const richer = (c1.gdp || 0) >= (c2.gdp || 0) ? c1 : c2;
    const cheaperCurr = (c1.inflation || 99) <= (c2.inflation || 99) ? c1 : c2;

    document.getElementById('conclusionBody').innerHTML = `
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#1c2128">
                    <i class="fas fa-shield-alt fa-2x text-success mb-2"></i>
                    <div class="fw-bold">Lebih Aman untuk Impor</div>
                    <div class="mt-1">
                        <img src="${safer.flag_url}" style="height:20px;border-radius:2px;margin-right:6px">
                        <strong style="color:#3fb950">${safer.name}</strong>
                    </div>
                    <div class="text-muted small mt-1">Skor risiko lebih rendah (${safer.risk_score})</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#1c2128">
                    <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                    <div class="fw-bold">Ekonomi Lebih Besar</div>
                    <div class="mt-1">
                        <img src="${richer.flag_url}" style="height:20px;border-radius:2px;margin-right:6px">
                        <strong style="color:#58a6ff">${richer.name}</strong>
                    </div>
                    <div class="text-muted small mt-1">PDB: ${richer.gdp_formatted}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded text-center" style="background:#1c2128">
                    <i class="fas fa-percent fa-2x text-warning mb-2"></i>
                    <div class="fw-bold">Inflasi Lebih Stabil</div>
                    <div class="mt-1">
                        <img src="${cheaperCurr.flag_url}" style="height:20px;border-radius:2px;margin-right:6px">
                        <strong style="color:#e3b341">${cheaperCurr.name}</strong>
                    </div>
                    <div class="text-muted small mt-1">Inflasi: ${cheaperCurr.inflation_formatted}</div>
                </div>
            </div>
        </div>
    `;
}
</script>
@endpush
