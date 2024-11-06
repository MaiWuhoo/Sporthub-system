<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Models\SportOrganizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'email',
        'password',
        'role',
        'avatar',
        'cover_profile',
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
        return $this->hasOne(SportEnthusiast::class, 'user_id', 'id');
    }
}
