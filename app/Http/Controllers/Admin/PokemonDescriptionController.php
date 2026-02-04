<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonDescriptionController extends Controller
{
    public function edit(Pokemon $pokemon)
    {
        return view('filament.resources.pokemon-resource.pages.edit-pokemon-description', compact('pokemon'));
    }

    public function update(Request $request, Pokemon $pokemon)
    {
        $data = $request->validate([
            'description' => ['nullable', 'string'],
        ]);

        $pokemon->update($data);

        return redirect(url('/admin/pokemon/'.$pokemon->id))->with('success', 'Description updated successfully.');
    }
}
