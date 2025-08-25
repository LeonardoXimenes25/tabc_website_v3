<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorshipRole extends Model
{
    protected $fillable = ['code', 'name'];

    public function users()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'user_worship_role',
            'worship_role_id',  // pivot kolom yg refer ke worship_roles
            'author_id'         // pivot kolom yg refer ke users
        )->withTimestamps();
    }
}
