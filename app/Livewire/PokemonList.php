<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pokemon;

class PokemonList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 36;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function showPokemon($pokemon)
    {
        $this->emit('show-pokemon-modal', ['pokemon' => $pokemon]);
    }

    public function render()
    {
        $query = Pokemon::query();

        if ($this->search) {
            $val = trim($this->search);
            $digits = preg_replace('/\D/', '', $val);

            $query->where(function ($q) use ($val, $digits) {
                $q->where('name', 'like', '%'.$val.'%');

                if ($digits !== '') {
                    $q->orWhere('id', (int) $digits);
                }
            });
        }

        $pokemons = $query->orderBy('id')->paginate($this->perPage);

        return view('filament.resources.pokemon-resource.pages.list-pokemons', [
            'pokemons' => $pokemons,
        ]);
    }
}
