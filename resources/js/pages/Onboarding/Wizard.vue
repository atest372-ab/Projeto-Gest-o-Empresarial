<template>
  <div class="min-h-screen bg-gray-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
      <h2 class="text-3xl font-extrabold text-gray-900">Configuração Inicial</h2>
      <p class="mt-2 text-sm text-gray-600">
        Vamos personalizar o workspace da empresa: <span class="font-semibold text-indigo-600">{{ tenant.name }}</span>
      </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl">
      <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        
        <div class="mb-8">
          <div class="flex items-center justify-between">
            <span :class="['text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full', currentStep >= 1 ? 'text-indigo-600 bg-indigo-200' : 'text-gray-600 bg-gray-200']">
              Passo 1: Identidade
            </span>
            <span :class="['text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full', currentStep === 2 ? 'text-indigo-600 bg-indigo-200' : 'text-gray-600 bg-gray-200']">
              Passo 2: Preferências
            </span>
          </div>
          <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200 mt-2">
            <div :style="{ width: currentStep === 1 ? '50%' : '100%' }" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500 transition-all duration-500"></div>
          </div>
        </div>

        <form @submit.prevent="submitForm">
          <div v-if="currentStep === 1" class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700">Cor Primária da Interface (Hexadecimal)</label>
              <div class="mt-1 flex items-center gap-2">
                <input type="color" v-model="form.branding.primary_color" class="h-10 w-10 border border-gray-300 rounded-md p-1 bg-white" />
                <input type="text" v-model="form.branding.primary_color" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">URL do Logótipo da Empresa</label>
              <div class="mt-1">
                <input type="url" v-model="form.branding.logo_url" placeholder="https://exemplo.com/logo.png" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
              </div>
            </div>

            <div class="flex justify-end">
              <button type="button" @click="currentStep = 2" class="w-full sm:w-auto inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Próximo Passo &rarr;
              </button>
            </div>
          </div>

          <div v-if="currentStep === 2" class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700">Idioma do Sistema</label>
              <select v-model="form.preferences.language" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="pt">Português (PT)</option>
                <option value="en">English (EN)</option>
                <option value="es">Español (ES)</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Fuso Horário</label>
              <select v-model="form.preferences.timezone" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="Europe/Lisbon">Europa/Lisboa (WET)</option>
                <option value="Europe/London">Europa/Londres (GMT)</option>
                <option value="America/Sao_Paulo">América/São Paulo (BRT)</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Moeda Padrão</label>
              <select v-model="form.preferences.currency" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="EUR">Euro (€)</option>
                <option value="USD">Dólar Americano ($)</option>
                <option value="GBP">Libra Esterlina (£)</option>
              </select>
            </div>

            <div class="flex justify-between items-center pt-2">
              <button type="button" @click="currentStep = 1" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                &larr; Voltar
              </button>
              <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50">
                {{ form.processing ? 'A guardar...' : 'Concluir Configuração' }}
              </button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
  tenant: Object
});

const currentStep = ref(1);

// Inicializa o formulário com dados existentes ou valores padrão
const form = useForm({
  branding: {
    primary_color: props.tenant.settings?.branding?.primary_color || '#4f46e5',
    logo_url: props.tenant.settings?.branding?.logo_url || '',
  },
  preferences: {
    language: props.tenant.settings?.preferences?.language || 'pt',
    timezone: props.tenant.settings?.preferences?.timezone || 'Europe/Lisbon',
    currency: props.tenant.settings?.preferences?.currency || 'EUR',
  }
});

const submitForm = () => {
  form.post(route('onboarding.wizard.save'), {
    onSuccess: () => {
      console.log('Wizard concluído e guardado com sucesso.');
    }
  });
};
</script>