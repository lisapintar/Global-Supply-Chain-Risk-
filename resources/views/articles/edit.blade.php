@extends('layouts.app')
@section('title', 'Edit Artikel')
@section('breadcrumb', 'Artikel / Edit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-edit me-2 text-warning"></i>Edit Artikel</span>
                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">← Back</a>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('articles.update', $article) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category', $article->category) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="10" required>{{ old('content', $article->content) }}</textarea>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="published" id="published"
                               {{ $article->published ? 'checked' : '' }}>
                        <label class="form-check-label" for="published">Published</label>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>Perbarui Artikel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

