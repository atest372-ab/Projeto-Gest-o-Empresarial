<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela Principal de Encomendas
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // Ex: ENC-2026-0001
            $table->foreignId('entity_id')->constrained('entities')->onDelete('restrict'); // Cliente ou Fornecedor
            $table->enum('type', ['cliente', 'fornecedor']);
            $table->enum('status', ['rascunho', 'pendente', 'processada', 'concluida', 'cancelada'])->default('rascunho');
            $table->date('issue_date');
            $table->date('delivery_date')->nullable();
            $table->decimal('subtotal', 15, 4)->default(0);
            $table->decimal('tax_amount', 15, 4)->default(0);
            $table->decimal('total_amount', 15, 4)->default(0);
            $table->text('observations')->nullable();
            $table->timestamps();
        });

        // Linhas de Artigos da Encomenda (Relação 1:N)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->decimal('quantity', 12, 4);
            $table->decimal('price_at_time', 15, 4); // Preservação histórica do preço do catálogo
            $table->decimal('tax_rate', 5, 2); // Preservação da taxa de IVA aplicada
            $table->decimal('total', 15, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};