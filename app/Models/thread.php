<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class thread extends Model
{

    protected $table = 'threads';

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'thread_category_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    
    public function category()
    {
        return $this->belongsTo(Categories::class, 'thread_category_id', 'cats_id');
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class, 'thread_id', 'id');
    }
}
