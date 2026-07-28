@extends('layouts.app')
@section('title', 'Intelijen Berita')
@section('breadcrumb', 'Intelijen Berita')

@section('content')

@php
    $gnewsKey = config('services.gnews.key');
    $hasApiKey = !empty($gnewsKey) && $gnewsKey !== 'your_gnews_api_key_here';
@endphp

@if(!$hasApiKey)
<div class="alert alert-warning alert-dismissible fade show mb-3">
    <i class="fas fa-key me-2"></i>
    <strong>GNews API Key belum dikonfigurasi.</strong>
    Berita yang ditampilkan adalah data demo. Untuk berita real-time dunia,
    daftar gratis di <a href="https://gnews.io" target="_blank" class="alert-link">gnews.io</a>
    lalu isi <code>GNEWS_API_KEY</code> di file <code>.env</code>.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-3 mb-4">
    <!-- Analisis Sentimen -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-brain me-2" style="color:#d2a8ff"></i>Analisis Sentimen
            </div>
            <div class="card-body">
                <canvas id="sentimentChart" height="200"></canvas>
                <div class="mt-3 row g-2 text-center">
                    <div class="col-4">
                        <div class="fw-bold text-success fs-5">{{ $summary['positive'] }}</div>
                        <div class="small text-muted">Positif</div>
                        <div class="small text-success">{{ $summary['positive_percent'] }}%</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-secondary fs-5">{{ $summary['neutral'] }}</div>
                        <div class="small text-muted">Netral</div>
                        <div class="small text-secondary">{{ $summary['neutral_percent'] }}%</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-danger fs-5">{{ $summary['negative'] }}</div>
                        <div class="small text-muted">Negatif</div>
                        <div class="small text-danger">{{ $summary['negative_percent'] }}%</div>
                    </div>
                </div>
                <hr style="border-color:#21262d">
                <div class="p-2 rounded small" style="background:#1c2128;color:#8b949e">
                    <i class="fas fa-info-circle me-1"></i>
                    Analisis berbasis leksikon menggunakan
                    <strong class="text-success">{{ \App\Models\PositiveWord::count() }}</strong> kata positif +
                    <strong class="text-danger">{{ \App\Models\NegativeWord::count() }}</strong> kata negatif
                </div>
            </div>
        </div>
    </div>

    <!-- Umpan Berita -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="me-1 fw-bold">
                        <i class="fas fa-newspaper me-2 text-info"></i>Umpan Berita
                    </span>
                    @foreach($topics as $topic)
                    <button class="btn btn-sm {{ $loop->first ? 'btn-primary' : 'btn-outline-secondary' }} topic-btn"
                            data-topic="{{ $topic }}">
                        {{ ucfirst($topic) }}
                    </button>
                    @endforeach
                    <span class="ms-auto spinner-border spinner-border-sm text-primary"
                          id="newsSpinner" style="display:none"></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="newsList" style="max-height:500px;overflow-y:auto">
                    @forelse($news as $item)
                    <div class="p-3 border-bottom" style="border-color:#21262d!important">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            @php $sent = $item['sentiment'] ?? 'neutral'; @endphp
                            <span class="badge {{ $sent === 'positive' ? 'bg-success' : ($sent === 'negative' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $sent === 'positive' ? 'Positif' : ($sent === 'negative' ? 'Negatif' : 'Netral') }}
                            </span>
                            <span class="text-muted" style="font-size:.7rem">
                                {{ isset($item['published_at']) ? \Carbon\Carbon::parse($item['published_at'])->diffForHumans() : '' }}
                            </span>
                        </div>
                        <div class="fw-bold mb-1" style="font-size:.9rem">
                            @if(!empty($item['url']) && $item['url'] !== '#')
                                <a href="{{ $item['url'] }}" target="_blank"
                                   class="text-white text-decoration-none">
                                    {{ $item['title'] }}
                                    <i class="fas fa-external-link-alt ms-1" style="font-size:.65rem;opacity:.5"></i>
                                </a>
                            @else
                                {{ $item['title'] }}
                            @endif
                        </div>
                        <p class="text-muted mb-2 small">{{ Str::limit($item['description'] ?? '', 130) }}</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge bg-dark" style="font-size:.65rem">
                                <i class="fas fa-rss me-1"></i>{{ $item['source'] ?? 'Demo' }}
                            </span>
                            <span class="badge bg-dark" style="font-size:.65rem">
                                <span class="text-success">+{{ $item['positive_score'] ?? 0 }}</span>
                                /
                                <span class="text-danger">-{{ $item['negative_score'] ?? 0 }}</span>
                            </span>
                            @if(($item['source'] ?? '') === 'Demo Data')
                                <span class="badge" style="background:#1c2128;color:#8b949e;font-size:.6rem">Demo</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-newspaper fa-2x mb-2"></i><br>
                        Tidak ada berita tersedia.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const summary = @json($summary);

