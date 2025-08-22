<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    public $fillable = [
        'content',
        'thread_id',
        'comment_user_id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'comment_user_id', 'id');
    }
}
