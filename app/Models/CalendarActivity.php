<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendarActivity extends Model
{
    protected $table = 'calendar_activities';

    protected $fillable = [
        'title', 'date', 'time', 'duration', 
        'share_with', 'notes', 'entity_id', 
        'calendar_type_id', 'calendar_action_id', 'user_id',
        'tenant_id' // Adicionado para proteção Multi-Tenancy
    ];

    // Relacionamento com a Empresa/Tenant ativa
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Uma atividade pertence a uma Entidade (Cliente/Fornecedor)
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }

    // Uma atividade tem um Tipo específico
    public function type(): BelongsTo
    {
        return $this->belongsTo(CalendarType::class, 'calendar_type_id');
    }

    // Uma atividade está associada a uma Ação de negócio
    public function action(): BelongsTo
    {
        return $this->belongsTo(CalendarAction::class, 'calendar_action_id');
    }

    // Dono do agendamento
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}