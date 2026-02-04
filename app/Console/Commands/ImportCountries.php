<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Country;
class ImportCountries extends Command
{
    protected $signature = 'countries:import {--force : Overwrite existing records}';
    protected $description = 'Import all countries from restcountries.com API';

    public function handle()
    {
        $this->info('Starting countries import...');

        $fields = [
            'name',
            'cca2',
            'cca3',
            'capital',
            'region',
            'subregion',
            'population',
            'flags',
            'independent',
            'unMember',
        ];

        $queryFields = implode(',', $fields);

        $this->info("Requesting fields: $queryFields");

        $url = 'https://restcountries.com/v3.1/all?fields=' . $queryFields;

        $this->info("Full URL: $url");

        $response = Http::get($url);

        if ($response->failed()) {
            $this->error('Fetch failed with status: ' . $response->status());
            $this->error('Response body: ' . $response->body()); // ← this will show the exact API message
            $this->error('Headers: ' . json_encode($response->headers()));
            return self::FAILURE;
        }

        $countries = $response->json();

        if (empty($countries)) {
            $this->error('No countries returned from API');
            return self::FAILURE;
        }

        $this->info('Received ' . count($countries) . ' countries. Starting import...');

        $bar = $this->output->createProgressBar(count($countries));
        $bar->start();

        $created = 0;
        $updated = 0;

        foreach ($countries as $data) {
            $cca3 = $data['cca3'] ?? null;
            if (!$cca3) {
                $this->warn('Skipping country with no cca3');
                $bar->advance();
                continue;
            }

            // Debug one sample
            if ($created + $updated === 0) {
                $this->info('Sample data keys: ' . implode(', ', array_keys($data)));
                $this->info('Sample name: ' . ($data['name']['common'] ?? 'N/A'));
            }

            $attributes = [
                'cca3'          => $cca3,
                'cca2'          => $data['cca2'] ?? null,
                'name_common'   => $data['name']['common'] ?? null,
                'name_official' => $data['name']['official'] ?? null,
                'capital'       => $data['capital'][0] ?? null,
                'region'        => $data['region'] ?? null,
                'subregion'     => $data['subregion'] ?? null,
                'population'    => $data['population'] ?? null,
                'flag_png'      => $data['flags']['png'] ?? null,
                'flag_svg'      => $data['flags']['svg'] ?? null,
                'independent'   => $data['independent'] ?? null,
                'un_member'     => $data['unMember'] ?? null,
            ];

            $country = Country::updateOrCreate(
                ['cca3' => $cca3],
                $attributes
            );

            if ($country->wasRecentlyCreated) {
                $created++;
            } else {
                $updated++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Done! Created: $created | Updated: $updated");

        return self::SUCCESS;
    }
}
