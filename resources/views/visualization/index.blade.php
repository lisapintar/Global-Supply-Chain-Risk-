@extends('layouts.app')
@section('title', 'Visualisasi Data')
@section('breadcrumb', 'Dasbor Visualisasi Data')

@section('content')

@if(empty($gdpTrend) && empty($riskTrend))
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>
    Data belum tersedia. Pergi ke <a href="{{ route('risk.index') }}" class="alert-link">Skor Risiko</a>
    dan klik <strong>"Hitung Semua Negara"</strong> terlebih dahulu.
</div>
@endif

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4" id="vizTabs">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#gdpTab">
            <i class="fas fa-chart-line me-1 text-success"></i>Tren PDB
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#inflationTab">
            <i class="fas fa-percent me-1 text-warning"></i>Tren Inflasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#currencyTab">
            <i class="fas fa-dollar-sign me-1 text-info"></i>Tren Mata Uang
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#riskTab">
            <i class="fas fa-shield-alt me-1 text-danger"></i>Tren Risiko
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#multiTab">
            <i class="fas fa-layer-group me-1"></i>Multi-Negara
        </a>
    </li>
</ul>

<div class="tab-content">

{{-- ===== GDP ===== --}}
<div class="tab-pane fade show active" id="gdpTab">
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-filter me-2"></i>Pilih Negara</div>
                <div class="card-body">
                    <select id="gdpCountrySelect" class="form-select mb-3">
                        @foreach($gdpTrend as $item)
                        <option value="{{ $loop->index }}">{{ $item['country'] }}</option>
                        @endforeach
                    </select>
                    <select id="gdpChartType" class="form-select mb-3">
                        <option value="line">Grafik Garis</option>
                        <option value="bar">Grafik Batang</option>
                    </select>
                    <div class="p-3 rounded" style="background:#1c2128">
                        <div class="small text-muted mb-1">PDB Terbaru</div>
                        <div class="fw-bold text-success" id="gdpLatestVal">—</div>
                        <div class="small text-muted mt-2 mb-1">Pertumbuhan 5 Tahun</div>
                        <div id="gdpGrowthVal">—</div>
                    </div>
                    <div class="mt-2 small text-muted">
                        <i class="fas fa-database me-1"></i>Sumber: World Bank API
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-line me-2 text-success"></i>Tren PDB (USD Miliar)</div>
                <div class="card-body">
                    @if(empty($gdpTrend))
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-database fa-2x mb-2"></i><br>
                            Belum ada data. Hitung risk score dulu.
                        </div>
                    @else
                        <canvas id="gdpChart" height="180"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if(!empty($gdpTrend))
    <div class="card">
        <div class="card-header"><i class="fas fa-chart-bar me-2 text-success"></i>Perbandingan PDB Semua Negara (Tahun Terbaru)</div>
        <div class="card-body"><canvas id="gdpAllChart" height="90"></canvas></div>
    </div>
    @endif
</div>

{{-- ===== INFLASI ===== --}}
<div class="tab-pane fade" id="inflationTab">
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-filter me-2"></i>Pilih Negara</div>
                <div class="card-body">
                    <select id="infCountrySelect" class="form-select mb-3">
                        @foreach($inflationTrend as $item)
                        <option value="{{ $loop->index }}">{{ $item['country'] }}</option>
                        @endforeach
                    </select>
                    <div class="p-3 rounded" style="background:#1c2128">
                        <div class="small text-muted mb-1">Inflasi Terbaru</div>
                        <div class="fw-bold fs-5" id="infLatestVal">—</div>
                        <div class="small text-muted mt-2 mb-1">Penilaian Risiko</div>
                        <div id="infRiskVal">—</div>
                    </div>
                    <div class="mt-3 p-2 rounded small" style="background:#1c2128;color:#8b949e">
                        <strong>Ambang Risiko:</strong><br>
                        &gt;10% = Risiko Tinggi (merah)<br>
                        5–10% = Risiko Sedang (kuning)<br>
                        &lt;5% = Risiko Rendah (hijau)
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-area me-2 text-warning"></i>Tren Inflasi (%)</div>
                <div class="card-body">
                    @if(empty($inflationTrend))
                        <div class="text-center text-muted py-5">Belum ada data.</div>
                    @else
                        <canvas id="infChart" height="180"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if(!empty($inflationTrend))
    <div class="card">
        <div class="card-header"><i class="fas fa-chart-bar me-2 text-warning"></i>Perbandingan Inflasi Semua Negara</div>
        <div class="card-body"><canvas id="infAllChart" height="90"></canvas></div>
    </div>
    @endif
