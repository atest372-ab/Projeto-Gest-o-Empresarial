<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'number', 'nif', 'name', 'address', 'postal_code',
        'city', 'phone', 'mobile', 'website', 'email',
        'gdpr_consent', 'observations', 'status',
    ];

    /**
     * Ocultar campos sensíveis em conversões de array/JSON.
     */
    protected $hidden = [
        'nif',
        'email',
    ];

    /**
     * Casts para garantir a segurança e integridade dos dados.
     * O cast 'encrypted' cumpre a exigência de cifragem na base de dados.
     */
    protected $casts = [
        'nif' => 'encrypted',
        'email' => 'encrypted',
        'phone' => 'encrypted',
        'mobile' => 'encrypted',
        'gdpr_consent' => 'boolean',
        'address' => 'encrypted',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function scopeClients($query) {
        return $query->whereIn('type', ['cliente', 'ambos']);
    }
    
    public function scopeProviders($query) {
        return $query->whereIn('type', ['fornecedor', 'ambos']);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}