<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Pokemon;

class ImportPokemon extends Command
{
    protected $signature = 'pokemon:import {--count=151 : Number of Pokemon to import}';
    protected $description = 'Import pokemon from PokéAPI';

    public function handle()
    {
        $count = $this->option('count');

        $this->info("Importing {$count} Pokémon...");

        $bar = $this->output->createProgressBar($count);

        for ($i = 1; $i <= $count; $i++) {
            try {
                $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$i}");

                if ($response->successful()) {
                    $data = $response->json();

                    Pokemon::updateOrCreate(
                        ['id' => $data['id']],
                        [
                            'name' => $data['name'],
                            'types' => collect($data['types'])->pluck('type.name')->implode(', '),
                            'abilities' => collect($data['abilities'])->pluck('ability.name')->implode(', '),
                            'height' => $data['height'] / 10, // Convert to meters
                            'weight' => $data['weight'] / 10, // Convert to kg
                            'image' => $data['sprites']['other']['official-artwork']['front_default']
                                    ?? $data['sprites']['front_default']
                        ]
                    );

                    $bar->advance();
                }
            } catch (\Exception $e) {
                $this->error("Failed to import Pokémon #{$i}: " . $e->getMessage());
            }

            usleep(500000); // 0.5 second delay to be nice to the API
        }

        $bar->finish();
        $this->newLine();
        $this->info('Import complete!');
    }
}
