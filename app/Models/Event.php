<?php

namespace App\Models;

use App\Providers\Traits\HasRoles;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;


class Event extends Model
{
    use HasFactory, HasRoles, Notifiable;

    // protected $table = 'events';
    protected $primaryKey = 'id';
    public $incrementing = false; // Menggunakan UUID sebagai primary key
    protected $keyType = 'string';

    // protected $with = ['organizer', 'participants'];
    
    protected $fillable = [
        'sport_organizer_id',
        'event_host',
        'event_name',
        'date_of_event',
        'start_time',
        'end_time',
        'max_participants',
        'fee',
        'sport_type',
        'address',
        'latitude',
        'longitude',
        'description',
        'event_photo',
        'event_verify',
        'is_delete',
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

    public function organizer()
    {
        return $this->belongsTo(SportOrganizer::class, 'sport_organizer_id', 'id');
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class, 'event_id', 'id');
    }

    // public function getFormattedDateAttribute()
    // {
    //     return Carbon::parse($this->data_of_event)->format('F d, Y');
    // }

}
