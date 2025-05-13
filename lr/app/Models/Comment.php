<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'layout_request_id', 'user_id', 'comment', 'comment_type',
    ];

    protected $with = ['user'];

    public function layoutRequest()
    {
        return $this->belongsTo(LayoutRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
