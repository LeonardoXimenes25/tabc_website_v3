<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offering extends Model
{
    protected $fillable = [
        'financial_event_id',
        'name',
        'amount',
    ];

    public function financialEvent(): BelongsTo
    {
        return $this->belongsTo(FinancialEvent::class);
    }
}
