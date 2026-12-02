<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiftTodo extends Model
{
    protected $table = 'sift_todos';

    protected $fillable = ['task', 'why_now', 'reversible', 'confidence'];

    protected $casts = ['reversible' => 'boolean'];
}
