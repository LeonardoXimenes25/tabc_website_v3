<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'author_id',
        'slug', 
        'categorysong_id', 
        'year',
        'body', 
        'image_cover', 
        'youtube_embed', 
        'status', 
        'published_at'
    ];

    protected $with = ['author', 'categorysong', 'artists'];

    // Relasi ke penulis (user)
    public function author(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Relasi ke kategori lagu
    public function categorysong(): BelongsTo 
    {
        return $this->belongsTo(CategorySong::class, 'categorysong_id');
    }

    // Relasi ke komentar lagu
    public function comments(): HasMany
    {
        return $this->hasMany(SongComment::class, 'song_id');
    }

    // Relasi ke artists (many-to-many)
    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'artist_song');
    }

    // Atau sebagai accessor property: $song->lyrics
    public function getLyricsAttribute()
    {
        return $this->body;
    }

    // Auto generate slug dan published_at
    protected static function booted()
    {
        static::saving(function ($song) {
            if (empty($song->slug)) {
                $song->slug = Str::slug($song->title);
            }

            if ($song->status === 'published' && empty($song->published_at)) {
                $song->published_at = now();
            }
        });
    }

    // Biar bisa pakai route model binding berdasarkan slug
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
