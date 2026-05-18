<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 
        'entity_id', 
        'date', 
        'expiry_date', 
        'total_amount', 
        'status'
    ];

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