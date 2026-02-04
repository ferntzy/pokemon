<x-filament::page>

<div x-data="{ selected: null }" class="space-y-6">

    <!-- SEARCH -->
    <input
        type="text"
        x-model="search"
        placeholder="Search Pokémon..."
        class="w-full p-3 border rounded-xl"
        @input="
            let val = $event.target.value.toLowerCase();
            document.querySelectorAll('.poke-card').forEach(el => {
                el.style.display = el.dataset.name.includes(val) ? '' : 'none';
            })
        "
    >

    <!-- GRID -->
    <div class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-8 xl:grid-cols-10 gap-4">

        @foreach($pokemons as $pokemon)
            <div
                data-name="{{ strtolower($pokemon->name) }}"
                class="poke-card cursor-pointer bg-white dark:bg-gray-900
                       rounded-2xl shadow p-3 text-center
                       hover:scale-110 hover:shadow-xl transition"
                @click="selected = {{ $pokemon->toJson() }}"
            >
                <img src="{{ $pokemon->image }}" class="mx-auto h-20">
                <p class="capitalize text-sm font-bold mt-2">
                    {{ $pokemon->name }}
                </p>
            </div>
        @endforeach

    </div>


    <!-- MODAL -->
    <div
        x-show="selected"
        x-cloak
        class="fixed inset-0 bg-black/60 flex items-center justify-center z-50"
    >
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 w-96 text-center">

            <img :src="selected.image" class="mx-auto h-40">

            <h2 class="capitalize text-xl font-bold mt-2" x-text="selected.name"></h2>

            <p>Types: <span x-text="selected.types"></span></p>
            <p>Abilities: <span x-text="selected.abilities"></span></p>
            <p>Height: <span x-text="selected.height"></span></p>
            <p>Weight: <span x-text="selected.weight"></span></p>

            <button
                @click="selected = null"
                class="mt-4 bg-primary-600 text-white px-4 py-2 rounded-xl"
            >
                Close
            </button>
        </div>
    </div>

</div>

</x-filament::page>
