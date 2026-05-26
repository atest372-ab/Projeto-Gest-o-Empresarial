<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', // Adicionado para permitir o isolamento multi-tenant
        'reference',
        'name',
        'description',
        'price',
        'tax',
        'image',
        'status',
    ];
}