<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Models\SportOrganizer;
use App\Providers\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    public $incrementing = false;
    protected $keyType = 'string';

    // protected $with = ['sportOrganizer', 'communityManager', 'sportEnthusiast'];

    protected $fillable = [
        'email',
        'password',
        'role',
        'avatar',
        'cover_profile',
        'verify',
        'provider',
        'provider_token'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
    // protected function casts(): array
    // {
    //     return [
    //         'email_verified_at' => 'datetime',
    //         'password' => 'hashed',
    //     ];
    // }

    public function sportOrganizer()
    {
        return $this->hasOne(SportOrganizer::class);
    }

    public function communityManager()
    {
        return $this->hasOne(CommunityManager::class);
    }

    public function sportEnthusiast()
    {
        return $this->hasOne(SportEnthusiast::class);
    }
}
