<x-filament::page>

    <div>
        <!-- SweetAlert2 CDN (you can move this to your layout later) -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            .pokemon-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                gap: 1rem;
            }
        </style>

        <div x-data="{ search: '' }">

            <!-- Search Input -->
            <input type="text" x-model="search" placeholder="Search Pokémon by name..." class="w-full max-w-xl mx-auto mb-8 p-4 rounded-xl border-2 border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100
                   focus:border-primary-500 dark:focus:border-primary-400 focus:outline-none transition"
                @input.debounce.300ms="
                let val = search.toLowerCase().trim();
                document.querySelectorAll('.poke-card').forEach(card => {
                    let name = card.getAttribute('data-name') || '';
                    card.style.display = name.includes(val) ? 'block' : 'none';
                });
            ">

            <!-- Pokémon Grid -->
            <div class="pokemon-grid">
                @foreach($pokemons as $pokemon)
                    <div data-name="{{ strtolower($pokemon->name) }}" class="poke-card group bg-white dark:bg-gray-800
                                       border border-gray-200 dark:border-gray-700
                                       rounded-xl p-4 text-center cursor-pointer shadow-sm
                                       hover:shadow-lg hover:scale-105 hover:border-primary-500
                                       dark:hover:border-primary-400 transition-all duration-300"
                        wire:click="showPokemon({{ $pokemon->toJson() }})">
                        <img src="{{ $pokemon->image }}" alt="{{ $pokemon->name }}"
                            class="w-20 h-20 mx-auto mb-2 object-contain" loading="lazy">
                        <p class="font-bold capitalize mb-1 text-gray-900 dark:text-gray-100">
                            {{ $pokemon->name }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            #{{ str_pad($pokemon->id ?? $loop->iteration, 3, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>
                @endforeach
            </div>
            <br>
            @if($pokemons->isEmpty())
                <div class="mt-6 text-center text-gray-500 dark:text-gray-400">No Pokémon found.</div>
            @endif

            <div class="mt-6">
                <x-filament::pagination :paginator="$pokemons" class="our-filament-pagination" />
            </div>
        </div>

        <!-- This is just a helper div so Livewire knows the component has one root -->
        <!-- The actual modal is handled by SweetAlert2 -->
    </div>

    @script
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('show-pokemon-modal', (event) => {
                const pokemon = event.pokemon || {};

                console.log('Received pokemon data:', pokemon); // ← very important for debugging!

                Swal.fire({
                    html: `
                    <div style="text-align: left; display: flex; flex-direction: column; gap: 1.25rem;">

                        <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 1.5rem;">
                            <img src="${pokemon.image || pokemon.sprite || pokemon.front_default || 'https://via.placeholder.com/128?text=No+Image'}"
                                 style="width: 200px; height: 200px; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));"
                                 alt="${pokemon.name || 'Unknown'}">
                        </div>

                        <h2 style="text-align: center; font-size: 1.5rem; font-weight: bold; text-transform: capitalize; margin: 0;">
                            ${pokemon.name || '—'}
                        </h2>

                        <p style="text-align: center; font-size: 1.125rem; color: #6b7280; margin: 0;">
                            #${String(pokemon.id || pokemon.pokedex_number || pokemon.number || '').padStart(3, '0')}
                        </p>

                        <div style="background: ${document.documentElement.classList.contains('dark') ? '#1f2937' : '#f3f4f6'}; border-radius: 0.5rem; padding: 1rem; border: 1px solid #3b82f6;">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem;">Types</div>
                            <div style="font-weight: 500; color: ${document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'};">
                                ${pokemon.types || [pokemon.type_1, pokemon.type_2].filter(Boolean).join(', ') || 'Unknown'}
                            </div>
                        </div>

                        <div style="background: ${document.documentElement.classList.contains('dark') ? '#1f2937' : '#f3f4f6'}; border-radius: 0.5rem; padding: 1rem; border: 1px solid #3b82f6;">
                            <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem;">Abilities</div>
                            <div style="font-weight: 500; color: ${document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'};">
                                ${pokemon.abilities || pokemon.ability || 'Unknown'}
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div style="background: ${document.documentElement.classList.contains('dark') ? '#1f2937' : '#f3f4f6'}; border-radius: 0.5rem; padding: 1rem; border: 1px solid #3b82f6;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem;">Height</div>
                                <div style="font-weight: bold; color: ${document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'};">
                                    ${pokemon.height ? pokemon.height + ' m' : (pokemon.height_dm ? pokemon.height_dm / 10 + ' m' : 'N/A')}
                                </div>
                            </div>
                            <div style="background: ${document.documentElement.classList.contains('dark') ? '#1f2937' : '#f3f4f6'}; border-radius: 0.5rem; padding: 1rem; border: 1px solid #3b82f6;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem;">Weight</div>
                                <div style="font-weight: bold; color: ${document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'};">
                                    ${pokemon.weight ? pokemon.weight + ' kg' : (pokemon.weight_hg ? pokemon.weight_hg / 10 + ' kg' : 'N/A')}
                                </div>
                            </div>
                        </div>
                    </div>

                `,
                    showConfirmButton: false,
                    background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827',
                    width: '420px',
                    padding: '1.5rem',
                    showCloseButton: true,
                });
            });
        });
    </script>
    @endscript
</x-filament::page>