</div>

{{-- ===== MATA UANG ===== --}}
<div class="tab-pane fade" id="currencyTab">
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-filter me-2"></i>Pilih Mata Uang</div>
                <div class="card-body">
                    <select id="currSelect" class="form-select mb-3">
                        @foreach($currencyTrend as $item)
                        <option value="{{ $loop->index }}">{{ $item['country'] }} ({{ $item['currency_code'] }})</option>
                        @endforeach
                    </select>
                    <div class="p-3 rounded" style="background:#1c2128">
                        <div class="small text-muted mb-1">Kurs Saat Ini (1 USD =)</div>
                        <div class="fw-bold text-info" id="currRateVal">—</div>
                        <div class="small text-muted mt-2 mb-1">Perubahan 30 Hari</div>
                        <div id="currChangeVal">—</div>
                        <div class="small text-muted mt-2 mb-1">Risiko Mata Uang</div>
                        <div id="currRiskVal">—</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-line me-2 text-info"></i>Tren Nilai Tukar 30 Hari (vs USD)</div>
                <div class="card-body">
                    @if(empty($currencyTrend))
                        <div class="text-center text-muted py-5">Belum ada data.</div>
                    @else
                        <canvas id="currChart" height="180"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if(!empty($currencyTrend))
    <div class="card">
        <div class="card-header"><i class="fas fa-chart-bar me-2 text-info"></i>Kurs Semua Mata Uang Saat Ini (vs USD)</div>
        <div class="card-body"><canvas id="currAllChart" height="90"></canvas></div>
    </div>
    @endif
</div>

{{-- ===== RISIKO ===== --}}
<div class="tab-pane fade" id="riskTab">
    @if(empty($riskTrend))
    <div class="alert alert-warning">
        Belum ada data risiko. Pergi ke <a href="{{ route('risk.index') }}">Skor Risiko</a> dan hitung semua negara.
    </div>
    @else
    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="fas fa-sort-amount-down me-2 text-danger"></i>Peringkat Skor Risiko Semua Negara</div>
                <div class="card-body"><canvas id="riskRankChart" height="80"></canvas></div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-bar me-2 text-warning"></i>Rincian Komponen Risiko (Ditumpuk)</div>
                <div class="card-body"><canvas id="riskStackChart" height="100"></canvas></div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Distribusi Tingkat Risiko</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="riskDistChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-table me-2"></i>Tabel Detail Skor Risiko</div>
                <div class="table-responsive" style="max-height:300px;overflow-y:auto">
                    <table class="table table-sm mb-0">
                        <thead><tr>
                            <th>Negara</th><th>Cuaca</th><th>Inflasi</th>
                            <th>Mata Uang</th><th>Berita</th><th>Total</th><th>Level</th>
                        </tr></thead>
                        <tbody>
                            @foreach($riskScores as $r)
                            <tr>
                                <td><a href="{{ route('countries.show', $r->country_code) }}" class="text-white text-decoration-none">{{ $r->country->name ?? $r->country_code }}</a></td>
                                <td>{{ round($r->weather_score) }}</td>
                                <td>{{ round($r->inflation_score) }}</td>
                                <td>{{ round($r->currency_score) }}</td>
                                <td>{{ round($r->news_score) }}</td>
                                <td class="fw-bold">{{ round($r->total_score,1) }}</td>
                                <td><span class="badge risk-{{ $r->risk_level }}">{{ strtoupper($r->risk_level) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- ===== MULTI NEGARA ===== --}}
