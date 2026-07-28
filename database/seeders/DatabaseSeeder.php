<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data to prevent duplicates
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('users')->truncate();
            DB::table('countries')->truncate();
            DB::table('ports')->truncate();
            DB::table('positive_words')->truncate();
            DB::table('negative_words')->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } catch (\Exception $e) {
            // Ignore truncate errors, use upsert instead
        }

        // =====================
        // USERS
        // =====================
        DB::table('users')->insertOrIgnore([
            [
                'name'              => 'Administrator',
                'email'             => 'admin@riskchain.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('admin123'),
                'role'              => 'admin',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'name'              => 'Demo User',
                'email'             => 'user@riskchain.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('user1234'),
                'role'              => 'user',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        // =====================
        // POSITIVE WORDS
        // =====================
        $positiveWords = [
            'growth', 'increase', 'profit', 'stable', 'improve', 'recovery',
            'surge', 'gain', 'boost', 'expansion', 'development', 'success',
            'progress', 'rise', 'advance', 'strengthen', 'positive', 'agreement',
            'partnership', 'deal', 'trade', 'flourish', 'prosper', 'achieve',
            'record', 'surplus', 'peace', 'cooperation', 'innovation', 'efficiency',
            'resilient', 'robust', 'optimistic', 'thriving', 'opportunity',
        ];
        foreach ($positiveWords as $word) {
            DB::table('positive_words')->insertOrIgnore(['word' => $word]);
        }

        // =====================
        // NEGATIVE WORDS
        // =====================
        $negativeWords = [
            'war', 'crisis', 'inflation', 'delay', 'disaster', 'conflict',
            'recession', 'decline', 'drop', 'fall', 'loss', 'shortage',
            'disruption', 'protest', 'strike', 'sanction', 'embargo', 'flood',
            'earthquake', 'typhoon', 'hurricane', 'pandemic', 'debt', 'deficit',
            'bankruptcy', 'riot', 'attack', 'terrorism', 'blockade', 'congestion',
            'crash', 'collapse', 'slowdown', 'threat', 'instability', 'downturn',
            'volatility', 'uncertainty', 'risk', 'damage',
        ];
        foreach ($negativeWords as $word) {
            DB::table('negative_words')->insertOrIgnore(['word' => $word]);
        }

        // =====================
        // COUNTRIES
        // =====================
        $countries = [
            ['name' => 'Indonesia',      'code' => 'ID', 'region' => 'Asia',          'capital' => 'Jakarta',        'lat' => -0.7893,  'lng' => 113.9213, 'currency_code' => 'IDR', 'currency_name' => 'Indonesian Rupiah',   'population' => 273523615, 'flag_url' => 'https://flagcdn.com/id.svg'],
            ['name' => 'China',           'code' => 'CN', 'region' => 'Asia',          'capital' => 'Beijing',        'lat' => 35.8617,  'lng' => 104.1954, 'currency_code' => 'CNY', 'currency_name' => 'Chinese Yuan',        'population' => 1402112000,'flag_url' => 'https://flagcdn.com/cn.svg'],
            ['name' => 'United States',   'code' => 'US', 'region' => 'Americas',      'capital' => 'Washington D.C.','lat' => 37.0902,  'lng' => -95.7129, 'currency_code' => 'USD', 'currency_name' => 'US Dollar',           'population' => 331002651, 'flag_url' => 'https://flagcdn.com/us.svg'],
            ['name' => 'Germany',         'code' => 'DE', 'region' => 'Europe',        'capital' => 'Berlin',         'lat' => 51.1657,  'lng' => 10.4515,  'currency_code' => 'EUR', 'currency_name' => 'Euro',                'population' => 83783942,  'flag_url' => 'https://flagcdn.com/de.svg'],
            ['name' => 'Japan',           'code' => 'JP', 'region' => 'Asia',          'capital' => 'Tokyo',          'lat' => 36.2048,  'lng' => 138.2529, 'currency_code' => 'JPY', 'currency_name' => 'Japanese Yen',        'population' => 125960000, 'flag_url' => 'https://flagcdn.com/jp.svg'],
            ['name' => 'Australia',       'code' => 'AU', 'region' => 'Oceania',       'capital' => 'Canberra',       'lat' => -25.2744, 'lng' => 133.7751, 'currency_code' => 'AUD', 'currency_name' => 'Australian Dollar',   'population' => 25499884,  'flag_url' => 'https://flagcdn.com/au.svg'],
            ['name' => 'India',           'code' => 'IN', 'region' => 'Asia',          'capital' => 'New Delhi',      'lat' => 20.5937,  'lng' => 78.9629,  'currency_code' => 'INR', 'currency_name' => 'Indian Rupee',        'population' => 1380004385,'flag_url' => 'https://flagcdn.com/in.svg'],
            ['name' => 'Brazil',          'code' => 'BR', 'region' => 'Americas',      'capital' => 'Brasília',       'lat' => -14.2350, 'lng' => -51.9253, 'currency_code' => 'BRL', 'currency_name' => 'Brazilian Real',      'population' => 212559417, 'flag_url' => 'https://flagcdn.com/br.svg'],
            ['name' => 'Singapore',       'code' => 'SG', 'region' => 'Asia',          'capital' => 'Singapore',      'lat' => 1.3521,   'lng' => 103.8198, 'currency_code' => 'SGD', 'currency_name' => 'Singapore Dollar',   'population' => 5850342,   'flag_url' => 'https://flagcdn.com/sg.svg'],
            ['name' => 'South Korea',     'code' => 'KR', 'region' => 'Asia',          'capital' => 'Seoul',          'lat' => 35.9078,  'lng' => 127.7669, 'currency_code' => 'KRW', 'currency_name' => 'South Korean Won',   'population' => 51780579,  'flag_url' => 'https://flagcdn.com/kr.svg'],
            ['name' => 'Malaysia',        'code' => 'MY', 'region' => 'Asia',          'capital' => 'Kuala Lumpur',   'lat' => 4.2105,   'lng' => 101.9758, 'currency_code' => 'MYR', 'currency_name' => 'Malaysian Ringgit',  'population' => 32365999,  'flag_url' => 'https://flagcdn.com/my.svg'],
            ['name' => 'Thailand',        'code' => 'TH', 'region' => 'Asia',          'capital' => 'Bangkok',        'lat' => 15.8700,  'lng' => 100.9925, 'currency_code' => 'THB', 'currency_name' => 'Thai Baht',          'population' => 69799978,  'flag_url' => 'https://flagcdn.com/th.svg'],
            ['name' => 'United Kingdom',  'code' => 'GB', 'region' => 'Europe',        'capital' => 'London',         'lat' => 55.3781,  'lng' => -3.4360,  'currency_code' => 'GBP', 'currency_name' => 'British Pound',      'population' => 67886011,  'flag_url' => 'https://flagcdn.com/gb.svg'],
            ['name' => 'France',          'code' => 'FR', 'region' => 'Europe',        'capital' => 'Paris',          'lat' => 46.2276,  'lng' => 2.2137,   'currency_code' => 'EUR', 'currency_name' => 'Euro',               'population' => 67391582,  'flag_url' => 'https://flagcdn.com/fr.svg'],
            ['name' => 'Netherlands',     'code' => 'NL', 'region' => 'Europe',        'capital' => 'Amsterdam',      'lat' => 52.1326,  'lng' => 5.2913,   'currency_code' => 'EUR', 'currency_name' => 'Euro',               'population' => 17134872,  'flag_url' => 'https://flagcdn.com/nl.svg'],
        ];
        foreach ($countries as $country) {
            DB::table('countries')->insertOrIgnore(array_merge($country, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // =====================
        // PORTS
        // =====================
        $ports = [
            ['port_name' => 'Port of Shanghai',      'country_code' => 'CN', 'country_name' => 'China',          'lat' => 31.2304,  'lng' => 121.4737,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Singapore',     'country_code' => 'SG', 'country_name' => 'Singapore',      'lat' => 1.2644,   'lng' => 103.8223,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Rotterdam',     'country_code' => 'NL', 'country_name' => 'Netherlands',    'lat' => 51.9244,  'lng' => 4.4777,    'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Tanjung Priok',         'country_code' => 'ID', 'country_name' => 'Indonesia',      'lat' => -6.1045,  'lng' => 106.8727,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Los Angeles',   'country_code' => 'US', 'country_name' => 'United States',  'lat' => 33.7395,  'lng' => -118.2620, 'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Hamburg',       'country_code' => 'DE', 'country_name' => 'Germany',        'lat' => 53.5753,  'lng' => 9.9882,    'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port Klang',            'country_code' => 'MY', 'country_name' => 'Malaysia',       'lat' => 3.0000,   'lng' => 101.3667,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Laem Chabang Port',     'country_code' => 'TH', 'country_name' => 'Thailand',       'lat' => 13.0822,  'lng' => 100.8820,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Busan',         'country_code' => 'KR', 'country_name' => 'South Korea',    'lat' => 35.1028,  'lng' => 129.0400,  'port_type' => 'Container', 'harbor_size' => 'Large'],
            ['port_name' => 'Port of Tokyo',         'country_code' => 'JP', 'country_name' => 'Japan',          'lat' => 35.6197,  'lng' => 139.7707,  'port_type' => 'Container', 'harbor_size' => 'Large'],
        ];
        foreach ($ports as $port) {
            DB::table('ports')->insertOrIgnore(array_merge($port, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

