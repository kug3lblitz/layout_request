<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayoutRequest extends Model
{
    protected $fillable = [
        'status', 'is_draft', 'type', 'express', 'priority', 'dealer', 'order', 'order_number', 'customer',
        'entered_by', 'serial', 'dwg', 'closed_on', 'claimed_by', 'closing_comment',
        'notification_emails', 'completed_drawing', 'description', 'pool_shape',
        'width_feet', 'width_inches', 'length_feet', 'length_inches',
        'shallow_depth_feet', 'shallow_depth_inches', 'deep_depth_feet', 'deep_depth_inches',
        'panel_line', 'dig_type', 'corners', 'corner_size', 'coping', 'deck_support', 'deck_support_quantity', 
        'auto_cover', 'steps', 'benches', 'tanning_ledge', 'tanning_ledge_primary_location', 
        'tanning_ledge_secondary_location', 'skimmers', 'inlets', 'lights', 'ladders', 'layout_type', 'express_kit',
    ];

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'layout_request_id');
    }

    public function claimedBy()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }
}
