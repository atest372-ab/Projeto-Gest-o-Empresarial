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
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Models\Tenant;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

// Rota de Teste Rápido de Onboarding do Tenant (Executa em 1 clique para testar a base de dados)
Route::get('/test-tenant-creation', function () {
    // Autentica o primeiro utilizador da DB automaticamente para o teste
    auth()->loginUsingId(1); 
    
    $user = auth()->user();

    if (!$user) {
        return response()->json(['erro' => 'Nenhum utilizador encontrado na DB. Executa os seeders primeiro.']);
    }
    
    // Simula o Self-Service Onboarding criando um Tenant atrelado a este User
    $tenant = $user->tenants()->create([
        'name' => 'Minha Empresa ' . rand(1, 100),
        'settings' => ['theme' => 'dark', 'branding_color' => '#4f46e5'],
        'plan_type' => 'free_trial',
        'trial_ends_at' => now()->addDays(14)
    ]);

    return response()->json([
        'mensagem' => 'Tenant criado com sucesso via Onboarding Automático!',
        'tenant_criado_agora' => $tenant,
        'todos_os_tenants_deste_utilizador' => $user->tenants
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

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
});

require __DIR__.'/settings.php';