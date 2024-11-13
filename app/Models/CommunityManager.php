<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CommunityManager extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    // protected $with = ['user'];

    protected $fillable = [
        'user_id',
        'phone',
        'organizer_name',
        'gender',
        'date_birth',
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
}
