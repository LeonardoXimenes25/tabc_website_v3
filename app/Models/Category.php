<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'slug', 'name'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'category_id');
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            // Generate kode otomatis kalau kosong
            if (blank($category->code)) {
                $latestCode = self::max('code');

                if ($latestCode) {
                    // Ambil angka dari kode terakhir (misal ART005 => 005)
                    $number = (int) substr($latestCode, 3);
                    $number++;
                } else {
                    $number = 1;
                }

                // Format ART + 3 digit angka, misal ART001
                $category->code = 'ART' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }

            // Generate slug dari name kalau kosong
            if (blank($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    
    public function getCategoryColor(): string
    {
        // Contoh: warna bisa disesuaikan dengan kolom 'code' atau 'name'
        return match ($this->code) {
            'ART001' => 'red',
            'ART002' => 'blue',
            'ART003' => 'green',
            default => 'gray',
        };
    }

    public $timestamps = false;
}
