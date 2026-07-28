@extends('layouts.app')
@section('title', 'Analisis Sentimen')
@section('breadcrumb', 'Analisis Sentimen Berita')

@section('content')

<!-- BARIS 1: Statistik + Demo Input -->
<div class="row g-3 mb-4">

    <!-- Statistik Keseluruhan -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2 text-info"></i>Hasil Sentimen Berita
            </div>
            <div class="card-body text-center">
                <canvas id="sentimentChart" height="180"></canvas>
                <div class="row g-2 mt-3">
                    <div class="col-4">
                        <div class="p-2 rounded" style="background:#3fb95022;border:1px solid #3fb95044">
                            <div class="fw-bold text-success fs-5">{{ $positivePercent }}%</div>
                            <div class="small text-muted">Positif</div>
                            <div class="small text-success">{{ $totalPositive }} berita</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded" style="background:#8b949e22;border:1px solid #8b949e44">
                            <div class="fw-bold text-secondary fs-5">{{ $neutralPercent }}%</div>
                            <div class="small text-muted">Netral</div>
                            <div class="small text-secondary">{{ $totalNeutral }} berita</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded" style="background:#ff7b7222;border:1px solid #ff7b7244">
                            <div class="fw-bold text-danger fs-5">{{ $negativePercent }}%</div>
                            <div class="small text-muted">Negatif</div>
                            <div class="small text-danger">{{ $totalNegative }} berita</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    Total <strong>{{ $totalNews }}</strong> berita dianalisis
                </div>
            </div>
        </div>
    </div>

    <!-- Demo Analisis -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-flask me-2 text-primary"></i>
                Coba Analisis Teks Sendiri
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Masukkan teks berita bahasa Inggris, sistem akan menganalisis apakah sentimen teks tersebut
                    <span class="text-success">Positif</span>,
                    <span class="text-secondary">Netral</span>, atau
                    <span class="text-danger">Negatif</span>.
                </p>

                <textarea id="inputText" class="form-control mb-3" rows="3"
                    placeholder="Contoh: Inflation increases while exports decrease due to war and crisis..."></textarea>

                <div class="d-flex gap-2 mb-4">
                    <button class="btn btn-primary" id="analyzeBtn">
                        <i class="fas fa-search me-1"></i>Analisis
                    </button>
                    <button class="btn btn-outline-secondary" id="exampleBtn">
                        <i class="fas fa-lightbulb me-1"></i>Pakai Contoh
                    </button>
                    <button class="btn btn-outline-secondary" id="clearBtn">
                        <i class="fas fa-times me-1"></i>Bersihkan
                    </button>
                </div>

                <!-- Hasil -->
                <div id="resultBox" style="display:none">
                    <div class="row g-3">
                        <!-- Hasil Sentimen -->
                        <div class="col-md-4">
                            <div id="sentimentResultBox" class="p-4 rounded text-center h-100 d-flex flex-column align-items-center justify-content-center" style="background:#1c2128;border:2px solid #21262d">
                                <div class="fs-2 mb-2" id="sentimentEmoji">—</div>
                                <div class="fw-bold fs-5" id="sentimentLabel">—</div>
                                <div class="small text-muted mt-1" id="sentimentScore">—</div>
                            </div>
                        </div>
                        <!-- Kata yang Ditemukan -->
                        <div class="col-md-8">
                            <div class="mb-2">
                                <div class="small text-muted mb-1">
                                    <i class="fas fa-tag me-1"></i>Kata dianalisis (
                                    <span class="text-success">hijau=positif</span> /
                                    <span class="text-danger">merah=negatif</span> /
                                    abu=netral):
                                </div>
                                <div id="tokenDisplay" class="p-2 rounded d-flex flex-wrap gap-1"
                                     style="background:#0f1117;min-height:44px;border:1px solid #21262d"></div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="small text-success mb-1"><i class="fas fa-plus-circle me-1"></i>Kata Positif Cocok:</div>
                                    <div id="posMatch" class="p-2 rounded d-flex flex-wrap gap-1"
                                         style="background:#3fb95011;border:1px solid #3fb95033;min-height:32px"></div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-danger mb-1"><i class="fas fa-minus-circle me-1"></i>Kata Negatif Cocok:</div>
                                    <div id="negMatch" class="p-2 rounded d-flex flex-wrap gap-1"
                                         style="background:#ff7b7211;border:1px solid #ff7b7233;min-height:32px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BARIS 2: Kamus Kata -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book me-2 text-warning"></i>Kamus Kata (Dictionary)</span>
        <span class="text-muted small">
            <span class="text-success fw-bold">{{ $positiveWords->count() }}</span> kata positif +
            <span class="text-danger fw-bold">{{ $negativeWords->count() }}</span> kata negatif
        </span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="small text-success fw-bold mb-2">
                    <i class="fas fa-smile me-1"></i>Kata Positif
                </div>
                <div class="p-2 rounded" style="background:#0f1117;max-height:100px;overflow-y:auto;border:1px solid #21262d">
                    @foreach($positiveWords as $w)
                    <span class="badge me-1 mb-1"
                          style="background:#3fb95022;color:#3fb950;border:1px solid #3fb95055;font-size:.72rem">
                        {{ $w->word }}
                    </span>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6">
                <div class="small text-danger fw-bold mb-2">
                    <i class="fas fa-frown me-1"></i>Kata Negatif
                </div>
                <div class="p-2 rounded" style="background:#0f1117;max-height:100px;overflow-y:auto;border:1px solid #21262d">
                    @foreach($negativeWords as $w)
                    <span class="badge me-1 mb-1"
                          style="background:#ff7b7222;color:#ff7b72;border:1px solid #ff7b7255;font-size:.72rem">
                        {{ $w->word }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BARIS 3: Tabel Berita -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-newspaper me-2 text-info"></i>Hasil Analisis Berita Terbaru
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Judul Berita</th>
                    <th class="text-center">Skor +</th>
                    <th class="text-center">Skor -</th>
                    <th class="text-center">Sentimen</th>
                    <th>Sumber</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentNews as $news)
                <tr>
                    <td style="max-width:400px">
                        <span class="small">{{ Str::limit($news->title, 90) }}</span>
                    </td>
                    <td class="text-center text-success fw-bold">+{{ $news->positive_score }}</td>
                    <td class="text-center text-danger fw-bold">-{{ $news->negative_score }}</td>
                    <td class="text-center">
                        <span class="badge {{ $news->sentiment === 'positive' ? 'bg-success' : ($news->sentiment === 'negative' ? 'bg-danger' : 'bg-secondary') }}">
                            {{ $news->sentiment === 'positive' ? 'Positif' : ($news->sentiment === 'negative' ? 'Negatif' : 'Netral') }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $news->source }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        Belum ada berita. <a href="{{ route('news.index') }}">Buka halaman Berita</a> untuk memuat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Pie chart
