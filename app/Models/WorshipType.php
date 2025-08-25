<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorshipType extends Model
{
    protected $fillable = ['name', 'code'];

    public function financialReports()
    {
        return $this->hasMany(FinancialReport::class);
    }

}
