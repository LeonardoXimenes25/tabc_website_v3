<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Songs;
use App\Models\Position;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function articles(): HasMany {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function songs(): HasMany {
        return $this->hasMany(Song::class, 'author_id');
    }

    public function articlecomment(): HasMany {
        return $this->hasMany(ArticleComment::class, 'author_id');
    }

    public function gallery(): HasMany {
        return $this->hasMany(Gallery::class, 'author_id');
    }

    public function incomingmail(): HasMany {
        return $this->hasMany(IncomingMail::class, 'author_id');
    }

    public function outcomingmail(): HasMany {
        return $this->hasMany(OutcomingMail::class, 'author_id');
    }

    public function worships(): HasMany {
        return $this->hasMany(worship::class, 'author_id');
    }

    public function fellowships(): HasMany {
        return $this->hasMany(fellowship::class, 'author_id');
    }

    public function transactions()
    {
    return $this->hasMany(Transaction::class, 'author_id');
    }

    public function financialReports()
    {
        return $this->hasMany(FinancialReport::class, 'author_id');
    }

    public function approvedFinancialReports()
    {
        return $this->hasMany(FinancialReport::class, 'approved_by');
    }

   public function structureMember()
{
    return $this->hasOne(StructureMember::class, 'author_id')->where('status', 'active');
}


    public function positions()
    {
        return $this->hasManyThrough(Position::class, StructureMember::class, 'author_id', 'id', 'id', 'position_id');
    }

    public function getNameAttribute(): string
    {
        return $this->username ?? 'User';
    }

    public function worshipRoles()
    {
        return $this->belongsToMany(
            \App\Models\WorshipRole::class,
            'user_worship_role',
            'author_id',
            'worship_role_id'
        )->withTimestamps();
    }

    public function profile()
{
    return $this->hasOne(Profile::class, 'author_id');
}


}