<div class="tab-pane fade" id="multiTab">
    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-filter me-2"></i>Pilih Negara</div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                @foreach($countries as $c)
                <div class="form-check form-check-inline">
                    <input class="form-check-input country-check" type="checkbox"
                           id="chk{{ $c->code }}" value="{{ $c->code }}"
                           {{ $loop->index < 5 ? 'checked' : '' }}>
                    <label class="form-check-label small" for="chk{{ $c->code }}">{{ $c->name }}</label>
                </div>
                @endforeach
            </div>
            <button class="btn btn-primary btn-sm mt-3" id="updateMultiBtn">
                <i class="fas fa-sync me-1"></i>Perbarui Grafik
            </button>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-line me-2 text-success"></i>Tren PDB Multi-Negara</div>
                <div class="card-body"><canvas id="multiGdpChart" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-line me-2 text-warning"></i>Tren Inflasi Multi-Negara</div>
                <div class="card-body"><canvas id="multiInfChart" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-bar me-2 text-danger"></i>Perbandingan Skor Risiko</div>
                <div class="card-body"><canvas id="multiRiskChart" height="80"></canvas></div>
            </div>
        </div>
    </div>
</div>

</div>{{-- end tab-content --}}
@endsection

@push('scripts')
<script>
const gdpTrend       = @json($gdpTrend);
const inflationTrend = @json($inflationTrend);
const currencyTrend  = @json($currencyTrend);
const riskTrend      = @json($riskTrend);

const COLORS = ['#58a6ff','#3fb950','#e3b341','#ff7b72','#d2a8ff',
    '#79c0ff','#56d364','#f0883e','#ffa198','#a5d6ff','#7ee787','#ffa657'];
const riskColors = {low:'#58a6ff',medium:'#e3b341',high:'#ff7b72',critical:'#d2a8ff',unknown:'#666'};

const baseOpts = {
    responsive: true,
    plugins: { legend: { labels: { color:'#8b949e', font:{size:10} } } },
    scales: {
        x: { ticks:{color:'#8b949e',maxTicksLimit:8}, grid:{color:'#21262d'} },
        y: { ticks:{color:'#8b949e'}, grid:{color:'#21262d'} }
    }
};

// ===== GDP =====
let gdpChart = null;
function renderGdp(idx) {
    const d = gdpTrend[idx];
    if (!d || !d.data.length) return;
    const vals = d.data.map(x => x.value);
    const last = vals[vals.length-1];
    const growth = vals.length >= 2 ? (((last - vals[0]) / vals[0]) * 100).toFixed(1) : null;
    document.getElementById('gdpLatestVal').textContent = '$' + last + ' Miliar';
    if (growth) {
        const col = growth >= 0 ? '#3fb950' : '#ff7b72';
        document.getElementById('gdpGrowthVal').innerHTML =
            `<span style="color:${col}">${growth >= 0 ? '▲' : '▼'} ${Math.abs(growth)}%</span>`;
    }
    if (gdpChart) gdpChart.destroy();
    const type = document.getElementById('gdpChartType').value;
    gdpChart = new Chart(document.getElementById('gdpChart'), {
        type,
        data: {
            labels: d.data.map(x => x.year),
            datasets: [{ label: d.country + ' PDB (Miliar USD)', data: vals,
                borderColor:'#3fb950', backgroundColor:'#3fb95022',
                fill: type==='line', tension:0.4, borderRadius:6, pointRadius:4, pointBackgroundColor:'#3fb950' }]
        },
        options: baseOpts
    });
}
if (gdpTrend.length) {
    document.getElementById('gdpCountrySelect').addEventListener('change', function(){ renderGdp(this.value); });
    document.getElementById('gdpChartType').addEventListener('change', function(){
        renderGdp(document.getElementById('gdpCountrySelect').value);
    });
    renderGdp(0);

    // GDP all
    const gdpLatest = gdpTrend.map(c => ({
        label: c.country,
        value: c.data.length ? c.data[c.data.length-1].value : 0
    })).sort((a,b) => b.value - a.value);
    new Chart(document.getElementById('gdpAllChart'), {
        type:'bar',
        data: { labels: gdpLatest.map(c=>c.label),
            datasets:[{ label:'PDB (Miliar USD)', data: gdpLatest.map(c=>c.value),
                backgroundColor: COLORS, borderRadius:6 }] },
        options: { ...baseOpts, plugins:{legend:{display:false}} }
    });
}

