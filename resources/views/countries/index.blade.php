@extends('layouts.app')
@section('title', 'Countries')
@section('breadcrumb', 'Countries')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="fas fa-globe me-2 text-primary"></i>Country Monitor</h5>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search country name or code..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="region" class="form-select">
                    <option value="">All Regions</option>
                    @foreach($regions as $region)
                        <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>{{ $region }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Country Cards Grid -->
<div class="row g-3">
    @foreach($countries as $country)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <img src="{{ $country->flag_url }}" alt="{{ $country->code }}" style="height:20px;border-radius:2px" class="me-2">
                        <strong>{{ $country->name }}</strong>
                        <span class="text-muted small ms-1">({{ $country->code }})</span>
                    </div>
                    @if($country->risk)
                        <span class="badge risk-{{ $country->risk->risk_level }}">{{ strtoupper($country->risk->risk_level) }}</span>
                    @else
                        <span class="badge risk-unknown">N/A</span>
                    @endif
                </div>
                <div class="row g-1 text-center mb-3">
                    <div class="col-4">
                        <div class="small text-muted">Region</div>
                        <div class="small fw-bold">{{ $country->region }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">Currency</div>
                        <div class="small fw-bold">{{ $country->currency_code }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">Risk Score</div>
                        <div class="small fw-bold">{{ $country->risk ? round($country->risk->total_score, 1) : '—' }}</div>
                    </div>
                </div>
                <a href="{{ route('countries.show', $country->code) }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-chart-line me-1"></i>View Details
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