new Chart(document.getElementById('sentimentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Positif', 'Netral', 'Negatif'],
        datasets: [{
            data: [{{ $positivePercent }}, {{ $neutralPercent }}, {{ $negativePercent }}],
            backgroundColor: ['#3fb950', '#8b949e', '#ff7b72'],
            borderWidth: 3, borderColor: '#161b22', hoverOffset: 4
        }]
    },
    options: {
        responsive: true, cutout: '70%',
        plugins: { legend: { display: false } }
    }
});

// Contoh dari dosen
document.getElementById('exampleBtn').addEventListener('click', () => {
    document.getElementById('inputText').value =
        'Inflation increases while exports decrease due to war.';
    document.getElementById('analyzeBtn').click();
});

document.getElementById('clearBtn').addEventListener('click', () => {
    document.getElementById('inputText').value = '';
    document.getElementById('resultBox').style.display = 'none';
});

// Analisis
document.getElementById('analyzeBtn').addEventListener('click', function() {
    const text = document.getElementById('inputText').value.trim();
    if (!text) { alert('Masukkan teks terlebih dahulu.'); return; }

    this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menganalisis...';
    this.disabled = true;

    fetch('/sentiment/analyze', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ text })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('resultBox').style.display = 'block';

        // Token warna
        document.getElementById('tokenDisplay').innerHTML = data.tokens.map(t => {
            const s = t.type === 'positive'
                ? 'background:#3fb95033;color:#3fb950;border:1px solid #3fb950'
                : t.type === 'negative'
                ? 'background:#ff7b7233;color:#ff7b72;border:1px solid #ff7b72'
                : 'background:#21262d;color:#8b949e;border:1px solid #30363d';
            return `<span class="badge" style="${s};font-size:.78rem;padding:3px 8px">${t.word}</span>`;
        }).join('');

        // Matches
        document.getElementById('posMatch').innerHTML = data.positive_matches.length
            ? data.positive_matches.map(w =>
                `<span class="badge" style="background:#3fb95033;color:#3fb950;border:1px solid #3fb950">${w}</span>`
              ).join('')
            : '<span class="text-muted small">—</span>';

        document.getElementById('negMatch').innerHTML = data.negative_matches.length
            ? data.negative_matches.map(w =>
                `<span class="badge" style="background:#ff7b7233;color:#ff7b72;border:1px solid #ff7b72">${w}</span>`
              ).join('')
            : '<span class="text-muted small">—</span>';

        // Hasil sentimen
        const box   = document.getElementById('sentimentResultBox');
        const emoji = document.getElementById('sentimentEmoji');
        const lbl   = document.getElementById('sentimentLabel');
        const score = document.getElementById('sentimentScore');

        if (data.sentiment === 'positive') {
            emoji.textContent = '😊';
            lbl.textContent   = 'POSITIF';
            lbl.style.color   = '#3fb950';
            score.textContent = `+${data.positive_score} positif vs -${data.negative_score} negatif`;
            box.style.borderColor = '#3fb950';
            box.style.background  = '#3fb95015';
        } else if (data.sentiment === 'negative') {
            emoji.textContent = '😟';
            lbl.textContent   = 'NEGATIF';
            lbl.style.color   = '#ff7b72';
            score.textContent = `-${data.negative_score} negatif vs +${data.positive_score} positif`;
            box.style.borderColor = '#ff7b72';
            box.style.background  = '#ff7b7215';
        } else {
            emoji.textContent = '😐';
            lbl.textContent   = 'NETRAL';
            lbl.style.color   = '#8b949e';
            score.textContent = `Skor sama: +${data.positive_score} = -${data.negative_score}`;
            box.style.borderColor = '#444';
            box.style.background  = '#1c2128';
        }

        this.innerHTML = '<i class="fas fa-search me-1"></i>Analisis';
        this.disabled  = false;
    })
    .catch(() => {
        this.innerHTML = '<i class="fas fa-search me-1"></i>Analisis';
        this.disabled  = false;
    });
});
</script>
@endpush