// ===== INFLASI =====
let infChart = null;
function renderInf(idx) {
    const d = inflationTrend[idx];
    if (!d || !d.data.length) return;
    const vals = d.data.map(x => x.value);
    const last = vals[vals.length-1];
    document.getElementById('infLatestVal').textContent = last.toFixed(1) + '%';
    let riskText, riskColor;
    if (last > 10)     { riskText='RISIKO TINGGI';  riskColor='#ff7b72'; }
    else if (last > 5) { riskText='RISIKO SEDANG';  riskColor='#e3b341'; }
    else if (last > 0) { riskText='RISIKO RENDAH';  riskColor='#3fb950'; }
    else               { riskText='DEFLASI';        riskColor='#d2a8ff'; }
    document.getElementById('infRiskVal').innerHTML = `<span style="color:${riskColor}">${riskText}</span>`;
    if (infChart) infChart.destroy();
    infChart = new Chart(document.getElementById('infChart'), {
        type:'line',
        data: { labels: d.data.map(x=>x.year),
            datasets:[{ label: d.country+' Inflasi (%)', data:vals,
                borderColor:'#e3b341', backgroundColor:'#e3b34122',
                fill:true, tension:0.4, pointRadius:4, pointBackgroundColor:'#e3b341' }] },
        options: baseOpts
    });
}
if (inflationTrend.length) {
    document.getElementById('infCountrySelect').addEventListener('change', function(){ renderInf(this.value); });
    renderInf(0);
    const infLatest = inflationTrend.map(c => ({
        label: c.country,
        value: c.data.length ? c.data[c.data.length-1].value : 0
    })).sort((a,b) => b.value - a.value);
    new Chart(document.getElementById('infAllChart'), {
        type:'bar',
        data: { labels: infLatest.map(c=>c.label),
            datasets:[{ label:'Inflasi (%)', data: infLatest.map(c=>c.value),
                backgroundColor: infLatest.map(c => c.value>10?'#ff7b72':c.value>5?'#e3b341':'#3fb950'),
                borderRadius:6 }] },
        options: { ...baseOpts, plugins:{legend:{display:false}} }
    });
}

