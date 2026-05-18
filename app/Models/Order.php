<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['number', 'order_date', 'entity_id', 'total_value', 'status'];

    // Uma encomenda pertence a um Cliente (Entidade)
    public function client(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    // Uma encomenda tem várias linhas de artigos
    public function items(): HasMany
    {
        return $table->hasMany(OrderItem::class);
    }
}