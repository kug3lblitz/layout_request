<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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
    
    /**
     * Check if the current user can view this request
     * 
     * @param bool $showDrafts Whether to show draft requests
     * @return bool
     */
    public function canView(bool $showDrafts = false): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }
        
        // If it's not a draft, anyone can see it
        if (!$this->is_draft) {
            return true;
        }
        
        // If showing drafts is turned off, don't show draft requests
        if (!$showDrafts) {
            return false;
        }
        
        // Managers and admins can see all drafts
        if ($user->isManager()) {
            return true;
        }
        
        // Creator and assigned user can see their drafts
        return $user->id == $this->entered_by || $user->id == $this->claimed_by;
    }
    
    /**
     * Override the boot method to set the entered_by to the current user if not set
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($request) {
            if (empty($request->entered_by) && Auth::check()) {
                $request->entered_by = Auth::id();
            }
        });
    }
}