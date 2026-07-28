@extends('layouts.app')
@section('title', $article->title)
@section('breadcrumb', 'Articles / ' . Str::limit($article->title, 40))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-3 d-flex gap-2 align-items-center">
                    @if($article->category)
                        <span class="badge bg-dark">{{ $article->category }}</span>
                    @endif
                    @if($article->published)
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </div>
                <h2 class="mb-2">{{ $article->title }}</h2>
                <div class="text-muted small mb-4">
                    <i class="fas fa-user me-1"></i>{{ $article->user->name ?? 'Unknown' }}
                    &nbsp;·&nbsp;
                    <i class="fas fa-calendar me-1"></i>{{ $article->created_at->format('d F Y') }}
                </div>
                <div style="line-height:1.8;color:#c9d1d9">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm">← Semua Artikel</a>
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                @endcan
                @can('delete', $article)
                    <form method="POST" action="{{ route('articles.destroy', $article) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection

