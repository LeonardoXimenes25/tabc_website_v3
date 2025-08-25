<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinancialReport extends Model
{
    protected $fillable = [
        'description',
        'start_date',
        'end_date',
        'status',
        'published_at',
        'author_id',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }


    public function events(): HasMany
    {
        return $this->hasMany(FinancialEvent::class);
    }

    public function calculateSummary(): float
    {
        return $this->events
            ->flatMap(fn ($event) => $event->offerings)
            ->sum('amount');
    }

}