// Pie Chart Sentimen
new Chart(document.getElementById('sentimentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Positif', 'Netral', 'Negatif'],
        datasets: [{
            data: [
                summary.positive  || 0,
                summary.neutral   || 0,
                summary.negative  || 0
            ],
            backgroundColor: ['#3fb950', '#8b949e', '#ff7b72'],
            borderWidth: 3,
            borderColor: '#161b22',
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#8b949e', font: { size: 11 }, padding: 12 }
            },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' berita (' +
                        (ctx.label === 'Positif' ? summary.positive_percent :
                         ctx.label === 'Negatif' ? summary.negative_percent :
                         summary.neutral_percent) + '%)'
                }
            }
        }
    }
});

// Filter topik
let sentimentChart2 = null;

document.querySelectorAll('.topic-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.topic-btn').forEach(b => {
            b.classList.replace('btn-primary', 'btn-outline-secondary');
        });
        this.classList.replace('btn-outline-secondary', 'btn-primary');
        document.getElementById('newsSpinner').style.display = 'inline-block';

        fetch('/news/fetch?topic=' + encodeURIComponent(this.dataset.topic))
            .then(r => r.json())
            .then(data => {
                renderNews(data.news);
                updateSentimentChart(data.summary);
                document.getElementById('newsSpinner').style.display = 'none';
            })
            .catch(() => {
                document.getElementById('newsSpinner').style.display = 'none';
            });
    });
});

function updateSentimentChart(s) {
    if (!s) return;
    // Update angka
    document.querySelectorAll('.text-success.fs-5')[0] && (document.querySelectorAll('.text-success.fs-5')[0].textContent = s.positive || 0);
}

function renderNews(items) {
    const list = document.getElementById('newsList');
    if (!items || items.length === 0) {
        list.innerHTML = '<div class="p-4 text-center text-muted">Tidak ada berita ditemukan.</div>';
        return;
    }
    list.innerHTML = items.map(item => {
        const sent  = item.sentiment || 'neutral';
        const badge = sent === 'positive' ? 'bg-success' : sent === 'negative' ? 'bg-danger' : 'bg-secondary';
        const label = sent === 'positive' ? 'Positif' : sent === 'negative' ? 'Negatif' : 'Netral';
        const isDemo = (item.source === 'Demo Data') ? '<span class="badge" style="background:#1c2128;color:#8b949e;font-size:.6rem">Demo</span>' : '';
        const linkTitle = (item.url && item.url !== '#')
            ? `<a href="${item.url}" target="_blank" class="text-white text-decoration-none">${item.title} <i class="fas fa-external-link-alt" style="font-size:.6rem;opacity:.5"></i></a>`
            : item.title;
        return `
        <div class="p-3 border-bottom" style="border-color:#21262d!important">
            <div class="d-flex justify-content-between mb-1">
                <span class="badge ${badge}">${label}</span>
                <span class="text-muted" style="font-size:.7rem">${item.source || ''}</span>
            </div>
            <div class="fw-bold mb-1" style="font-size:.9rem">${linkTitle}</div>
            <p class="text-muted mb-2 small">${(item.description||'').substring(0,130)}</p>
            <div class="d-flex gap-2">
                <span class="badge bg-dark" style="font-size:.65rem">
                    <span class="text-success">+${item.positive_score||0}</span> /
                    <span class="text-danger">-${item.negative_score||0}</span>
                </span>
                ${isDemo}
            </div>
        </div>`;
    }).join('');
}
</script>
@endpush
