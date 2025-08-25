<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SongComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'song_id',
        'author_id',
        'body',
        'parent_id'
    ];

     // Auto load relasi untuk efisiensi query
    protected $with = ['replies'];


    /**
     * Relasi ke artikel
     */
    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class, 'song_id');
    }

    /**
     * Relasi ke pengguna yang memberikan komentar
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Relasi ke komentar induk
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(SongComment::class, 'parent_id');
    }

    /**
     * Relasi ke balasan komentar ini
     */
    public function replies()
    {
        return $this->hasMany(SongComment::class, 'parent_id')->orderBy('created_at');
    }

}
