<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayoutRequest extends Model
{
    protected $fillable = [
        'status', 'type', 'express', 'priority', 'dealer', 'order', 'customer',
        'entered_by', 'serial', 'dwg', 'closed_on', 'claimed_by',
    ];

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function claimedBy()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }
}
