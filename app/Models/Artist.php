<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'slug'];

    // Relasi ke songs (many-to-many)
    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'artist_song');
    }

    // Auto generate code dan slug
    protected static function booted(): void
    {
        static::creating(function (Artist $artist) {
            if (blank($artist->code)) {
                $latestCode = self::max('code');
                $number = $latestCode ? (int) substr($latestCode, 3) + 1 : 1;
                $artist->code = 'KAN' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }

            if (blank($artist->slug)) {
                $artist->slug = Str::slug($artist->name);
            }
        });
    }

    // Biar bisa pakai route model binding berdasarkan slug
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
