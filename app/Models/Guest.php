<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $table = 'guests';
    protected $primaryKey = 'guest_id';

    protected $fillable = [
        'user_id', 'guest_name', 'id_card_number', 'phone_number',
        'purpose', 'arrival_date', 'departure_date', 'id_photo_path',
        'approval_token', 'status', 'gate_checked_in',
    ];

    protected $casts = [
        'arrival_date' => 'datetime',
        'departure_date' => 'datetime',
        'gate_checked_in' => 'boolean',
    ];

    public function resident()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(NotificationLog::class, 'guest_id', 'guest_id');
    }
}