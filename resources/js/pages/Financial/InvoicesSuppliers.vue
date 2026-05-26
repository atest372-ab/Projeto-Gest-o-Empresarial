<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { FileText, Upload } from 'lucide-vue-next';
</script>

<template>
  <Head title="Faturas Fornecedores" />

  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Faturas de Fornecedores</h1>
          <p class="text-sm text-slate-500 mt-1">Registo, conferência e arquivo digital de faturas de compra.</p>
        </div>
        <button class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm flex items-center transition-colors">
          <Upload class="h-4 w-4 mr-2" /> Importar Fatura
        </button>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-12 text-center">
          <div class="bg-slate-50 p-4 rounded-full w-14 h-14 flex items-center justify-center mx-auto text-slate-400 mb-4 border border-slate-100">
            <FileText class="h-6 w-6" />
          </div>
          <h3 class="font-semibold text-slate-700">Nenhuma fatura processada hoje</h3>
          <p class="text-sm text-slate-400 max-w-sm mx-auto mt-1">As faturas submetidas ou integradas via SAF-T vão aparecer listadas nesta tabela.</p>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>