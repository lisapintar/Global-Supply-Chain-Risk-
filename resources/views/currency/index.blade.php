@extends('layouts.app')
@section('title', 'Monitor Mata Uang')
@section('breadcrumb', 'Dasbor Dampak Mata Uang')

@section('content')
<!-- Currency Cards -->
<div class="row g-2 mb-4">
    @foreach($currencyData as $c)
    <div class="col-4 col-md-3 col-lg-2">
        <div class="card text-center p-2 currency-card h-100"
             style="cursor:pointer;transition:border .2s"
             data-currency="{{ $c['currency_code'] }}"
             data-rate="{{ $c['rate'] }}"
             data-country="{{ $c['country'] }}">
            <img src="{{ $c['flag_url'] }}" alt="{{ $c['code'] }}"
                 style="height:20px;border-radius:2px;margin:0 auto 6px">
            <div class="small text-muted" style="font-size:.7rem">{{ $c['currency_code'] }}</div>
            <div class="fw-bold" style="font-size:.95rem">
                {{ number_format($c['rate'], $c['rate'] > 100 ? 0 : 4) }}
            </div>
            <div style="font-size:.62rem;color:#8b949e">1 USD</div>
            <div class="mt-1">
                <span class="badge bg-dark" style="font-size:.58rem">{{ $c['country'] }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- Tren Chart -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line me-2 text-success"></i>Tren Nilai Tukar 30 Hari</span>
                <div class="d-flex gap-2 align-items-center">
                    <select id="currencySelector" class="form-select form-select-sm" style="width:160px">
                        @foreach($currencyData as $c)
                            <option value="{{ $c['currency_code'] }}"
                                    data-rate="{{ $c['rate'] }}"
                                    data-country="{{ $c['country'] }}">
                                {{ $c['currency_code'] }} ({{ $c['country'] }})
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary" id="loadChartBtn">
                        <i class="fas fa-sync me-1"></i>Tampilkan
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="chartLoading" class="text-center py-4 text-muted" style="display:none">
                    <div class="spinner-border spinner-border-sm me-2"></div>Memuat grafik...
                </div>
                <canvas id="currencyChart" height="140"></canvas>
            </div>
        </div>
    </div>

    <!-- Penilaian Risiko -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-shield-alt me-2 text-warning"></i>Penilaian Risiko Mata Uang
            </div>
            <div class="card-body" id="riskPanel">
                <div class="text-muted text-center py-3 small">
                    <i class="fas fa-mouse-pointer fa-2x mb-2 d-block text-secondary"></i>
                    Klik kartu mata uang atau pilih dari dropdown
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currencyChart = null;

const baselines = {
    IDR:15000, CNY:7.1, EUR:0.92, JPY:130,
    AUD:1.52, INR:82, BRL:5.2, SGD:1.35,
    KRW:1300, MYR:4.4, THB:35, GBP:0.79, USD:1
};

function loadChart(currency, rate, country) {
    document.getElementById('chartLoading').style.display = 'block';

    fetch('/currency/history?currency=' + currency)
        .then(r => r.json())
        .then(data => {
            document.getElementById('chartLoading').style.display = 'none';
            const labels = data.history.map(h => h.date);
            const values = data.history.map(h => parseFloat(h.rate));

            if (currencyChart) { currencyChart.destroy(); currencyChart = null; }

            currencyChart = new Chart(document.getElementById('currencyChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: '1 USD = ' + currency,
                        data: values,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.08)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { labels: { color: '#8b949e' } },
                        tooltip: {
                            callbacks: {
                                label: ctx => '1 USD = ' + ctx.parsed.y.toFixed(rate > 100 ? 0 : 4) + ' ' + currency
                            }
                        }
                    },
                    scales: {
                        x: { ticks: { color: '#8b949e', maxTicksLimit: 8 }, grid: { color: '#21262d' } },
                        y: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } }
                    }
                }
            });

            // Hitung perubahan 30 hari
            const first = values[0];
            const last  = values[values.length - 1];
            const change = (((last - first) / first) * 100).toFixed(2);
            const changeDir = parseFloat(change) >= 0 ? '▲ Melemah' : '▼ Menguat';
            const changeColor = parseFloat(change) >= 0 ? '#ff7b72' : '#3fb950';

            showRisk(currency, last, country, change, changeDir, changeColor);
        })
        .catch(err => {
            document.getElementById('chartLoading').style.display = 'none';
            console.error(err);
        });
}

