<?php

namespace App\Models;

use App\Providers\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class EventParticipant extends Model
{
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'event_participants';
    protected $primaryKey = 'id';
    public $incrementing = false; // Menggunakan UUID sebagai primary key
    protected $keyType = 'string';
    // protected $with = ['event', 'sportEnthusiast'];

    protected $fillable = [
        'event_id',
        'sport_enthusiast_id',
        'joined_at',
        // 'status',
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

    // Relasi ke tabel events
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    // Relasi ke tabel sport_enthusiasts
    public function sportEnthusiast()
    {
        return $this->belongsTo(SportEnthusiast::class, 'sport_enthusiast_id', 'id');
    }
}
