<x-filament::page>

    <div class="mb-4">
        <x-filament::button wire:click="refreshDogs">
            Refresh Dog
        </x-filament::button>
    </div>

    @if($statusMessage)
        <div class="mb-4 px-4 py-3 rounded bg-yellow-50 text-yellow-900">{{ $statusMessage }}</div>
    @endif

    @if(empty($dog))
        <div class="text-center text-gray-500 py-12">No image to display. Click Refresh to try again.</div>
    @else
        <div class="flex items-center justify-center">
            <div class="max-w-3xl w-full rounded overflow-hidden bg-white dark:bg-gray-1000 shadow">
                <a href="{{ $dog }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $dog }}" alt="Random dog" loading="lazy" class="w-full h-[60vh] object-cover" />
                </a>
                <div class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    {{ \Illuminate\Support\Str::afterLast($dog, '/') ?? '' }}
                </div>
            </div>
        </div>
    @endif

</x-filament::page>
