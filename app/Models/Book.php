<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'external_id',
        'title',
        'author_name',
        'first_publish_year',
        'synced_at',
        'sync_log_id',
    ];

    protected $casts = [
        'author_name' => 'array',
        'first_publish_year' => 'integer',
        'synced_at' => 'datetime',
    ];

    public function syncLog()
    {
        return $this->belongsTo(SyncLog::class);
    }
}
