<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class SportEnthusiast extends Model
{
    use HasFactory, Notifiable;

    public $incrementing = false;
    protected $keyType = 'string';
    // protected $with = ['event', 'user'];
    
    protected $fillable = [
        'user_id',
        'fullname',
        'phone',
        'date_birth',
        'gender',
        'address',
        'preferred_sport',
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsToMany(Event::class, 'event_participants', 'sport_enthusiast_id', 'event_id')
                    ->withPivot('status', 'joined_at')
                    ->withTimestamps();
    } 
}
