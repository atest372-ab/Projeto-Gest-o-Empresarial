<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { FileText, Plus, ArrowRight } from 'lucide-vue-next';

defineProps({
  proposals: Array
});
</script>

<template>
  <Head title="Propostas Comerciais" />

  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Propostas Comerciais</h1>
          <p class="text-sm text-slate-500 mt-1">Gere, envia e converte orçamentos e propostas em encomendas.</p>
        </div>
        <Link href="/proposals/create" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm flex items-center transition-colors">
          <Plus class="h-4 w-4 mr-2" /> Nova Proposta
        </Link>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div v-if="proposals.length === 0" class="p-12 text-center">
          <div class="bg-slate-50 p-4 rounded-full w-14 h-14 flex items-center justify-center mx-auto text-slate-400 mb-4 border border-slate-100">
            <FileText class="h-6 w-6" />
          </div>
          <h3 class="font-semibold text-slate-700">Nenhuma proposta registada</h3>
          <p class="text-sm text-slate-400 max-w-sm mx-auto mt-1">Cria a tua primeira proposta comercial clicando no botão acima.</p>
        </div>

        <table v-else class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Número</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Cliente</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Data</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Total</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Estado</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-for="proposal in proposals" :key="proposal.id">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">{{ proposal.number }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">{{ proposal.entity?.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ proposal.date }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">{{ proposal.total_amount }} €</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                  {{ proposal.status }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>