function showRisk(currency, rate, country, change, changeDir, changeColor) {
    const baseline = baselines[currency];
    if (!baseline) {
        document.getElementById('riskPanel').innerHTML =
            '<div class="text-muted text-center small py-3">Data baseline tidak tersedia</div>';
        return;
    }

    const deviation = Math.abs((rate - baseline) / baseline * 100);
    let riskLevel, riskColor;
    if (deviation > 30)      { riskLevel = 'KRITIS';  riskColor = '#d2a8ff'; }
    else if (deviation > 20) { riskLevel = 'TINGGI';  riskColor = '#ff7b72'; }
    else if (deviation > 10) { riskLevel = 'SEDANG';  riskColor = '#e3b341'; }
    else if (deviation > 5)  { riskLevel = 'RENDAH';  riskColor = '#58a6ff'; }
    else                     { riskLevel = 'STABIL';  riskColor = '#3fb950'; }

    const riskScore = deviation > 30 ? 90 : deviation > 20 ? 70 : deviation > 10 ? 50 : deviation > 5 ? 30 : 15;

    document.getElementById('riskPanel').innerHTML = `
        <div class="text-center mb-3">
            <div class="display-6 fw-bold" style="color:${riskColor}">${riskLevel}</div>
            <div class="small text-muted">Tingkat Risiko Mata Uang</div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1">
                <span>Skor Risiko</span>
                <span class="fw-bold">${riskScore}/100</span>
            </div>
            <div class="progress" style="height:8px">
                <div class="progress-bar" style="width:${riskScore}%;background:${riskColor}"></div>
            </div>
        </div>
        <table class="table table-sm mb-0" style="font-size:.82rem">
            <tr>
                <td class="text-muted">Negara</td>
                <td class="fw-bold">${country}</td>
            </tr>
            <tr>
                <td class="text-muted">Mata Uang</td>
                <td class="fw-bold">${currency}</td>
            </tr>
            <tr>
                <td class="text-muted">Kurs Saat Ini</td>
                <td class="fw-bold">${rate > 100 ? Math.round(rate).toLocaleString() : rate.toFixed(4)}</td>
            </tr>
            <tr>
                <td class="text-muted">Kurs Dasar</td>
                <td>${baseline > 100 ? baseline.toLocaleString() : baseline}</td>
            </tr>
            <tr>
                <td class="text-muted">Deviasi</td>
                <td style="color:${riskColor}">${deviation.toFixed(1)}%</td>
            </tr>
            <tr>
                <td class="text-muted">Tren 30 Hari</td>
                <td style="color:${changeColor || '#8b949e'}">${changeDir || '—'} ${change ? Math.abs(change)+'%' : ''}</td>
            </tr>
        </table>
        <div class="mt-3 p-2 rounded small" style="background:#1c2128;color:#8b949e">
            <i class="fas fa-info-circle me-1"></i>
            Deviasi lebih tinggi dari kurs dasar = risiko biaya rantai pasok lebih tinggi
        </div>
    `;
}

// Tombol Load Chart
document.getElementById('loadChartBtn').addEventListener('click', function() {
    const sel = document.getElementById('currencySelector');
    const opt = sel.selectedOptions[0];
    loadChart(sel.value, parseFloat(opt.dataset.rate), opt.dataset.country);

    // Highlight kartu yang sesuai
    document.querySelectorAll('.currency-card').forEach(c => c.style.border = '');
    document.querySelectorAll('.currency-card').forEach(c => {
        if (c.dataset.currency === sel.value) c.style.border = '1px solid #0d6efd';
    });
});

// Klik kartu mata uang
document.querySelectorAll('.currency-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('.currency-card').forEach(c => c.style.border = '');
        this.style.border = '1px solid #0d6efd';

        const currency = this.dataset.currency;
        const rate     = parseFloat(this.dataset.rate);
        const country  = this.dataset.country;

        document.getElementById('currencySelector').value = currency;
        loadChart(currency, rate, country);
    });
});

// Auto load IDR saat halaman dibuka
window.addEventListener('load', function() {
    const firstCard = document.querySelector('.currency-card');
    if (firstCard) {
        firstCard.style.border = '1px solid #0d6efd';
        loadChart(firstCard.dataset.currency, parseFloat(firstCard.dataset.rate), firstCard.dataset.country);
    }
});
</script>
@endpush
