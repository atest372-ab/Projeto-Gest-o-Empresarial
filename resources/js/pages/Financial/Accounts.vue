<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Wallet, Plus } from 'lucide-vue-next';
</script>

<template>
  <Head title="Contas Bancárias" />

  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Contas Bancárias</h1>
          <p class="text-sm text-slate-500 mt-1">Gestão de fluxos de caixa e saldos das contas da empresa.</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm flex items-center transition-colors">
          <Plus class="h-4 w-4 mr-2" /> Nova Conta
        </button>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <div class="bg-blue-50 p-3 rounded-lg text-blue-600">
            <Wallet class="h-6 w-6" />
          </div>
          <div>
            <h3 class="font-semibold text-slate-800">Conta Corrente Principal</h3>
            <p class="text-xs text-slate-400">IBAN: PT50 0033 0000 1234 5678 9012 3</p>
          </div>
        </div>
        <div class="text-right">
          <span class="text-sm text-slate-400">Saldo Disponível</span>
          <p class="text-xl font-bold text-slate-900">24.500,00 €</p>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>