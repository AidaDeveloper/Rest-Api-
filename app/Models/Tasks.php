<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
    protected $table = 'tasks'; // можно явно указать, но не обязательно

    protected $fillable = [
        'title',
        'description',
        'status',
    ];
}
