<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 
        'entity_id', 
        'date', 
        'expiry_date', 
        'total_amount', 
        'status',
        'tenant_id' // Adicionado para proteção Multi-Tenancy
    ];

    // Relacionamento com a Empresa/Tenant ativa
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Relacionamento com o Cliente (Entity)
    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    // Relacionamento com os itens da proposta
    public function items()
    {
        return $this->hasMany(ProposalItem::class);
    }
}