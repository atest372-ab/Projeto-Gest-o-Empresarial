<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Tenant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Relacionamento: Um utilizador pode ser dono de vários Tenants
     */
    public function tenants()
    {
        return $this->hasMany(Tenant::class, 'owner_id');
    }

    /**
     * Helper para gerir e obter o Tenant ativo em sessão
     */
    public function currentTenant()
    {
        if (!session()->has('current_tenant_id')) {
            $firstTenant = $this->tenants()->first();
            if ($firstTenant) {
                session(['current_tenant_id' => $firstTenant->id]);
            }
        }
        
        return Tenant::find(session('current_tenant_id'));
    }
}