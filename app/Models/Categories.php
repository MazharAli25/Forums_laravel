<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    public function threads()
    {
        return $this->hasMany(Thread::class, 'thread_category_id', 'cats_id');
    }
}
