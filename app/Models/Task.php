<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Only these columns may be filled by create() or update()
    protected $fillable = ['title', 'description', 'is_done'];
}