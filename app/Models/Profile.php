<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User; 

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'full_name',
        'phone',
        'address',
        'birth_date',
        'gender',
        'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
