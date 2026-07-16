# Global Supply Chain Risk Intelligence Platform

Platform monitoring risiko rantai pasok global berbasis Multi-API dan analitik data.

## Tech Stack
- **Backend:** PHP 8.2, Laravel 12, MySQL
- **Frontend:** Bootstrap 5, JavaScript ES6, AJAX
- **Visualisasi:** Chart.js, Leaflet.js
- **Deployment:** XAMPP

## Fitur Utama
1. Global Country Dashboard (GDP, Inflasi, Populasi, Mata Uang, Cuaca)
2. Risk Scoring Engine (Weighted Algorithm: Weather x25% + Inflation x30% + Currency x15% + News x30%)
3. Global Weather Monitoring (Open-Meteo API)
4. Currency Impact Dashboard (open.er-api.com)
5. News Intelligence + Lexicon-Based Sentiment Analysis
6. Port Location Dashboard (Leaflet Map)
7. Data Visualization Dashboard (GDP/Inflation/Currency/Risk Trend)
8. Country Comparison Engine (Radar Chart)
9. Favorite Monitoring / Watchlist
10. Admin Dashboard (User, Port, Article Management)

## API yang Digunakan
- [Open-Meteo](https://open-meteo.com/) - Cuaca global (gratis, tanpa key)
- [World Bank API](https://datahelpdesk.worldbank.org/knowledgebase/articles/889392) - Data ekonomi
- [REST Countries API](https://restcountries.com/) - Data negara
- [open.er-api.com](https://www.exchangerate-api.com/) - Kurs mata uang (gratis)
- [GNews API](https://gnews.io/) - Berita global
- [OpenStreetMap](https://www.openstreetmap.org/) via Leaflet.js

## Instalasi

### Requirements
- PHP >= 8.2
- MySQL
- Composer
- XAMPP (atau server lain)

### Langkah Install
`ash
# 1. Clone repository
git clone https://github.com/lisapintar/Global-Supply-Chain-Risk-.git
cd Global-Supply-Chain-Risk-

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=supply_chain_risk
DB_USERNAME=root
DB_PASSWORD=

# 5. Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# 6. Akses aplikasi
# http://localhost/supply-chain-risk/public
`

## Demo Login
| Role  | Email                    | Password  |
|-------|--------------------------|-----------|
| Admin | admin@riskchain.com      | admin123  |
| User  | user@riskchain.com       | user1234  |

## Struktur Database
- users, countries, risk_scores, weather_cache
- currency_cache, news_cache, ports, watchlists
- articles, positive_words, negative_words
- economic_data_cache, comparison_history, risk_alerts
