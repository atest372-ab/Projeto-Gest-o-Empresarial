<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nif',
        'address',
        'postal_code',
        'city',
        'logo',
        'email',
    ];

    protected $casts = [
        'nif' => 'encrypted',
        'email' => 'encrypted',
    ];
}