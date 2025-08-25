<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author_id',
        'slug',
        'body',
        'image_url',
        'status',
        'published_at',
        'category_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Otomatis load relasi author dan category agar tidak N+1 problem
    protected $with = ['author', 'category'];

    /**
     * Relasi ke penulis artikel
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Relasi ke kategori artikel
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi ke komentar artikel (jika pakai fitur komentar)
     */
    public function comments(): HasMany
    {
        return $this->hasMany(ArticleComment::class, 'article_id');
    }

    /**
     * Boot method untuk event model
     * 
     * Auto-generate slug jika kosong,
     * dan set published_at jika status published tapi published_at kosong
     */
    protected static function booted()
    {
        static::saving(function ($post) {
            // Generate slug otomatis jika kosong
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }

            // Set published_at otomatis kalau status published tapi tanggal publish belum ada
            if ($post->status === 'published' && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }
}
