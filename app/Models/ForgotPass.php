<?php

namespace App\Models;

use App\Providers\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class ForgotPass extends Model
{
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'forgot_pass';
    protected $primaryKey = 'id';
    public $incrementing = false; // Menggunakan UUID sebagai primary key
    protected $keyType = 'string';


    protected $fillable = [
        'email',
        'code',
        'timeout',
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
}
