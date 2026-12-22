<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'started_at',
        'finished_at',
        'total_fetched',
        'total_inserted',
        'total_updated',
        'error_message',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'total_fetched' => 'integer',
        'total_inserted' => 'integer',
        'total_updated' => 'integer',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
