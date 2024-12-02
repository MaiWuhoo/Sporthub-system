<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class SportOrganizer extends Model
{
    use HasFactory, Notifiable;

    public $incrementing = false;
    protected $keyType = 'string';
    // protected $with = ['event', 'user'];

    protected $fillable = [
        'user_id',
        'company_name',
        'company_phone',
        'company_ssm',
        'company_logo',
        'company_address',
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

    // Relasi ke tabel events
    public function event()
    {
        return $this->hasMany(Event::class);
    }
    
}
