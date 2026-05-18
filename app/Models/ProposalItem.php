<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalItem extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos.
     */
    protected $fillable = [
        'proposal_id',
        'product_id',
        'quantity',
        'unit_price',
        'tax_percent',
    ];

    /**
     * Relação: Uma linha da proposta pertence a uma Proposta pai.
     */
    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    /**
     * Relação: Uma linha da proposta refere-se a um Produto específico.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}