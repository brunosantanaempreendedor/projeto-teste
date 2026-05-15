<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_profissional_id',
        'user_requested_id',
        'user_request_id',
        'reason',
        'date',
        'time',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            if (empty($data->uuid)) {
                $data->uuid = (string) Str::uuid();
            }
        });
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'user_profissional_id', 'uuid');
    }

    public function requested()
    {
        return $this->belongsTo(User::class, 'user_requested_id', 'uuid');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'user_request_id', 'uuid');
    }
}
