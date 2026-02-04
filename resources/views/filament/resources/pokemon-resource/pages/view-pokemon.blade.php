<x-filament::page>
    <div class="max-w-6xl mx-auto py-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-pink-500 rounded-xl p-6 text-white grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <div class="flex items-center justify-center md:justify-start">
                <div class="w-36 h-36 bg-white/20 rounded-xl p-3 flex items-center justify-center shadow-inner">
                    <img src="{{ $record->image ?? 'https://via.placeholder.com/240?text=No+Image' }}" alt="{{ $record->name }}" class="object-contain w-full h-full" />
                </div>
            </div>

            <div class="md:col-span-1 md:col-start-2 md:col-end-4">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <h1 class="text-3xl font-bold capitalize truncate">{{ $record->name }}</h1>
                        <div class="text-sm opacity-90 mt-1">#{{ str_pad($record->id, 3, '0', STR_PAD_LEFT) }}</div>

                        <div class="mt-3 flex gap-2 items-center flex-wrap">
                            @php
                                $types = collect(explode(',', $record->types ?? ''))->filter()->map(fn($t) => trim($t))->values()->all();
                                $typeColors = [
                                    'normal' => 'bg-gray-300 text-gray-900',
                                    'fire' => 'bg-red-500 text-white',
                                    'water' => 'bg-blue-500 text-white',
                                    'grass' => 'bg-green-500 text-white',
                                    'electric' => 'bg-yellow-400 text-gray-900',
                                    'ice' => 'bg-cyan-200 text-gray-900',
                                    'fighting' => 'bg-amber-700 text-white',
                                    'poison' => 'bg-purple-600 text-white',
                                    'ground' => 'bg-amber-400 text-gray-900',
                                    'flying' => 'bg-sky-300 text-gray-900',
                                    'psychic' => 'bg-pink-400 text-white',
                                    'bug' => 'bg-lime-500 text-white',
                                    'rock' => 'bg-stone-400 text-gray-900',
                                    'ghost' => 'bg-indigo-700 text-white',
                                    'dragon' => 'bg-violet-700 text-white',
                                    'steel' => 'bg-slate-400 text-gray-900',
                                    'dark' => 'bg-gray-800 text-white',
                                    'fairy' => 'bg-pink-200 text-gray-900',
                                ];
                            @endphp

                            @foreach($types as $t)
                                @php $k = strtolower($t); $c = $typeColors[$k] ?? 'bg-gray-200 text-gray-900'; @endphp
                                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $c }}">{{ ucfirst($t) }}</span>
                            @endforeach
                        </div>

                        <p class="mt-3 text-sm opacity-90">{{ $record->abilities ?? 'No abilities recorded.' }}</p>
                    </div>

                    {{-- <div class="ml-4 flex-shrink-0 space-y-2 text-right">
                        <a href="{{ url('/admin/pokemon') }}" class="inline-flex items-center px-4 py-2 bg-white/20 rounded-md text-white">← Back</a>
                        <a href="{{ url('/admin/pokemon/'.$record->id.'/edit-description') }}" class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 font-semibold rounded-md">Edit description</a>
                    </div> --}}
                </div>
            </div>}
        </div>

        <!-- Content -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h2 class="text-lg font-medium mb-3 text-gray-700 dark:text-gray-100">About</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Abilities</div>
                        <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $record->abilities ?? '—' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Height</div>
                        <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $record->height ? ($record->height / 10) . ' m' : '—' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Weight</div>
                        <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $record->weight ? ($record->weight / 10) . ' kg' : '—' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Added</div>
                        <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $record->created_at?->toDayDateTimeString() ?? '—' }}</div>
                    </div>
                </div>

                <h3 class="mt-6 text-md font-medium text-gray-700 dark:text-gray-100">Stats</h3>
                <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">HP</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">Attack</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">Defense</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">Sp. Attack</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">Sp. Defense</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-sm text-gray-500">Speed</div>
                        <div class="font-semibold text-gray-800 dark:text-gray-100">—</div>
                    </div>
                </div>

                <h3 class="mt-6 text-md font-medium text-gray-700 dark:text-gray-100">Description</h3>
                @if($record->description)
                    <div class="mt-2 text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $record->description }}</div>
                @else
                    <div class="mt-2 text-sm text-gray-700 dark:text-gray-300">No description available.</div>
                    <a href="{{ url('/admin/pokemon/'.$record->id.'/edit-description') }}" class="inline-block mt-3 px-3 py-2 bg-indigo-600 text-white rounded-md">Add a description</a>
                @endif
            </div>

            <aside class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                <h4 class="text-sm text-gray-500 mb-2">Quick Info</h4>
                <div class="text-gray-900 dark:text-gray-100 space-y-3">
                    <div><strong class="text-sm text-gray-500">Types:</strong>
                        <div class="mt-2">
                            @foreach($types as $t)
                                <span class="px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-sm mr-1">{{ ucfirst($t) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-2"><strong class="text-sm text-gray-500">Sprite:</strong>
                        <img src="{{ $record->image }}" alt="" class="inline-block w-10 h-10 ml-2" />
                    </div>

                    <div class="mt-4">
                        <strong class="text-sm text-gray-500">Raw JSON</strong>
                        <pre class="mt-2 text-xs bg-gray-50 dark:bg-gray-700 p-2 rounded text-gray-700 dark:text-gray-100 max-h-44 overflow-auto">{{ json_encode($record->toArray(), JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-filament::page>
