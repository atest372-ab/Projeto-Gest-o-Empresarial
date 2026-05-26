<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', // Permitir a gravação do isolamento de organização
        'name',
        'nif',
        'email',
        'phone',
        'address',
        'zip_code',
        'city',
        'type',
    ];

    /**
     * Relacionamento: Uma Entidade pertence a uma Organização (Tenant)
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}