// ===== MATA UANG =====
let currChart = null;
function renderCurr(idx) {
    const d = currencyTrend[idx];
    if (!d) return;
    const rate = parseFloat(d.current_rate) || 0;
    const cur  = d.currency_code;
    document.getElementById('currRateVal').textContent =
        (rate > 100 ? Math.round(rate).toLocaleString() : rate.toFixed(4)) + ' ' + cur;
    const hist  = d.history;
    const first = parseFloat(hist[0].rate) || 0;
    const last  = parseFloat(hist[hist.length-1].rate) || 0;
    const chg   = first > 0 ? (((last-first)/first)*100).toFixed(2) : '0';
    const chgCol = parseFloat(chg) >= 0 ? '#ff7b72' : '#3fb950';
    document.getElementById('currChangeVal').innerHTML =
        `<span style="color:${chgCol}">${parseFloat(chg)>=0?'▲ Melemah':'▼ Menguat'} ${Math.abs(chg)}%</span>`;
    const baselines = {IDR:15000,CNY:7.1,EUR:0.92,JPY:130,AUD:1.52,
        INR:82,BRL:5.2,SGD:1.35,KRW:1300,MYR:4.4,THB:35,GBP:0.79};
    const bl = baselines[cur];
    if (bl) {
        const dev = (Math.abs((last-bl)/bl*100)).toFixed(1);
        const riskLbl = parseFloat(dev)>20?'TINGGI':parseFloat(dev)>10?'SEDANG':parseFloat(dev)>5?'RENDAH':'STABIL';
        const riskCol = parseFloat(dev)>20?'#ff7b72':parseFloat(dev)>10?'#e3b341':parseFloat(dev)>5?'#58a6ff':'#3fb950';
        document.getElementById('currRiskVal').innerHTML =
            `<span style="color:${riskCol}">${riskLbl} (${dev}% deviasi)</span>`;
    }
    if (currChart) currChart.destroy();
    currChart = new Chart(document.getElementById('currChart'), {
        type:'line',
        data: { labels: hist.map(h=>h.date),
            datasets:[{ label:'1 USD = '+cur,
                data: hist.map(h=>parseFloat(h.rate)||0),
                borderColor:'#58a6ff', backgroundColor:'#58a6ff15',
                fill:true, tension:0.4, pointRadius:1 }] },
        options: { ...baseOpts, plugins:{ legend:{ labels:{color:'#8b949e'} } } }
    });
}
if (currencyTrend.length) {
    document.getElementById('currSelect').addEventListener('change', function(){ renderCurr(parseInt(this.value)); });
    renderCurr(0);
    // currAllChart - gunakan scale biasa bukan logarithmic untuk hindari error
    new Chart(document.getElementById('currAllChart'), {
        type:'bar',
        data: { labels: currencyTrend.map(c=>c.currency_code+' ('+c.code+')'),
            datasets:[{ label:'Kurs vs USD',
                data: currencyTrend.map(c=>parseFloat(c.current_rate)||0),
                backgroundColor: COLORS, borderRadius:6 }] },
        options: { ...baseOpts,
            plugins:{legend:{display:false}},
            scales:{
                x:{ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                y:{ticks:{color:'#8b949e',callback: v => v > 1000 ? (v/1000)+'K' : v},grid:{color:'#21262d'}}
            }
        }
    });
}

// ===== RISIKO =====
let riskChartsRendered = false;
function renderRiskCharts() {
    if (riskChartsRendered || !riskTrend.length) return;
    riskChartsRendered = true;

    const sorted = [...riskTrend].sort((a,b)=>b.total_score-a.total_score);
    new Chart(document.getElementById('riskRankChart'), {
        type:'bar',
        data: { labels: sorted.map(r=>r.country),
            datasets:[{ label:'Skor Risiko', data: sorted.map(r=>r.total_score),
                backgroundColor: sorted.map(r=>riskColors[r.risk_level]||'#666'), borderRadius:6 }] },
        options:{ ...baseOpts, plugins:{legend:{display:false}},
            scales:{ x:{ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                     y:{max:100,ticks:{color:'#8b949e'},grid:{color:'#21262d'}} } }
    });
    new Chart(document.getElementById('riskStackChart'), {
        type:'bar',
        data: { labels: sorted.map(r=>r.country),
            datasets:[
                {label:'Cuaca ×25%',   data:sorted.map(r=>+(r.weather_score*0.25).toFixed(1)),   backgroundColor:'#58a6ff'},
                {label:'Inflasi ×30%', data:sorted.map(r=>+(r.inflation_score*0.30).toFixed(1)), backgroundColor:'#e3b341'},
                {label:'Mata Uang ×15%',data:sorted.map(r=>+(r.currency_score*0.15).toFixed(1)),backgroundColor:'#3fb950'},
                {label:'Berita ×30%',  data:sorted.map(r=>+(r.news_score*0.30).toFixed(1)),      backgroundColor:'#ff7b72'},
            ] },
        options:{ ...baseOpts,
            scales:{ x:{stacked:true,ticks:{color:'#8b949e'},grid:{color:'#21262d'}},
                     y:{stacked:true,max:100,ticks:{color:'#8b949e'},grid:{color:'#21262d'}} } }
    });
    const counts = {low:0,medium:0,high:0,critical:0};
    riskTrend.forEach(r=>{ if(counts[r.risk_level]!==undefined) counts[r.risk_level]++; });
    new Chart(document.getElementById('riskDistChart'), {
        type:'doughnut',
        data:{ labels:['Rendah','Sedang','Tinggi','Kritis'],
            datasets:[{ data:Object.values(counts),
                backgroundColor:['#58a6ff','#e3b341','#ff7b72','#d2a8ff'],
                borderWidth:2, borderColor:'#161b22' }] },
        options:{ responsive:true,
            plugins:{ legend:{ position:'bottom', labels:{ color:'#8b949e', font:{size:11} } } } }
    });
}

// ===== MULTI NEGARA =====
let mGdp=null, mInf=null, mRisk=null;
function updateMulti() {
    const sel = [...document.querySelectorAll('.country-check:checked')].map(el=>el.value);
    if (!sel.length) { alert('Pilih minimal 1 negara'); return; }

    const gdpSel  = gdpTrend.filter(c => sel.includes(c.code));
    const infSel  = inflationTrend.filter(c => sel.includes(c.code));
    const riskSel = riskTrend.filter(r => sel.includes(r.code));

    if (!gdpSel.length && !infSel.length) {
        alert('Tidak ada data ekonomi untuk negara yang dipilih. Hitung risk score dulu.');
        return;
    }

    const allGdpYears = [...new Set(gdpSel.flatMap(c => c.data.map(d => d.year)))].sort();
    const allInfYears = [...new Set(infSel.flatMap(c => c.data.map(d => d.year)))].sort();

    // GDP Multi Chart
    const gdpCanvas = document.getElementById('multiGdpChart');
    if (mGdp) { mGdp.destroy(); mGdp = null; }
    gdpCanvas.getContext('2d'); // reset
    mGdp = new Chart(gdpCanvas, {
        type: 'line',
        data: {
            labels: allGdpYears,
            datasets: gdpSel.map((c, i) => ({
                label: c.country,
                tension: 0.4,
                pointRadius: 3,
                borderColor: COLORS[i % COLORS.length],
                backgroundColor: 'transparent',
                data: allGdpYears.map(y => {
                    const p = c.data.find(d => d.year === y);
                    return p ? p.value : null;
                })
            }))
        },
        options: baseOpts
    });

    // Inflation Multi Chart
    const infCanvas = document.getElementById('multiInfChart');
    if (mInf) { mInf.destroy(); mInf = null; }
    mInf = new Chart(infCanvas, {
        type: 'line',
        data: {
            labels: allInfYears,
            datasets: infSel.map((c, i) => ({
                label: c.country,
                tension: 0.4,
                pointRadius: 3,
                borderColor: COLORS[i % COLORS.length],
                backgroundColor: 'transparent',
                data: allInfYears.map(y => {
                    const p = c.data.find(d => d.year === y);
                    return p ? p.value : null;
                })
            }))
        },
        options: baseOpts
    });

    // Risk Multi Chart
    const riskCanvas = document.getElementById('multiRiskChart');
    if (mRisk) { mRisk.destroy(); mRisk = null; }
    if (riskSel.length > 0) {
        mRisk = new Chart(riskCanvas, {
            type: 'bar',
            data: {
                labels: riskSel.map(r => r.country),
                datasets: [{
                    label: 'Skor Risiko',
                    data: riskSel.map(r => r.total_score),
                    backgroundColor: riskSel.map(r => riskColors[r.risk_level] || '#666'),
                    borderRadius: 6
                }]
            },
            options: {
                ...baseOpts,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } },
                    y: { max: 100, ticks: { color: '#8b949e' }, grid: { color: '#21262d' } }
                }
            }
        });
    }
}
document.getElementById('updateMultiBtn').addEventListener('click', function() {
    setTimeout(updateMulti, 50);
});

// Render chart saat tab diklik
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(tab) {
    tab.addEventListener('shown.bs.tab', function(e) {
        const target = e.target.getAttribute('href');
        if (target === '#riskTab')  { setTimeout(renderRiskCharts, 100); }
        if (target === '#multiTab') { setTimeout(updateMulti, 100); }
    });
});
</script>
@endpush
