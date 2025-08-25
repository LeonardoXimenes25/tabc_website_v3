<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StructureMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'position_id',
        'start_date',
        'end_date',
        'status',
        'photos',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }
}
