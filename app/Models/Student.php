<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'national_id', 'stage', 'grade', 'division',
        'phone', 'whatsapp', 'active'
    ];

    protected $casts = [
        'grade' => 'integer',
        'division' => 'integer',
        'active' => 'boolean'
    ];
}
