@extends('layouts.app')
@section('title', 'Artikel')
@section('breadcrumb', 'Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-file-alt me-2 text-info"></i>Artikel Analisis</h5>
    <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i>Artikel Baru
    </a>
</div>

@forelse($articles as $article)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                @if($article->category)
                    <span class="badge bg-dark me-2">{{ $article->category }}</span>
                @endif
                <span class="badge bg-success">Published</span>
            </div>
            <span class="text-muted small">{{ $article->created_at->format('d M Y') }}</span>
        </div>
        <h5 class="mb-2">
            <a href="{{ route('articles.show', $article) }}" class="text-white text-decoration-none">
                {{ $article->title }}
            </a>
        </h5>
        <p class="text-muted mb-3">{{ Str::limit(strip_tags($article->content), 180) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted small"><i class="fas fa-user me-1"></i>{{ $article->user->name ?? 'Unknown' }}</span>
            <div class="d-flex gap-2">
                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                @endcan
                @can('delete', $article)
                    <form method="POST" action="{{ route('articles.destroy', $article) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus artikel ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Belum ada artikel</h5>
        <a href="{{ route('articles.create') }}" class="btn btn-primary mt-2">Tulis Artikel Pertama</a>
    </div>
</div>
@endforelse
{{ $articles->links() }}
@endsection

