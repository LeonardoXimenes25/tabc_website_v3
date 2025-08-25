<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code'];

    public function members()
    {
        return $this->hasMany(StructureMember::class);
    }

    public function activeMember()
    {
        return $this->hasOne(StructureMember::class)->where('status', 'active');
    }
}
