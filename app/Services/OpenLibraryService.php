<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class OpenLibraryService
{
    public function search(string $query): array
    {
        $url = 'https://openlibrary.org/search.json';

        $maxAttempts = 4;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $response = Http::timeout(30)
                ->acceptJson()
                ->get($url, [
                    'q' => $query,
                    'limit' => 100,
                ]);

            if ($response->status() === 429) {
                if ($attempt === $maxAttempts) {
                    throw new Exception(
                        'Open Library API membatasi permintaan (HTTP 429).'
                    );
                }

                sleep(2 ** $attempt);
                continue;
            }

            $response->throw();

            return $response->json('docs', []);
        }

        return [];
    }
}