<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpaAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id', 'service_type', 'date', 'time', 'status'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
