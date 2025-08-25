<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialEvent extends Model
{
    protected $fillable = [
        'financial_report_id',
        'date',
        'attendance',
        'worship_type_id',
        'fellowship_type_id',
    ];

    public function financialReport(): BelongsTo
    {
        return $this->belongsTo(FinancialReport::class);
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(Offering::class);
    }

    public function worshipType(): BelongsTo
    {
        return $this->belongsTo(WorshipType::class);
    }

    public function fellowshipType(): BelongsTo
    {
        return $this->belongsTo(FellowshipType::class);
    }

    

}
