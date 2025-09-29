<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'date_of_birth', 'membership_start', 'membership_end'
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function spaAppointments()
    {
        return $this->hasMany(SpaAppointment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
