<?php

namespace App\Jobs;

use App\Models\Book;
use App\Models\SyncLog;
use App\Services\OpenLibraryService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncBooksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 180;

    public function __construct(
        public string $query = 'laravel'
    ) {}

    public function handle(OpenLibraryService $service): void
    {
        $log = SyncLog::create([
            'started_at' => now(),
        ]);

        try {
            $documents = $service->search($this->query);

            $inserted = 0;
            $updated = 0;

            DB::transaction(function () use (
                $documents,
                $log,
                &$inserted,
                &$updated
            ) {
                foreach ($documents as $document) {
                    if (empty($document['key'])) {
                        continue;
                    }

                    // Mengubah /works/OL123W menjadi OL123W.
                    $externalId = basename($document['key']);

                    // Gunakan waktu perubahan dari Open Library.
                    // Jika tidak tersedia, gunakan waktu sinkronisasi.
                   $hasSourceTime = !empty($document['last_modified_i']);

			$sourceTime = $hasSourceTime
    				? Carbon::createFromTimestamp(
        				(int) $document['last_modified_i']
    			)
    			: null;

                    $book = Book::where('external_id', $externalId)
                        ->lockForUpdate()
                        ->first();

                    $data = [
                        'title' => $document['title'] ?? 'Tanpa Judul',
                        'author_name' => $document['author_name'] ?? [],
                        'first_publish_year' =>
                            $document['first_publish_year'] ?? null,
                        'synced_at' => $sourceTime ?? now(),
                        'sync_log_id' => $log->id,
                    ];

                    if (!$book) {
                        Book::create(array_merge($data, [
                            'external_id' => $externalId,
                        ]));

                        $inserted++;
                    } elseif (
   			 $hasSourceTime &&
   			 (
   			     !$book->synced_at ||
      			  $sourceTime->gt($book->synced_at)
 			   )
			) {
                        $book->update($data);
                        $updated++;
                    }
                }
            });

            $log->update([
                'finished_at' => now(),
                'total_fetched' => count($documents),
                'total_inserted' => $inserted,
                'total_updated' => $updated,
            ]);

        } catch (Throwable $e) {
            $log->update([
                'finished_at' => now(),
                'error_message' => $e->getMessage(),
            ]);

            Log::error('Book synchronization failed', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
