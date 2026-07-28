@extends('layouts.app')
@section('title', 'Artikel Baru')
@section('breadcrumb', 'Artikel / Buat')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-plus me-2 text-success"></i>Buat Artikel Baru</span>
                <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('articles.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category') }}"
                               placeholder="e.g. Trade Analysis, Risk Report, Market Insight">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="published" id="published" checked>
                        <label class="form-check-label" for="published">Publikasikan sekarang</label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Publikasikan Artikel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

