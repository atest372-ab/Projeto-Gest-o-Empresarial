<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

defineProps({
  clients: Array,
  products: Array
});

const form = useForm({
  entity_id: '',
  date: new Date().toISOString().split('T')[0],
  items: [{ product_id: '', quantity: 1 }]
});

const submit = () => {
  form.post('/proposals');
};
</script>

<template>
  <Head title="Nova Proposta" />

  <AuthenticatedLayout>
    <div class="space-y-6 max-w-4xl">
      <div class="flex items-center space-x-4">
        <Link href="/proposals" class="text-slate-500 hover:text-slate-700">
          <ArrowLeft class="h-5 w-5" />
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-slate-900">Nova Proposta Comercial</h1>
          <p class="text-sm text-slate-500 mt-0.5">Preenche os dados para gerar um novo orçamento empresarial.</p>
        </div>
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700">Cliente</label>
            <select v-model="form.entity_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
              <option value="">Selecione um cliente...</option>
              <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Data de Emissão</label>
            <input type="date" v-model="form.date" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" />
          </div>
        </div>

        <div class="flex justify-end space-x-3 border-t border-slate-100 pt-4">
          <Link href="/proposals" class="px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 rounded-lg border border-slate-200">Cancelar</Link>
          <button type="submit" :disabled="form.processing" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center">
            <Save class="h-4 w-4 mr-2" /> Gravar Proposta
          </button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>