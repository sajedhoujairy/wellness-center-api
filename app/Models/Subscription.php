<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id', 'type', 'start_date', 'end_date', 'status'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
