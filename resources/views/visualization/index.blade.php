@extends('layouts.app')
@section('title', 'Data Visualization')
@section('breadcrumb', 'Data Visualization Dashboard')

@section('content')
<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4" id="vizTabs">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#gdpTab">
            <i class="fas fa-chart-line me-1 text-success"></i>GDP Trend
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#inflationTab">
            <i class="fas fa-percent me-1 text-warning"></i>Inflation Trend
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#currencyTab">
            <i class="fas fa-dollar-sign me-1 text-info"></i>Currency Trend
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#riskTab">
            <i class="fas fa-shield-alt me-1 text-danger"></i>Risk Trend
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#compareVizTab">
            <i class="fas fa-chart-bar me-1 text-purple"></i>Multi-Country Compare
        </a>
    </li>
</ul>

<div class="tab-content">

    <!-- GDP TREND TAB -->
    <div class="tab-pane fade show active" id="gdpTab">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-filter me-2"></i>Select Country</div>
                    <div class="card-body">
                        <select id="gdpCountrySelect" class="form-select mb-3">
                            @foreach($countries as $c)
                                <option value="{{ $c->code }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <div id="gdpStats" class="p-3 rounded" style="background:#1c2128">
                            <div class="small text-muted mb-1">Latest GDP</div>
                            <div class="fw-bold fs-5 text-success" id="gdpLatest">—</div>
                            <div class="small text-muted mt-2 mb-1">5-Year Growth</div>
                            <div class="fw-bold" id="gdpGrowth">—</div>
                        </div>
                        <div class="mt-3 small text-muted">
                            <i class="fas fa-info-circle me-1"></i>Source: World Bank API
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-line me-2 text-success"></i>GDP Trend (USD Billion)</span>
                        <select id="gdpChartType" class="form-select form-select-sm" style="width:100px">
                            <option value="line">Line</option>
                            <option value="bar">Bar</option>
                        </select>
                    </div>
                    <div class="card-body"><canvas id="gdpChart" height="160"></canvas></div>
                </div>
            </div>
        </div>
        <!-- All Countries GDP Bar Chart -->
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-success"></i>GDP Comparison — All Countries (Latest Year)</div>
            <div class="card-body"><canvas id="gdpAllChart" height="100"></canvas></div>
        </div>
    </div>

    <!-- INFLATION TREND TAB -->
    <div class="tab-pane fade" id="inflationTab">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-filter me-2"></i>Select Country</div>
                    <div class="card-body">
                        <select id="infCountrySelect" class="form-select mb-3">
                            @foreach($countries as $c)
                                <option value="{{ $c->code }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <div id="infStats" class="p-3 rounded" style="background:#1c2128">
                            <div class="small text-muted mb-1">Latest Inflation</div>
                            <div class="fw-bold fs-5" id="infLatest">—</div>
                            <div class="small text-muted mt-2 mb-1">Risk Assessment</div>
                            <div class="fw-bold" id="infRisk">—</div>
                        </div>
                        <div class="mt-3 p-2 rounded small" style="background:#1c2128;color:#8b949e">
                            <strong>Risk Thresholds:</strong><br>
                            &gt;10% = High Risk<br>
                            5–10% = Medium Risk<br>
                            &lt;5% = Low Risk
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-chart-area me-2 text-warning"></i>Inflation Trend (%)</div>
                    <div class="card-body"><canvas id="infChart" height="160"></canvas></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-warning"></i>Inflation Comparison — All Countries</div>
            <div class="card-body"><canvas id="infAllChart" height="100"></canvas></div>
        </div>
    </div>

    <!-- CURRENCY TREND TAB -->
    <div class="tab-pane fade" id="currencyTab">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-filter me-2"></i>Select Currency</div>
                    <div class="card-body">
                        <select id="currCountrySelect" class="form-select mb-3">
                            @foreach($countries as $c)
                                <option value="{{ $c->code }}" data-currency="{{ $c->currency_code }}">
                                    {{ $c->name }} ({{ $c->currency_code }})
                                </option>
                            @endforeach
                        </select>
                        <div id="currStats" class="p-3 rounded" style="background:#1c2128">
                            <div class="small text-muted mb-1">Current Rate (1 USD =)</div>
                            <div class="fw-bold fs-5 text-info" id="currRate">—</div>
                            <div class="small text-muted mt-2 mb-1">30-Day Change</div>
                            <div class="fw-bold" id="currChange">—</div>
                            <div class="small text-muted mt-2 mb-1">Currency Risk</div>
                            <div class="fw-bold" id="currRisk">—</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-chart-line me-2 text-info"></i>30-Day Exchange Rate Trend (vs USD)</div>
                    <div class="card-body"><canvas id="currChart" height="160"></canvas></div>
                </div>
            </div>
        </div>
        <!-- Current rates all countries -->
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-info"></i>Current Exchange Rates — All Monitored Currencies (vs USD)</div>
            <div class="card-body"><canvas id="currAllChart" height="100"></canvas></div>
        </div>
    </div>

    <!-- RISK TREND TAB -->
    <div class="tab-pane fade" id="riskTab">
        <div class="row g-3 mb-3">
            <!-- Risk Ranking Bar -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><i class="fas fa-sort-amount-down me-2 text-danger"></i>Risk Score Ranking — All Countries</div>
                    <div class="card-body"><canvas id="riskRankChart" height="80"></canvas></div>
                </div>
            </div>
            <!-- Risk Breakdown Stacked Bar -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><i class="fas fa-chart-bar me-2 text-warning"></i>Risk Component Breakdown (Stacked)</div>
                    <div class="card-body"><canvas id="riskStackChart" height="100"></canvas></div>
                </div>
            </div>
        </div>
        <div class="row g-3">
            <!-- Risk Level Distribution -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Risk Level Distribution</div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="riskDistChart" height="220"></canvas>
                    </div>
                </div>
            </div>
            <!-- Risk Score Detail -->
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-table me-2"></i>Risk Score Detail Table</div>
                    <div class="table-responsive" style="max-height:300px;overflow-y:auto">
                        <table class="table table-sm mb-0">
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
                                        <a href="{{ route('countries.show', $r->country_code) }}" class="text-white text-decoration-none">
                                            {{ $r->country->name ?? $r->country_code }}
                                        </a>
                                    </td>
                                    <td>{{ round($r->weather_score) }}</td>
                                    <td>{{ round($r->inflation_score) }}</td>
                                    <td>{{ round($r->currency_score) }}</td>
                                    <td>{{ round($r->news_score) }}</td>
                                    <td class="fw-bold">{{ round($r->total_score,1) }}</td>
                                    <td><span class="badge risk-{{ $r->risk_level }}">{{ strtoupper($r->risk_level) }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">No data. <a href="{{ route('risk.index') }}">Calculate risks first.</a></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MULTI-COUNTRY COMPARE TAB -->
    <div class="tab-pane fade" id="compareVizTab">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-filter me-2"></i>Select Countries to Visualize</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2" id="countryCheckboxes">
                    @foreach($countries as $c)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input country-check" type="checkbox"
                               id="chk{{ $c->code }}" value="{{ $c->code }}"
                               {{ $loop->index < 5 ? 'checked' : '' }}>
                        <label class="form-check-label small" for="chk{{ $c->code }}">{{ $c->name }}</label>
                    </div>
                    @endforeach
                </div>
                <button class="btn btn-primary btn-sm mt-3" id="updateMultiCharts">
                    <i class="fas fa-sync me-1"></i>Update Charts
                </button>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><i class="fas fa-chart-line me-2 text-success"></i>GDP Multi-Country Trend</div>
                    <div class="card-body"><canvas id="multiGdpChart" height="200"></canvas></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><i class="fas fa-chart-line me-2 text-warning"></i>Inflation Multi-Country Trend</div>
                    <div class="card-body"><canvas id="multiInfChart" height="200"></canvas></div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><i class="fas fa-chart-bar me-2 text-danger"></i>Risk Score Comparison</div>
                    <div class="card-body"><canvas id="multiRiskChart" height="80"></canvas></div>
                </div>
            </div>
        </div>
    </div>

</div><!-- end tab-content -->
@endsection

@push('scripts')
<script>
// ===================== DATA FROM PHP =====================
const gdpTrend       = @json($gdpTrend);
const inflationTrend = @json($inflationTrend);
const currencyTrend  = @json($currencyTrend);
const riskTrend      = @json($riskTrend);

const COLORS = [
    '#58a6ff','#3fb950','#e3b341','#ff7b72','#d2a8ff',
    '#79c0ff','#56d364','#f0883e','#ffa198','#a5d6ff',
    '#7ee787','#f8e3a1','#ffa657','#ff7b72','#cae8ff'
];

const riskColors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff', unknown:'#666' };

const baseChartOpts = {
    responsive: true,
    plugins: { legend: { labels: { color:'#8b949e', font:{size:10} } } },
    scales: {
        x: { ticks:{color:'#8b949e'}, grid:{color:'#21262d'} },
        y: { ticks:{color:'#8b949e'}, grid:{color:'#21262d'} }
    }
};

// ===================== GDP TAB =====================
let gdpChart = null;

function loadGdpChart(code) {
    const country = gdpTrend.find(c => c.code === code);
    const el = document.getElementById('gdpChart');
    if (gdpChart) { gdpChart.destroy(); gdpChart = null; }

    if (!country || !country.data.length) {
        el.parentElement.innerHTML = '<div class="text-center text-muted py-4">No GDP data available. <a href="/risk">Calculate risk first.</a></div>';
        return;
    }

    const vals = country.data.map(d => d.value);
    const growth = vals.length >= 2 ? (((vals[vals.length-1] - vals[0]) / vals[0]) * 100).toFixed(1) : null;

    document.getElementById('gdpLatest').textContent = '$' + vals[vals.length-1] + 'B';
    document.getElementById('gdpGrowth').innerHTML = growth
        ? `<span class="${growth >= 0 ? 'text-success' : 'text-danger'}">${growth >= 0 ? '▲' : '▼'} ${Math.abs(growth)}%</span>`
        : '—';

    const chartType = document.getElementById('gdpChartType').value;
    gdpChart = new Chart(el, {
        type: chartType,
        data: {
            labels: country.data.map(d => d.year),
            datasets: [{ label: country.country + ' GDP (B USD)', data: vals,
                borderColor:'#3fb950', backgroundColor:'#3fb95022', fill: chartType==='line',
                tension:0.4, borderRadius:6, pointRadius:4, pointBackgroundColor:'#3fb950' }]
        },
        options: baseChartOpts
    });
}

// GDP All Countries Bar
function renderGdpAll() {
    const latest = gdpTrend.map(c => ({
        country: c.country,
        value: c.data.length ? c.data[c.data.length-1].value : 0
    })).sort((a,b) => b.value - a.value);

    new Chart(document.getElementById('gdpAllChart'), {
        type: 'bar',
        data: {
            labels: latest.map(c => c.country),
            datasets: [{ label: 'GDP (USD Billion)', data: latest.map(c => c.value),
                backgroundColor: COLORS, borderRadius: 6 }]
        },
        options: { ...baseChartOpts, plugins: { legend:{display:false} } }
    });
}

document.getElementById('gdpCountrySelect').addEventListener('change', function() { loadGdpChart(this.value); });
document.getElementById('gdpChartType').addEventListener('change', function() {
    loadGdpChart(document.getElementById('gdpCountrySelect').value);
});
if (gdpTrend.length) { loadGdpChart(gdpTrend[0].code); renderGdpAll(); }

// ===================== INFLATION TAB =====================
let infChart = null;

function loadInfChart(code) {
    const country = inflationTrend.find(c => c.code === code);
    const el = document.getElementById('infChart');
    if (infChart) { infChart.destroy(); infChart = null; }

    if (!country || !country.data.length) {
        el.parentElement.innerHTML = '<div class="text-center text-muted py-4">No data available.</div>';
        return;
    }

    const vals = country.data.map(d => d.value);
    const latest = vals[vals.length-1];
    let riskText, riskColor;
    if (latest > 10)     { riskText = 'HIGH RISK';   riskColor = '#ff7b72'; }
    else if (latest > 5) { riskText = 'MEDIUM RISK'; riskColor = '#e3b341'; }
    else if (latest > 0) { riskText = 'LOW RISK';    riskColor = '#3fb950'; }
    else                 { riskText = 'DEFLATION';   riskColor = '#d2a8ff'; }

    document.getElementById('infLatest').textContent = latest.toFixed(1) + '%';
    document.getElementById('infLatest').style.color = riskColor;
    document.getElementById('infRisk').innerHTML = `<span style="color:${riskColor}">${riskText}</span>`;

    infChart = new Chart(el, {
        type: 'line',
        data: {
            labels: country.data.map(d => d.year),
            datasets: [{ label: country.country + ' Inflation (%)', data: vals,
                borderColor:'#e3b341', backgroundColor:'#e3b34122', fill:true, tension:0.4,
                pointRadius:4, pointBackgroundColor:'#e3b341' }]
        },
        options: baseChartOpts
    });
}

function renderInfAll() {
    const latest = inflationTrend.map(c => ({
        country: c.country,
        value: c.data.length ? c.data[c.data.length-1].value : 0,
    })).sort((a,b) => b.value - a.value);

    new Chart(document.getElementById('infAllChart'), {
        type: 'bar',
        data: {
            labels: latest.map(c => c.country),
            datasets: [{ label: 'Inflation (%)', data: latest.map(c => c.value),
                backgroundColor: latest.map(c => c.value > 10 ? '#ff7b72' : c.value > 5 ? '#e3b341' : '#3fb950'),
                borderRadius:6 }]
        },
        options: { ...baseChartOpts, plugins: { legend:{display:false} } }
    });
}

document.getElementById('infCountrySelect').addEventListener('change', function() { loadInfChart(this.value); });
if (inflationTrend.length) { loadInfChart(inflationTrend[0].code); renderInfAll(); }

// ===================== CURRENCY TAB =====================
let currChart = null;

function loadCurrChart(code) {
    const country = currencyTrend.find(c => c.code === code);
    if (!country) return;

    document.getElementById('currRate').textContent = country.current_rate.toFixed(country.current_rate > 100 ? 0 : 4) + ' ' + country.currency_code;

    const history = country.history;
    const first = history[0].rate;
    const last  = history[history.length-1].rate;
    const change = (((last - first) / first) * 100).toFixed(2);
    document.getElementById('currChange').innerHTML = `<span class="${change >= 0 ? 'text-danger' : 'text-success'}">${change >= 0 ? '▲ Weakened' : '▼ Strengthened'} ${Math.abs(change)}%</span>`;

    const baselines = {IDR:15000,CNY:7.1,EUR:0.92,JPY:130,AUD:1.52,INR:82,BRL:5.2,SGD:1.35,KRW:1300,MYR:4.4,THB:35,GBP:0.79};
    const bl = baselines[country.currency_code];
    if (bl) {
        const dev = Math.abs((last - bl) / bl * 100).toFixed(1);
        let riskText = dev > 20 ? 'HIGH' : dev > 10 ? 'MEDIUM' : dev > 5 ? 'LOW' : 'STABLE';
        let riskColor = dev > 20 ? '#ff7b72' : dev > 10 ? '#e3b341' : dev > 5 ? '#58a6ff' : '#3fb950';
        document.getElementById('currRisk').innerHTML = `<span style="color:${riskColor}">${riskText} (${dev}% dev)</span>`;
    }

    if (currChart) { currChart.destroy(); currChart = null; }
    currChart = new Chart(document.getElementById('currChart'), {
        type: 'line',
        data: {
            labels: history.map(h => h.date),
            datasets: [{ label: '1 USD = ' + country.currency_code,
                data: history.map(h => h.rate),
                borderColor:'#58a6ff', backgroundColor:'#58a6ff15', fill:true, tension:0.4, pointRadius:1 }]
        },
        options: { ...baseChartOpts, plugins:{ legend:{ labels:{color:'#8b949e'} } } }
    });
}

function renderCurrAll() {
    const items = currencyTrend.filter(c => c.current_rate < 100); // hanya non-IDR/KRW scale
    new Chart(document.getElementById('currAllChart'), {
        type: 'bar',
        data: {
            labels: currencyTrend.map(c => c.currency_code + ' (' + c.code + ')'),
            datasets: [{ label: 'Rate vs USD', data: currencyTrend.map(c => c.current_rate),
                backgroundColor: COLORS, borderRadius:6 }]
        },
        options: { ...baseChartOpts, plugins:{legend:{display:false}},
            scales:{ x:{ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                     y:{type:'logarithmic',ticks:{color:'#8b949e'},grid:{color:'#21262d'}} } }
    });
}

document.getElementById('currCountrySelect').addEventListener('change', function() { loadCurrChart(this.value); });
if (currencyTrend.length) { loadCurrChart(currencyTrend[0].code); renderCurrAll(); }

// ===================== RISK TAB =====================
function renderRiskCharts() {
    if (!riskTrend.length) return;
    const sorted = [...riskTrend].sort((a,b) => b.total_score - a.total_score);

    // Ranking bar
    new Chart(document.getElementById('riskRankChart'), {
        type: 'bar',
        data: {
            labels: sorted.map(r => r.country),
            datasets: [{ label: 'Risk Score', data: sorted.map(r => r.total_score),
                backgroundColor: sorted.map(r => riskColors[r.risk_level] || '#666'), borderRadius:6 }]
        },
        options: { ...baseChartOpts, plugins:{legend:{display:false}},
            scales:{x:{ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                    y:{max:100,ticks:{color:'#8b949e'},grid:{color:'#21262d'}}} }
    });

    // Stacked breakdown
    new Chart(document.getElementById('riskStackChart'), {
        type: 'bar',
        data: {
            labels: sorted.map(r => r.country),
            datasets: [
                { label:'Weather (×25%)',   data: sorted.map(r => +(r.weather_score*0.25).toFixed(1)),   backgroundColor:'#58a6ff', borderRadius:0 },
                { label:'Inflation (×30%)', data: sorted.map(r => +(r.inflation_score*0.30).toFixed(1)), backgroundColor:'#e3b341', borderRadius:0 },
                { label:'Currency (×15%)',  data: sorted.map(r => +(r.currency_score*0.15).toFixed(1)),  backgroundColor:'#3fb950', borderRadius:0 },
                { label:'News (×30%)',      data: sorted.map(r => +(r.news_score*0.30).toFixed(1)),      backgroundColor:'#ff7b72', borderRadius:4  },
            ]
        },
        options: { ...baseChartOpts, scales:{
            x:{stacked:true,ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
            y:{stacked:true,max:100,ticks:{color:'#8b949e'},grid:{color:'#21262d'}}
        }}
    });

    // Distribution donut
    const counts = {low:0,medium:0,high:0,critical:0};
    riskTrend.forEach(r => { if(counts[r.risk_level]!==undefined) counts[r.risk_level]++; });
    new Chart(document.getElementById('riskDistChart'), {
        type: 'doughnut',
        data: {
            labels: ['Low','Medium','High','Critical'],
            datasets: [{ data: Object.values(counts),
                backgroundColor: Object.values(riskColors).slice(0,4), borderWidth:2, borderColor:'#161b22' }]
        },
        options: { responsive:true, plugins:{legend:{position:'bottom',labels:{color:'#8b949e',font:{size:11}}}} }
    });
}
renderRiskCharts();

// ===================== MULTI-COUNTRY TAB =====================
let multiGdpChart = null, multiInfChart = null, multiRiskChart = null;

function updateMultiCharts() {
    const selected = [...document.querySelectorAll('.country-check:checked')].map(el => el.value);
    if (!selected.length) return;

    // Multi GDP
    const gdpSel = gdpTrend.filter(c => selected.includes(c.code));
    const allYears = [...new Set(gdpSel.flatMap(c => c.data.map(d => d.year)))].sort();
    if (multiGdpChart) multiGdpChart.destroy();
    multiGdpChart = new Chart(document.getElementById('multiGdpChart'), {
        type:'line',
        data: {
            labels: allYears,
            datasets: gdpSel.map((c, i) => ({
                label: c.country, tension:0.4, pointRadius:3,
                borderColor: COLORS[i % COLORS.length],
                backgroundColor: 'transparent',
                data: allYears.map(y => { const pt = c.data.find(d => d.year === y); return pt ? pt.value : null; })
            }))
        },
        options: baseChartOpts
    });

    // Multi Inflation
    const infSel = inflationTrend.filter(c => selected.includes(c.code));
    const infYears = [...new Set(infSel.flatMap(c => c.data.map(d => d.year)))].sort();
    if (multiInfChart) multiInfChart.destroy();
    multiInfChart = new Chart(document.getElementById('multiInfChart'), {
        type:'line',
        data: {
            labels: infYears,
            datasets: infSel.map((c, i) => ({
                label: c.country, tension:0.4, pointRadius:3,
                borderColor: COLORS[i % COLORS.length], backgroundColor:'transparent',
                data: infYears.map(y => { const pt = c.data.find(d => d.year === y); return pt ? pt.value : null; })
            }))
        },
        options: baseChartOpts
    });

    // Multi Risk
    const riskSel = riskTrend.filter(r => selected.includes(r.code));
    if (multiRiskChart) multiRiskChart.destroy();
    multiRiskChart = new Chart(document.getElementById('multiRiskChart'), {
        type:'bar',
        data: {
            labels: riskSel.map(r => r.country),
            datasets: [{ label:'Total Risk Score', data: riskSel.map(r => r.total_score),
                backgroundColor: riskSel.map(r => riskColors[r.risk_level] || '#666'), borderRadius:6 }]
        },
        options: { ...baseChartOpts, plugins:{legend:{display:false}},
            scales:{x:{ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                    y:{max:100,ticks:{color:'#8b949e'},grid:{color:'#21262d'}}} }
    });
}

document.getElementById('updateMultiCharts').addEventListener('click', updateMultiCharts);
updateMultiCharts();
</script>
@endpush
