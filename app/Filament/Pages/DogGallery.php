<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use BackedEnum;
class DogGallery extends Page
{
    // Use Filament's heroicon string for the gallery
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    // $view is an instance property in the parent Page class
    protected string $view = 'filament.pages.dog-gallery';
    protected static ?string $navigationLabel = 'Dogs Gallery';

    public ?string $dog = null;
    public ?string $statusMessage = null;

    public function mount()
    {
        $this->loadDog();
    }

    public function loadDog(): void
    {
        try {
            $this->statusMessage = null;

            $image = Cache::remember('dog_gallery_image', now()->addMinutes(30), function () {
                $response = Http::timeout(5)->get('https://dog.ceo/api/breeds/image/random');

                if (! $response->successful()) {
                    Log::warning('Dog API request failed', ['status' => $response->status()]);
                    return null;
                }

                $data = $response->json();

                return $data['message'] ?? null;
            });

            $this->dog = $image ?: null;

            if (empty($this->dog)) {
                $this->statusMessage = 'No image available at the moment.';
            }
        } catch (\Throwable $e) {
            Log::error('Failed to load dog image', ['exception' => $e]);
            $this->dog = null;
            $this->statusMessage = 'Unable to load image right now.';
        }
    }

    public function refreshDogs(): void
    {
        Cache::forget('dog_gallery_image');
        $this->loadDog();
    }
}
