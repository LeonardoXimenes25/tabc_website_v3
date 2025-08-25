<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fellowship extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'author_id',
        'fellowship_type_id',
        'theme',
        'bible_verse',
        'preacher_id',
        'mc_id',
        'musician_id',
        'start_time',   // tambah jika sudah ada kolom
        'end_time',     // tambah jika sudah ada kolom
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    // Relasi ke tipe kultu
    public function type()
    {
        return $this->belongsTo(\App\Models\FellowshipType::class, 'fellowship_type_id');
    }

    // Relasi ke worship role untuk preacher
    public function preacher()
    {
        return $this->belongsTo(\App\Models\User::class, 'preacher_id');
    }

    // Relasi ke worship role untuk mc
    public function mc()
    {
        return $this->belongsTo(\App\Models\User::class, 'mc_id');
    }

    // Relasi ke worship role untuk musician
    public function musician()
    {
        return $this->belongsTo(\App\Models\User::class, 'musician_id');
    }
}
