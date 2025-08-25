<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SongLyric extends Model
{
    use HasFactory;

    protected $fillable = [
        'song_id',
        'verse_number',
        'content',
    ];

    // Relasi balik ke Song
    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class);
    }
}
