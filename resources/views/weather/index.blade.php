@extends('layouts.app')
@section('title', 'Pemantauan Cuaca')
@section('breadcrumb', 'Pemantauan Cuaca')

@section('content')
<div class="row g-3">
    <!-- Sidebar kiri -->
    <div class="col-md-4 col-lg-3">
        <!-- Selector negara -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-filter me-2"></i>Pilih Negara</div>
            <div class="card-body">
                <select id="countrySelect" class="form-select">
                    <option value="">— Pilih Negara —</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->code }}" data-lat="{{ $c->lat }}" data-lng="{{ $c->lng }}">
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
                <button class="btn btn-primary w-100 mt-2" id="loadWeatherBtn">
                    <i class="fas fa-cloud-sun me-1"></i>Tampilkan Cuaca
                </button>
            </div>
        </div>

        <!-- Panel detail cuaca -->
        <div class="card" id="weatherPanel" style="display:none">
            <div class="card-header"><i class="fas fa-info-circle me-2 text-info"></i>Detail Cuaca</div>
            <div class="card-body p-0">
                <div id="weatherContent" class="p-3"></div>
            </div>
        </div>
    </div>

    <!-- Peta -->
    <div class="col-md-8 col-lg-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-map me-2 text-info"></i>Peta Cuaca Global</span>
                <span class="badge bg-secondary" id="mapStatus">Memuat peta...</span>
            </div>
            <div class="card-body p-0">
                <div id="weatherMap" style="height:520px; border-radius:0 0 10px 10px; background:#1c2128;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .weather-stat { background:#1c2128; border-radius:8px; padding:12px; text-align:center; }
    .weather-stat .val { font-size:1.3rem; font-weight:700; }
    .weather-stat .lbl { font-size:.75rem; color:#8b949e; margin-top:2px; }
</style>
@endpush

@push('scripts')
<script>
// Tunggu semua resource siap
window.addEventListener('load', function() {
    initMap();
});

let map = null;
let markers = {};
const countries = @json($countries);
const stormColors = { low:'#58a6ff', medium:'#e3b341', high:'#ff7b72' };

function initMap() {
    try {
        map = L.map('weatherMap', {
            scrollWheelZoom: true,
            zoomControl: true
        }).setView([20, 100], 3);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB',
            maxZoom: 18
        }).addTo(map);

        document.getElementById('mapStatus').textContent = 'Peta siap';
        document.getElementById('mapStatus').className = 'badge bg-success';

        // Tambah marker semua negara
        countries.forEach(function(c) {
            if (!c.lat || !c.lng) return;
            var marker = L.circleMarker([c.lat, c.lng], {
                radius: 8,
                fillColor: '#58a6ff',
                color: '#ffffff',
                weight: 1.5,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup('<strong>' + c.name + '</strong><br><small>Klik untuk lihat cuaca</small>');
            marker.on('click', function() {
                document.getElementById('countrySelect').value = c.code;
                loadWeather(c.code);
            });
            markers[c.code] = marker;
        });

    } catch(e) {
        console.error('Map error:', e);
        document.getElementById('mapStatus').textContent = 'Error peta';
        document.getElementById('weatherMap').innerHTML =
            '<div class="text-center text-muted py-5"><i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>Gagal memuat peta</div>';
    }
}

function loadWeather(code) {
    if (!code) return;

    document.getElementById('weatherPanel').style.display = 'block';
    document.getElementById('weatherContent').innerHTML =
        '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Mengambil data cuaca...</div>';

    fetch('/weather/' + code)
        .then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(function(data) {
            var w = data.weather;
            var color = stormColors[w.storm_risk] || '#58a6ff';

            // Update marker warna
            if (markers[code]) {
                markers[code].setStyle({ fillColor: color });
                markers[code].setPopupContent(
                    '<strong>' + data.country + '</strong><br>' +
                    '🌡 ' + w.temperature + '°C &nbsp; 💨 ' + w.wind_speed + ' km/j<br>' +
                    '🌧 ' + w.rainfall + 'mm &nbsp; ⚡ ' + (w.storm_risk || 'rendah').toUpperCase()
                );
                // Fly ke negara
                if (map) {
                    map.flyTo([data.lat, data.lng], 5, { duration: 1.5 });
                }
            }

            // Render panel detail
            var stormRiskLabel = w.storm_risk === 'high' ? 'TINGGI' :
                                 w.storm_risk === 'medium' ? 'SEDANG' : 'RENDAH';
            var stormClass = w.storm_risk === 'high' ? 'text-danger' :
                             w.storm_risk === 'medium' ? 'text-warning' : 'text-success';

            document.getElementById('weatherContent').innerHTML =
                '<h6 class="mb-3 fw-bold">' + data.country + '</h6>' +
                '<div class="row g-2 mb-3">' +
                    '<div class="col-6"><div class="weather-stat">' +
                        '<div class="val text-warning">' + w.temperature + '°C</div>' +
                        '<div class="lbl">🌡 Suhu</div>' +
                    '</div></div>' +
                    '<div class="col-6"><div class="weather-stat">' +
                        '<div class="val text-info">' + w.wind_speed + ' km/j</div>' +
                        '<div class="lbl">💨 Angin</div>' +
                    '</div></div>' +
                    '<div class="col-6"><div class="weather-stat">' +
                        '<div class="val text-primary">' + w.rainfall + ' mm</div>' +
                        '<div class="lbl">🌧 Curah Hujan</div>' +
                    '</div></div>' +
                    '<div class="col-6"><div class="weather-stat">' +
                        '<div class="val ' + stormClass + '">' + stormRiskLabel + '</div>' +
                        '<div class="lbl">⚡ Risiko Badai</div>' +
                    '</div></div>' +
                '</div>' +
                '<div class="text-center mb-3">' +
                    '<span class="badge bg-secondary">' + (w.weather_condition || '') + '</span>' +
                '</div>' +
                '<div class="mb-1">' +
                    '<div class="d-flex justify-content-between small mb-1">' +
                        '<span>Skor Risiko Cuaca</span>' +
                        '<span class="fw-bold">' + data.risk_score + '/100</span>' +
                    '</div>' +
                    '<div class="progress" style="height:8px">' +
                        '<div class="progress-bar" style="width:' + data.risk_score + '%;background:' + color + '"></div>' +
                    '</div>' +
                '</div>' +
                '<div class="mt-2 text-muted" style="font-size:.7rem">Sumber: Open-Meteo API</div>';
        })
        .catch(function(err) {
            console.error('Weather error:', err);
            document.getElementById('weatherContent').innerHTML =
                '<div class="text-danger text-center py-2"><i class="fas fa-exclamation-circle me-1"></i>Gagal memuat data cuaca</div>';
        });
}

// Tombol load
document.getElementById('loadWeatherBtn').addEventListener('click', function() {
    var code = document.getElementById('countrySelect').value;
    if (!code) { alert('Pilih negara terlebih dahulu'); return; }
    loadWeather(code);
});

// Dropdown change langsung load
document.getElementById('countrySelect').addEventListener('change', function() {
    if (this.value) loadWeather(this.value);
});
</script>
@endpush
