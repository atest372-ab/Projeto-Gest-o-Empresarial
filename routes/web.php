<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\SupplierInvoiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TenantSwitchController;        
use App\Http\Controllers\OnboardingController; // Importação do Novo Controlador do Módulo 2
use App\Http\Controllers\BillingController; // Importação do Novo Controlador do Módulo 3
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str; // Importação adicionada para resolver o erro P1009
use Laravel\Fortify\Features;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

// Rota de Teste Rápido de Onboarding do Tenant (Executa em 1 clique para testar a base de dados)
Route::get('/test-tenant-creation', function () {
    Auth::loginUsingId(1);
    
    /** @var \App\Models\User|null $user */
    $user = Auth::user(); // Cast adicionado para resolver o erro P1013

    if (!$user) {
        return response()->json(['erro' => 'Nenhum utilizador encontrado na DB. Executa os seeders primeiro.']);
    }
    
    $randomName = 'Minha Empresa ' . rand(1, 100);
    
    $tenant = Tenant::create([
        'name' => $randomName,
        'slug' => Str::slug($randomName),
        'settings' => json_encode(['theme' => 'dark', 'branding_color' => '#4f46e5']),
        'plan_type' => 'free_trial',
        'trial_ends_at' => now()->addDays(14)
    ]);

    $user->update(['tenant_id' => $tenant->id]);

    return response()->json([
        'mensagem' => 'Tenant criado com sucesso via Onboarding Automático!',
        'tenant_criado_agora' => $tenant,
        'user_atualizado' => $user
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Controladores de Alternância e Onboarding da Fase Multi-Tenancy (Opção 2)
    Route::post('/tenant/switch', [TenantSwitchController::class, 'switch'])->name('tenant.switch');
    Route::post('/tenant/store', [TenantSwitchController::class, 'store'])->name('tenant.store');

    // 1. Rota de Criação
    Route::get('/entities/create', [EntityController::class, 'create'])->name('entities.create');
    Route::post('/entities', [EntityController::class, 'store'])->name('entities.store');

    // 2. Rota de Edição e Atualização
    Route::get('/entities/{type}/{id}/edit', [EntityController::class, 'edit'])->name('entities.edit')->where('type', 'cliente|fornecedor');
    Route::put('/entities/{id}', [EntityController::class, 'update'])->name('entities.update');

    // 3. Rotas de Listagem e Visualização
    Route::get('/entities/{type}', [EntityController::class, 'index'])->name('entities.index')->where('type', 'cliente|fornecedor');
    Route::get('/entities/{type}/{id}', [EntityController::class, 'show'])->name('entities.show');

    // 4. Rota de Contactos
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // 5. Rota de Produtos
    Route::resource('products', ProductController::class);

    // 6. Rota de Configuração da Empresa
    Route::get('/settings/company', [CompanyController::class, 'edit'])->name('company.edit');
    Route::post('/settings/company', [CompanyController::class, 'update'])->name('company.update');

    // 7. Rota de Propostas
    Route::resource('proposals', ProposalController::class);
    Route::post('/proposals/{proposal}/convert', [OrderController::class, 'convertFromProposal'])->name('proposals.convert');

    // 8. Rota de Contas Bancárias
    Route::get('/financial/accounts', [BankAccountController::class, 'index'])->name('bank-accounts.index');

    // 9. Rota de Faturas Fornecedores
    Route::get('/financial/invoices-suppliers', [SupplierInvoiceController::class, 'index'])->name('supplier-invoices.index');

    // 10. Rota de Utilizadores e Permissões
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');

    // 11. Rota de Logs de Segurança (Auditoria)
    Route::get('/audit/logs', [AuditLogController::class, 'index'])->name('audit.logs');

    // 12. Rota Unificada de Encomendas (Clientes / Fornecedores)
    Route::get('/orders/{type}', [OrderController::class, 'index'])->name('orders.index')->where('type', 'clientes|fornecedores');

    // 13. Rota do Calendário de Atividades
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');

    // 14. Wizard de Onboarding do Tenant (Módulo 2 - Configuração Inicial Passo-a-Passo)
    Route::get('/onboarding/wizard', [OnboardingController::class, 'index'])->name('onboarding.wizard');
    Route::post('/onboarding/wizard/save', [OnboardingController::class, 'save'])->name('onboarding.wizard.save');

    // 15. Gestão de Subscrições e Dashboard de Consumo (Módulo 3)
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/upgrade', [BillingController::class, 'upgrade'])->name('billing.upgrade');
    Route::post('/billing/downgrade', [BillingController::class, 'downgrade'])->name('billing.downgrade');
});

require __DIR__.'/settings.php';