@extends('layouts.app')
@section('title', 'Pantauan Saya')
@section('breadcrumb', 'Pantauan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-star me-2 text-warning"></i>Negara yang Saya Pantau</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i>Tambah Negara
    </button>
</div>

@if($watchlists->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-star fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Belum ada negara di pantauan</h5>
        <p class="text-muted small">Tambahkan negara untuk memantau tingkat risikonya</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-1"></i>Tambah Negara
        </button>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($watchlists as $w)
    @php $country = $w->country; @endphp
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-2">
                        @if($country)
                        <img src="{{ $country->flag_url }}" alt="{{ $w->country_code }}" style="height:24px;border-radius:2px">
                        <div>
                            <div class="fw-bold">{{ $country->name }}</div>
                            <div class="text-muted small">{{ $country->region }}</div>
                        </div>
                        @else
                        <div class="fw-bold">{{ $w->country_code }}</div>
                        @endif
                    </div>
                    @if($w->risk)
                        <span class="badge risk-{{ $w->risk->risk_level }}">{{ strtoupper($w->risk->risk_level) }}</span>
                    @else
                        <span class="badge risk-unknown">N/A</span>
                    @endif
                </div>

                @if($w->risk)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Risk Score</span>
                        <span class="fw-bold">{{ round($w->risk->total_score, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height:6px">
                        @php
                            $color = match($w->risk->risk_level) {
                                'low' => '#0d6efd', 'medium' => '#e3b341',
                                'high' => '#ff7b72', 'critical' => '#d2a8ff', default => '#666'
                            };
                        @endphp
                        <div class="progress-bar" style="width:{{ $w->risk->total_score }}%;background:{{ $color }}"></div>
                    </div>
                    <div class="row g-1 mt-2 text-center">
                        <div class="col-3">
                            <div class="small text-muted">W</div>
                            <div style="font-size:.8rem">{{ round($w->risk->weather_score) }}</div>
                        </div>
                        <div class="col-3">
                            <div class="small text-muted">I</div>
                            <div style="font-size:.8rem">{{ round($w->risk->inflation_score) }}</div>
                        </div>
                        <div class="col-3">
                            <div class="small text-muted">C</div>
                            <div style="font-size:.8rem">{{ round($w->risk->currency_score) }}</div>
                        </div>
                        <div class="col-3">
                            <div class="small text-muted">N</div>
                            <div style="font-size:.8rem">{{ round($w->risk->news_score) }}</div>
                        </div>
                    </div>
                </div>
                @else
                <p class="text-muted small mb-3">Belum ada data risiko.</p>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('countries.show', $w->country_code) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="fas fa-chart-line me-1"></i>Details
                    </a>
                    <form method="POST" action="{{ route('watchlist.destroy', $w->country_code) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus dari pantauan?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background:#161b22;border:1px solid #21262d">
            <div class="modal-header" style="border-color:#21262d">
                <h5 class="modal-title">Tambah Negara to Watchlist</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('watchlist.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Negara</label>
                        <select name="country_code" class="form-select" required>
                            <option value="">— Choose country —</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->code }}">{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-star me-1"></i>Tambah ke Pantauan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

