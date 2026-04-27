<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'pet_name',
        'tutor_name',
        'checkin_date',
        'checkout_date',
    ];

    protected $casts = [
        'checkin_date' => 'date',
        'checkout_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
