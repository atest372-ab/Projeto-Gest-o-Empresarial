<?php

namespace App\Models;

use Dom\Entity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    /**
     * Os atributos que podem ser atribuídos em massa.
     * * @var array<int, string>
     */
    protected $fillable = [
        'entity_id',
        'name',
        'role',
        'email',
        'phone',
    ];

    /**
     * Obtém a entidade (Cliente/Fornecedor) à qual o contacto pertence.
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }
}