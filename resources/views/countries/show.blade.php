@extends('layouts.app')
@section('title', $country->name)
@section('breadcrumb', 'Countries / ' . $country->name)

@section('content')
<!-- Header -->
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <img src="{{ $country->flag_url }}" alt="{{ $country->code }}"
                 style="height:70px;border-radius:6px;box-shadow:0 0 0 2px #21262d">
            <div>
                <h3 class="mb-0">{{ $country->name }}</h3>
                @if(!empty($restData['official_name']) && $restData['official_name'] !== $country->name)
                    <div class="text-muted small">{{ $restData['official_name'] }}</div>
                @endif
                <div class="d-flex flex-wrap gap-2 mt-1">
                    <span class="badge bg-dark"><i class="fas fa-map-marker-alt me-1"></i>{{ $country->capital ?? '—' }}</span>
                    <span class="badge bg-dark"><i class="fas fa-globe-asia me-1"></i>{{ $country->region ?? '—' }}</span>
                    @if(!empty($restData['subregion']))
                        <span class="badge bg-dark">{{ $restData['subregion'] }}</span>
                    @endif
                    @if(!empty($restData['tld']))
                        <span class="badge bg-dark">{{ $restData['tld'] }}</span>
                    @endif
                </div>
            </div>
            <div class="ms-auto d-flex gap-2 flex-wrap">
                @if($riskScore)
                    <span class="badge risk-{{ $riskScore->risk_level }} px-3 py-2 fs-6">
                        {{ strtoupper($riskScore->risk_level) }} RISK — {{ round($riskScore->total_score,1) }}
                    </span>
                @endif
                <form method="POST" action="{{ route('watchlist.store') }}">
                    @csrf
                    <input type="hidden" name="country_code" value="{{ $country->code }}">
                    <button type="submit" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-star me-1"></i>Watch
                    </button>
                </form>
                <button class="btn btn-sm btn-outline-danger" id="calcRiskBtn" data-code="{{ $country->code }}">
                    <i class="fas fa-calculator me-1"></i>Calculate Risk
                </button>
            </div>
        </div>
    </div>
</div>

