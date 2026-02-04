<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Pokemon;

class ImportPokemon extends Command
{
    protected $signature = 'pokemon:import';
    protected $description = 'Import pokemon from PokéAPI';

    public function handle(): void
    {
        $this->info('Importing Pokemon...');

        $list = Http::get('https://pokeapi.co/api/v2/pokemon?limit=50')
            ->json()['results'];

        foreach ($list as $item) {

            $details = Http::get($item['url'])->json();

            Pokemon::updateOrCreate(
                ['name' => $details['name']],
                [
                    'image' => $details['sprites']['front_default'],
                    'types' => collect($details['types'])->pluck('type.name')->implode(', '),
                    'abilities' => collect($details['abilities'])->pluck('ability.name')->implode(', '),
                    'height' => $details['height'],
                    'weight' => $details['weight'],
                ]
            );

            $this->line('Imported: ' . $details['name']);
        }

        $this->info('Done!');
    }
}
