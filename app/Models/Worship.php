<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Worship extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'author_id',
        'worship_type_id',
        'theme',
        'bible_verse',
        'preacher_id',
        'liturgist_id',
        'singer_id',
        'musician_id',
        'greeter_id',
        'collector_id',
        'offering_prayer_id',
        'lcd_operator_id',
        'start_time',   // tambah jika sudah ada kolom
        'end_time', 
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /* ===========================
     |  RELATIONS
     |===========================*/

    /** User yang membuat / input data ibadah. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Tipe ibadah (Sunday Service, Natal, dsb.) */
    public function type(): BelongsTo
    {
        return $this->belongsTo(WorshipType::class, 'worship_type_id');
    }

    /** Petugas Ibadah */
    public function preacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'preacher_id');
    }

    public function liturgist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liturgist_id');
    }

    public function singer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'singer_id');
    }

    public function musician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musician_id');
    }

    public function greeter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'greeter_id');
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function offeringPrayer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offering_prayer_id');
    }

    public function lcdOperator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lcd_operator_id');
    }
}
