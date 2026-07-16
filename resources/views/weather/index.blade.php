@extends('layouts.app')
@section('title', 'Weather Monitoring')
@section('breadcrumb', 'Weather Monitoring')

@section('content')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-cloud-bolt me-2 text-info"></i>Global Weather Map</span>
                <select id="countrySelect" class="form-select form-select-sm" style="width:200px">
                    <option value="">— Select Country —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="card-body p-0">
                <div id="weatherMap" style="height:520px;border-radius:0 0 10px 10px;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3" id="weatherPanel" style="display:none">
            <div class="card-header"><i class="fas fa-info-circle me-2"></i>Weather Details</div>
            <div class="card-body" id="weatherContent"></div>
        </div>
        <div class="card">
            <div class="card-header"><i class="fas fa-list me-2"></i>All Countries Weather</div>
            <div class="card-body p-0">
                <div id="countryWeatherList" style="max-height:430px;overflow-y:auto">
                    <div class="p-3 text-muted text-center small">Click a country to load weather data</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const map = L.map('weatherMap', { scrollWheelZoom: false }).setView([20, 0], 2);
L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '© CartoDB', maxZoom: 19
}).addTo(map);

const markers = {};
const stormColors = { low: '#58a6ff', medium: '#e3b341', high: '#ff7b72' };
const countries = @json($countries);

countries.forEach(c => {
    if (!c.lat || !c.lng) return;
    const marker = L.circleMarker([c.lat, c.lng], {
        radius: 7, fillColor: '#58a6ff', color: '#fff', weight: 1, fillOpacity: 0.7
    }).addTo(map);
    marker.bindPopup(`<strong>${c.name}</strong><br><small>Click to load weather</small>`);
    marker.on('click', () => loadWeather(c.code));
    markers[c.code] = marker;
});

function loadWeather(code) {
    document.getElementById('weatherPanel').style.display = 'block';
    document.getElementById('weatherContent').innerHTML = '<div class="text-center py-3"><span class="spinner-border spinner-border-sm"></span> Loading...</div>';

    fetch(`/weather/${code}`)
        .then(r => r.json())
        .then(data => {
            const w = data.weather;
            const color = stormColors[w.storm_risk] || '#58a6ff';
            if (markers[code]) {
                markers[code].setStyle({ fillColor: color });
                markers[code].setPopupContent(`
                    <strong>${data.country}</strong><br>
                    🌡 ${w.temperature}°C | 💨 ${w.wind_speed} km/h<br>
                    🌧 ${w.rainfall}mm | ⚡ ${w.storm_risk?.toUpperCase()} risk
                `);
            }

            document.getElementById('weatherContent').innerHTML = `
                <h6 class="mb-3">${data.country} <span class="badge bg-secondary">${code}</span></h6>
                <div class="row g-2 text-center mb-3">
                    <div class="col-6"><div class="p-2" style="background:#1c2128;border-radius:8px">
                        <div class="text-warning fs-5 fw-bold">${w.temperature}°C</div><div class="small text-muted">Temperature</div>
                    </div></div>
                    <div class="col-6"><div class="p-2" style="background:#1c2128;border-radius:8px">
                        <div class="text-info fs-5 fw-bold">${w.wind_speed} km/h</div><div class="small text-muted">Wind Speed</div>
                    </div></div>
                    <div class="col-6"><div class="p-2" style="background:#1c2128;border-radius:8px">
                        <div class="text-primary fs-5 fw-bold">${w.rainfall} mm</div><div class="small text-muted">Rainfall</div>
                    </div></div>
                    <div class="col-6"><div class="p-2" style="background:#1c2128;border-radius:8px">
                        <div class="fs-5 fw-bold" style="color:${color}">${w.storm_risk?.toUpperCase()}</div><div class="small text-muted">Storm Risk</div>
                    </div></div>
                </div>
                <div class="text-center"><span class="badge bg-secondary">${w.weather_condition}</span></div>
                <div class="mt-3"><div class="d-flex justify-content-between small mb-1"><span>Weather Risk Score</span><span>${data.risk_score}/100</span></div>
                <div class="progress" style="height:8px"><div class="progress-bar" style="width:${data.risk_score}%;background:${color}"></div></div></div>
            `;
        });
}

document.getElementById('countrySelect').addEventListener('change', function() {
    if (this.value) loadWeather(this.value);
});
</script>
@endpush
