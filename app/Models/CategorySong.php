<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorySong extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'slug', 'name'];

    // Relasi ke Song (1 category punya banyak lagu)
    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'categorysong_id');
    }

    // Boot method untuk generate kode dan slug otomatis
    protected static function booted(): void
    {
        static::creating(function (CategorySong $category) {
            // Generate kode otomatis kalau kosong
            if (blank($category->code)) {
                $latestCode = self::max('code');

                if ($latestCode) {
                    // Ambil angka dari kode terakhir, misal MUS005 => 5
                    $number = (int) substr($latestCode, 3);
                    $number++;
                } else {
                    $number = 1;
                }

                // Format MUS + 3 digit angka, misal MUS001
                $category->code = 'MUS' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }

            // Generate slug dari name kalau kosong
            if (blank($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Method untuk mendapatkan warna badge berdasarkan kode kategori
    public function getCategoryColor(): string
    {
        return match ($this->code) {
            'MUS001' => 'bg-primary',
            'MUS002' => 'bg-warning',
            'MUS003' => 'bg-dark',
            default => 'bg-secondary',
        };
    }

    // Nonaktifkan timestamps jika tabel tidak ada created_at/updated_at
    public $timestamps = false;
}
