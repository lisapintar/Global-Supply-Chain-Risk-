@extends('layouts.app')
@section('title', 'News Intelligence')
@section('breadcrumb', 'News Intelligence')

@section('content')
<div class="row g-3 mb-4">
    <!-- Sentiment Summary -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-brain me-2 text-purple"></i>Sentiment Analysis</div>
            <div class="card-body">
                <canvas id="sentimentChart" height="200"></canvas>
                <div class="mt-3 row g-2 text-center">
                    <div class="col-4">
                        <div class="fw-bold text-success">{{ $summary['positive'] }}</div>
                        <div class="small text-muted">Positive</div>
                        <div class="small text-success">{{ $summary['positive_percent'] }}%</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-secondary">{{ $summary['neutral'] }}</div>
                        <div class="small text-muted">Neutral</div>
                        <div class="small text-secondary">{{ $summary['neutral_percent'] }}%</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-danger">{{ $summary['negative'] }}</div>
                        <div class="small text-muted">Negative</div>
                        <div class="small text-danger">{{ $summary['negative_percent'] }}%</div>
                    </div>
                </div>
                <div class="mt-3 p-2 rounded small" style="background:#1c2128;color:#8b949e">
                    <i class="fas fa-info-circle me-1"></i>
                    Lexicon-based sentiment using {{ \App\Models\PositiveWord::count() }} positive +
                    {{ \App\Models\NegativeWord::count() }} negative keywords
                </div>
            </div>
        </div>
    </div>

    <!-- Topic Filter + News List -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="me-1"><i class="fas fa-newspaper me-2 text-info"></i>News Feed</span>
                    @foreach($topics as $topic)
                    <button class="btn btn-sm {{ $loop->first ? 'btn-primary' : 'btn-outline-secondary' }} topic-btn"
                            data-topic="{{ $topic }}">{{ ucfirst($topic) }}</button>
                    @endforeach
                    <span class="ms-auto spinner-border spinner-border-sm text-primary" id="newsSpinner" style="display:none"></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="newsList" style="max-height:480px;overflow-y:auto">
                    @foreach($news as $item)
                    <div class="p-3 border-bottom news-item" style="border-color:#21262d!important">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="badge
                                @if(($item['sentiment'] ?? '') === 'positive') bg-success
                                @elseif(($item['sentiment'] ?? '') === 'negative') bg-danger
                                @else bg-secondary @endif">
                                {{ ucfirst($item['sentiment'] ?? 'neutral') }}
                            </span>
                            <span class="text-muted" style="font-size:.7rem">
                                {{ isset($item['published_at']) ? \Carbon\Carbon::parse($item['published_at'])->diffForHumans() : '' }}
                            </span>
                        </div>
                        <div class="fw-bold mb-1" style="font-size:.9rem">
                            @if(!empty($item['url']) && $item['url'] !== '#')
                                <a href="{{ $item['url'] }}" target="_blank" class="text-white text-decoration-none">
                                    {{ $item['title'] }}
                                </a>
                            @else
                                {{ $item['title'] }}
                            @endif
                        </div>
                        <p class="text-muted mb-0 small">{{ Str::limit($item['description'] ?? '', 120) }}</p>
                        <div class="mt-1 d-flex gap-2">
                            <span class="badge bg-dark" style="font-size:.65rem">{{ $item['source'] ?? 'Unknown' }}</span>
                            <span class="badge bg-dark" style="font-size:.65rem">
                                +{{ $item['positive_score'] ?? 0 }} / -{{ $item['negative_score'] ?? 0 }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Sentiment Pie Chart
const summary = @json($summary);
new Chart(document.getElementById('sentimentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Positive', 'Neutral', 'Negative'],
        datasets: [{
            data: [summary.positive, summary.neutral, summary.negative],
            backgroundColor: ['#3fb950', '#8b949e', '#ff7b72'],
            borderWidth: 2,
            borderColor: '#161b22'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { color: '#8b949e', font: { size: 11 } } }
        },
        cutout: '65%'
    }
});

// Topic filter
document.querySelectorAll('.topic-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.topic-btn').forEach(b => {
            b.classList.remove('btn-primary'); b.classList.add('btn-outline-secondary');
        });
        this.classList.remove('btn-outline-secondary'); this.classList.add('btn-primary');

        document.getElementById('newsSpinner').style.display = 'inline-block';

        fetch(`/news/fetch?topic=${encodeURIComponent(this.dataset.topic)}`)
            .then(r => r.json())
            .then(data => {
                renderNews(data.news);
                document.getElementById('newsSpinner').style.display = 'none';
            });
    });
});

function renderNews(items) {
    const list = document.getElementById('newsList');
    if (!items || items.length === 0) {
        list.innerHTML = '<div class="p-4 text-center text-muted">No news found.</div>';
        return;
    }
    list.innerHTML = items.map(item => `
        <div class="p-3 border-bottom" style="border-color:#21262d!important">
            <div class="d-flex justify-content-between align-items-start mb-1">
                <span class="badge ${item.sentiment === 'positive' ? 'bg-success' : item.sentiment === 'negative' ? 'bg-danger' : 'bg-secondary'}">
                    ${(item.sentiment || 'neutral').charAt(0).toUpperCase() + (item.sentiment || 'neutral').slice(1)}
                </span>
                <span class="text-muted" style="font-size:.7rem">${item.source || 'Unknown'}</span>
            </div>
            <div class="fw-bold mb-1" style="font-size:.9rem">${item.title || ''}</div>
            <p class="text-muted mb-0 small">${(item.description || '').substring(0, 120)}</p>
            <div class="mt-1">
                <span class="badge bg-dark" style="font-size:.65rem">+${item.positive_score || 0} / -${item.negative_score || 0}</span>
            </div>
        </div>
    `).join('');
}
</script>
@endpush