<!-- REST Countries Info Cards -->
@if($restData)
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-info-circle me-2 text-info"></i>Country Profile <span class="badge bg-success ms-2" style="font-size:.65rem">via REST Countries API</span></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6 col-md-3 text-center">
                        <div class="text-muted small mb-1"><i class="fas fa-users me-1"></i>Population</div>
                        <div class="fw-bold">{{ number_format(($restData['population'] ?? $country->population) / 1e6, 1) }}M</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div class="text-muted small mb-1"><i class="fas fa-ruler-combined me-1"></i>Area</div>
                        <div class="fw-bold">{{ !empty($restData['area']) ? number_format($restData['area']) . ' km²' : '—' }}</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div class="text-muted small mb-1"><i class="fas fa-phone me-1"></i>Calling Code</div>
                        <div class="fw-bold">{{ $restData['calling_code'] ?? '—' }}</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div class="text-muted small mb-1"><i class="fas fa-clock me-1"></i>Timezone</div>
                        <div class="fw-bold" style="font-size:.8rem">{{ $restData['timezones'][0] ?? '—' }}</div>
                    </div>

                    <!-- Currencies -->
                    <div class="col-md-6">
                        <div class="text-muted small mb-2"><i class="fas fa-coins me-1"></i>Currencies</div>
                        @foreach($restData['currencies'] ?? [] as $code => $cur)
                        <span class="badge me-1" style="background:#1c2128;border:1px solid #21262d;font-size:.8rem">
                            {{ $code }} — {{ $cur['name'] }} {{ $cur['symbol'] ? '('.$cur['symbol'].')' : '' }}
                        </span>
                        @endforeach
                    </div>

                    <!-- Languages -->
                    <div class="col-md-6">
                        <div class="text-muted small mb-2"><i class="fas fa-language me-1"></i>Languages</div>
                        @foreach(($restData['languages'] ?? []) as $lang)
                        <span class="badge me-1 bg-dark" style="font-size:.8rem">{{ $lang }}</span>
                        @endforeach
                    </div>

                    <!-- Borders -->
                    @if(!empty($restData['borders']))
                    <div class="col-12">
                        <div class="text-muted small mb-2"><i class="fas fa-border-all me-1"></i>Bordering Countries</div>
                        @foreach($restData['borders'] as $border)
                        <a href="{{ route('countries.show', $border) }}" class="badge me-1 text-decoration-none"
                           style="background:#1c2128;border:1px solid #21262d;font-size:.8rem;color:#8b949e">
                            {{ $border }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <!-- Currency Rate Card -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-dollar-sign me-2 text-success"></i>Exchange Rate</div>
            <div class="card-body text-center py-4">
                @foreach($restData['currencies'] ?? [] as $curCode => $cur)
                <div class="display-6 fw-bold text-success mb-1">
                    {{ $currRate ? number_format($currRate, $currRate > 100 ? 0 : 4) : '—' }}
                </div>
                <div class="text-muted">1 USD = {{ $curCode }} {{ $cur['symbol'] ?? '' }}</div>
                @break
                @endforeach
                <div class="mt-2 small text-muted">Source: open.er-api.com</div>
            </div>
        </div>
        @if(!empty($restData['google_maps']))
        <a href="{{ $restData['google_maps'] }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100">
            <i class="fas fa-map me-1"></i>View on Google Maps
        </a>
        @endif
    </div>
</div>
@endif

<!-- Stat Cards Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1"><i class="fas fa-chart-line me-1"></i>GDP</div>
            @php $gdp = collect($econData['gdp'] ?? [])->sortByDesc('year')->first(); @endphp
            <div class="fw-bold">{{ $gdp ? '$' . number_format($gdp['value'] / 1e9, 0) . 'B' : '—' }}</div>
            <div class="text-muted" style="font-size:.7rem">{{ $gdp['year'] ?? '' }} · World Bank</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1"><i class="fas fa-percent me-1"></i>Inflation</div>
            @php $inf = collect($econData['inflation'] ?? [])->sortByDesc('year')->first(); @endphp
            <div class="fw-bold {{ ($inf['value'] ?? 0) > 5 ? 'text-danger' : 'text-success' }}">
                {{ $inf ? number_format($inf['value'], 1) . '%' : '—' }}
            </div>
            <div class="text-muted" style="font-size:.7rem">{{ $inf['year'] ?? '' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1"><i class="fas fa-ship me-1"></i>Exports</div>
            @php $exp = collect($econData['exports'] ?? [])->sortByDesc('year')->first(); @endphp
            <div class="fw-bold text-info">{{ $exp ? '$' . number_format($exp['value'] / 1e9, 0) . 'B' : '—' }}</div>
            <div class="text-muted" style="font-size:.7rem">{{ $exp['year'] ?? '' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1"><i class="fas fa-boxes me-1"></i>Imports</div>
            @php $imp = collect($econData['imports'] ?? [])->sortByDesc('year')->first(); @endphp
            <div class="fw-bold text-warning">{{ $imp ? '$' . number_format($imp['value'] / 1e9, 0) . 'B' : '—' }}</div>
            <div class="text-muted" style="font-size:.7rem">{{ $imp['year'] ?? '' }}</div>
        </div>
    </div>
</div>

<!-- Risk + Weather -->
<div class="row g-3 mb-4">
    @if($riskScore)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-shield-alt me-2 text-danger"></i>Risk Score Breakdown</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="text-center">
                        <div class="display-5 fw-bold risk-{{ $riskScore->risk_level }}" style="-webkit-text-fill-color:unset">
                            {{ round($riskScore->total_score, 1) }}
                        </div>
                        <div class="small text-muted">Total Score</div>
                        <span class="badge risk-{{ $riskScore->risk_level }} mt-1">{{ strtoupper($riskScore->risk_level) }}</span>
                    </div>
                    <div class="flex-grow-1">
                        @foreach([
                            ['label'=>'Weather',         'val'=>$riskScore->weather_score,   'color'=>'info',    'weight'=>'25%'],
                            ['label'=>'Inflation',       'val'=>$riskScore->inflation_score, 'color'=>'warning', 'weight'=>'30%'],
                            ['label'=>'Currency',        'val'=>$riskScore->currency_score,  'color'=>'success', 'weight'=>'15%'],
                            ['label'=>'News Sentiment',  'val'=>$riskScore->news_score,      'color'=>'danger',  'weight'=>'30%'],
                        ] as $item)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>{{ $item['label'] }} <span class="text-muted">(×{{ $item['weight'] }})</span></span>
                                <span>{{ round($item['val']) }}/100</span>
                            </div>
                            <div class="progress" style="height:6px">
                                <div class="progress-bar bg-{{ $item['color'] }}" style="width:{{ $item['val'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="text-muted small text-center p-2 rounded" style="background:#1c2128">
                    <i class="fas fa-info-circle me-1"></i>
                    Formula: Weather×25% + Inflation×30% + Currency×15% + News×30%
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="col-md-{{ $riskScore ? '6' : '12' }}">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-cloud-sun me-2 text-info"></i>Current Weather
                <span class="badge bg-success ms-2" style="font-size:.65rem">Open-Meteo API</span>
            </div>
            <div class="card-body">
                @if($weatherData)
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-3" style="background:#1c2128;border-radius:8px">
                            <i class="fas fa-thermometer-half fa-2x text-warning mb-2"></i>
                            <div class="fw-bold fs-5">{{ $weatherData['temperature'] ?? '—' }}°C</div>
                            <div class="small text-muted">Temperature</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3" style="background:#1c2128;border-radius:8px">
                            <i class="fas fa-wind fa-2x text-info mb-2"></i>
                            <div class="fw-bold fs-5">{{ $weatherData['wind_speed'] ?? '—' }} km/h</div>
                            <div class="small text-muted">Wind Speed</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3" style="background:#1c2128;border-radius:8px">
                            <i class="fas fa-cloud-rain fa-2x text-primary mb-2"></i>
                            <div class="fw-bold fs-5">{{ $weatherData['rainfall'] ?? '—' }} mm</div>
                            <div class="small text-muted">Rainfall</div>
                        </div>
                    </div>
                    <div class="col-6">
                        @php $sr = $weatherData['storm_risk'] ?? 'low'; @endphp
                        <div class="p-3" style="background:#1c2128;border-radius:8px">
                            <i class="fas fa-bolt fa-2x {{ $sr==='high'?'text-danger':($sr==='medium'?'text-warning':'text-success') }} mb-2"></i>
                            <div class="fw-bold fs-5">{{ strtoupper($sr) }}</div>
                            <div class="small text-muted">Storm Risk</div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-2 small text-muted">{{ $weatherData['weather_condition'] ?? '' }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Charts: GDP, Inflation, Exports, Imports -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-line me-2 text-success"></i>GDP Trend (USD Billion)</div>
            <div class="card-body"><canvas id="gdpChart" height="180"></canvas></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-area me-2 text-warning"></i>Inflation Trend (%)</div>
            <div class="card-body"><canvas id="infChart" height="180"></canvas></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-ship me-2 text-info"></i>Exports Trend (USD Billion)</div>
            <div class="card-body"><canvas id="expChart" height="180"></canvas></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-boxes me-2 text-danger"></i>Imports Trend (USD Billion)</div>
            <div class="card-body"><canvas id="impChart" height="180"></canvas></div>
        </div>
    </div>
</div>

<!-- Risk Result -->
<div id="riskResult" class="mt-3" style="display:none">
    <div class="card border-success">
        <div class="card-body" id="riskResultContent"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const gdpData = @json($gdpSeries);
const infData = @json($infSeries);
const expData = @json($expSeries);
const impData = @json($impSeries);

const chartOpts = {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
        x: { ticks: { color:'#8b949e' }, grid: { color:'#21262d' } },
        y: { ticks: { color:'#8b949e' }, grid: { color:'#21262d' } }
    }
};

function makeChart(id, data, color, divisor = 1e9) {
    if (!data.length) return;
    new Chart(document.getElementById(id), {
        type: 'line',
        data: {
            labels: data.map(d => d.year),
            datasets: [{
                data: data.map(d => (d.value / divisor).toFixed(2)),
                borderColor: color,
                backgroundColor: color + '22',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: color
            }]
        },
        options: chartOpts
    });
}

makeChart('gdpChart', gdpData, '#3fb950');
makeChart('infChart', infData, '#e3b341', 1);   // inflation tidak dibagi
makeChart('expChart', expData, '#58a6ff');
makeChart('impChart', impData, '#ff7b72');

// Fix: inflation tidak pakai divisor 1e9
if (infData.length) {
    // Re-render inflation chart correctly
    const existingChart = Chart.getChart('infChart');
    if (existingChart) existingChart.destroy();
    new Chart(document.getElementById('infChart'), {
        type: 'line',
        data: {
            labels: infData.map(d => d.year),
            datasets: [{
                data: infData.map(d => parseFloat(d.value).toFixed(2)),
                borderColor: '#e3b341',
                backgroundColor: '#e3b34122',
                fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#e3b341'
            }]
        },
        options: chartOpts
    });
}

// Calculate Risk
document.getElementById('calcRiskBtn')?.addEventListener('click', function() {
    const code = this.dataset.code;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Calculating...';
    this.disabled = true;

    fetch(`/risk/calculate/${code}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const d = data.data;
            const colors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72', critical:'#d2a8ff' };
            const col = colors[d.risk_level] || '#fff';
            document.getElementById('riskResultContent').innerHTML = `
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="text-center">
                        <div class="fs-3 fw-bold" style="color:${col}">${d.total_score}</div>
                        <div class="small text-muted">Total Score</div>
                    </div>
                    <div>
                        <span class="badge px-3 py-2 fs-6" style="background:${col}22;color:${col};border:1px solid ${col}">${d.risk_level.toUpperCase()}</span>
                    </div>
                    <div class="small text-muted">
                        Weather: ${d.weather_score} &nbsp;|&nbsp;
                        Inflation: ${d.inflation_score} &nbsp;|&nbsp;
                        Currency: ${d.currency_score} &nbsp;|&nbsp;
                        News: ${d.news_score}
                    </div>
                </div>
            `;
            document.getElementById('riskResult').style.display = 'block';
        }
        this.innerHTML = '<i class="fas fa-calculator me-1"></i>Calculate Risk';
        this.disabled = false;
    })
    .catch(() => {
        this.innerHTML = '<i class="fas fa-calculator me-1"></i>Calculate Risk';
        this.disabled = false;
    });
});
</script>
@endpush
