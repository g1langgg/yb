<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'house',
        'role',
        'quote',
        'stat_label',
        'stat_value',
        'core_skill',
        'photo',
    ];
}
