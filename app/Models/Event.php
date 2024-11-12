<?php

namespace App\Models;

use App\Providers\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;


class Event extends Model
{
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'events';
    protected $primaryKey = 'id';
    public $incrementing = false; // Menggunakan UUID sebagai primary key
    protected $keyType = 'string';

    protected $fillable = [
        'sport_organizer_id',
        'event_host',
        'event_name',
        'date_of_event',
        'start_time',
        'end_time',
        'max_participants', // number of participants
        'fee',
        'sport_type',
        'latitude',
        'longitude',
        'description',
        'event_photo',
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
    
    // Relasi ke SportOrganizer
    public function organizer()
    {
        return $this->belongsTo(SportOrganizer::class, 'sport_organizer_id', 'id');
    }

    // Relasi ke EventParticipant
    public function participants()
    {
        return $this->hasMany(EventParticipant::class, 'event_id', 'id');
    }
}
