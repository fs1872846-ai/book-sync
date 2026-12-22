<?php

namespace App\Http\Controllers;

use App\Jobs\SyncBooksJob;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function sync(Request $request)
    {
        $validated = $request->validate([
            'query' => 'nullable|string|max:100',
        ]);

        $query = $validated['query'] ?? 'laravel';

        SyncBooksJob::dispatchSync($query);

        return response()->json([
            'success' => true,
            'message' => 'Sinkronisasi buku berhasil dijalankan.',
            'query' => $query,
        ]);
    }
}
