@extends('layouts.app')
@section('title', 'Currency Monitor')
@section('breadcrumb', 'Currency Impact Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <!-- Currency Cards -->
    @foreach($currencyData as $c)
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card text-center p-3 currency-card h-100" style="cursor:pointer"
             data-currency="{{ $c['currency_code'] }}" data-rate="{{ $c['rate'] }}">
            <img src="{{ $c['flag_url'] }}" alt="{{ $c['code'] }}" style="height:22px;border-radius:2px;margin:0 auto 8px">
            <div class="small text-muted">{{ $c['currency_code'] }}</div>
            <div class="fw-bold">{{ number_format($c['rate'], $c['rate'] > 100 ? 0 : 4) }}</div>
            <div style="font-size:.65rem;color:#8b949e">1 USD</div>
            <div class="mt-1"><span class="badge bg-dark" style="font-size:.6rem">{{ $c['country'] }}</span></div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- Trend Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line me-2 text-success"></i>30-Day Exchange Rate Trend</span>
                <div class="d-flex gap-2 align-items-center">
                    <select id="currencySelector" class="form-select form-select-sm" style="width:140px">
                        @foreach($currencyData as $c)
                            <option value="{{ $c['currency_code'] }}" data-rate="{{ $c['rate'] }}">
                                {{ $c['currency_code'] }} ({{ $c['country'] }})
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary" id="loadChartBtn">Load</button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="currencyChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Risk Assessment -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-shield-alt me-2 text-warning"></i>Currency Risk Assessment</div>
            <div class="card-body" id="riskPanel">
                <div class="text-muted text-center py-4 small">
                    <i class="fas fa-mouse-pointer fa-2x mb-2 d-block text-secondary"></i>
                    Click a currency card to see risk assessment
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currencyChart = null;

function loadChart(currency) {
    fetch(`/currency/history?currency=${currency}`)
        .then(r => r.json())
        .then(data => {
            const labels = data.history.map(h => h.date);
            const values = data.history.map(h => h.rate);

            if (currencyChart) currencyChart.destroy();

            currencyChart = new Chart(document.getElementById('currencyChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: `USD → ${currency}`,
                        data: values,
                        borderColor: '#0d6efd',
                        backgroundColor: '#0d6efd15',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { labels: { color: '#8b949e' } } },
                    scales: {
                        x: { ticks: { color: '#8b949e', maxTicksLimit: 8 }, grid: { color: '#21262d' } },
                        y: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } }
                    }
                }
            });
        });
}

document.getElementById('loadChartBtn').addEventListener('click', function() {
    const sel = document.getElementById('currencySelector');
    loadChart(sel.value);
    showRisk(sel.value, parseFloat(sel.selectedOptions[0].dataset.rate));
});

document.querySelectorAll('.currency-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('.currency-card').forEach(c => c.style.borderColor = '');
        this.style.borderColor = '#0d6efd';
        this.style.border = '1px solid #0d6efd';

        const currency = this.dataset.currency;
        const rate = parseFloat(this.dataset.rate);
        document.getElementById('currencySelector').value = currency;
        loadChart(currency);
        showRisk(currency, rate);
    });
});

function showRisk(currency, rate) {
    const baselines = {
        IDR: 15000, CNY: 7.1, EUR: 0.92, JPY: 130,
        AUD: 1.52, INR: 82, BRL: 5.2, SGD: 1.35,
        KRW: 1300, MYR: 4.4, THB: 35, GBP: 0.79
    };
    const baseline = baselines[currency];
    if (!baseline) return;

    const deviation = Math.abs((rate - baseline) / baseline * 100);
    let riskLevel, color;
    if (deviation > 30)      { riskLevel = 'CRITICAL'; color = '#d2a8ff'; }
    else if (deviation > 20) { riskLevel = 'HIGH';     color = '#ff7b72'; }
    else if (deviation > 10) { riskLevel = 'MEDIUM';   color = '#e3b341'; }
    else if (deviation > 5)  { riskLevel = 'LOW';      color = '#58a6ff'; }
    else                     { riskLevel = 'STABLE';   color = '#3fb950'; }

    const changeDir = rate > baseline ? '▲ Weaker' : '▼ Stronger';
    document.getElementById('riskPanel').innerHTML = `
        <h6 class="mb-3">USD / ${currency}</h6>
        <div class="text-center mb-3">
            <div class="display-6 fw-bold" style="color:${color}">${riskLevel}</div>
            <div class="small text-muted mt-1">Currency Risk Level</div>
        </div>
        <table class="table table-sm mb-0">
            <tr><td class="text-muted">Current Rate</td><td class="fw-bold">${rate.toFixed(rate > 100 ? 0 : 4)}</td></tr>
            <tr><td class="text-muted">Baseline</td><td>${baseline.toFixed(baseline > 100 ? 0 : 4)}</td></tr>
            <tr><td class="text-muted">Deviation</td><td style="color:${color}">${deviation.toFixed(1)}%</td></tr>
            <tr><td class="text-muted">Trend</td><td>${changeDir} vs baseline</td></tr>
        </table>
        <div class="mt-3 p-2 rounded" style="background:#1c2128;font-size:.75rem;color:#8b949e">
            Higher deviation from baseline = higher supply chain cost risk
        </div>
    `;
}

// Load default on page load
const firstCard = document.querySelector('.currency-card');
if (firstCard) {
    loadChart(firstCard.dataset.currency);
    showRisk(firstCard.dataset.currency, parseFloat(firstCard.dataset.rate));
}
</script>
@endpush
