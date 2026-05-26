<script setup>
import { usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppSidebar from '@/components/AppSidebar.vue';
import { UserCircle, Bell, Building2 } from 'lucide-vue-next';
import FlashAlerts from '@/components/FlashAlerts.vue';

const page = usePage();

// Dados de perfil
const userName = computed(() => page.props.auth?.user?.name || 'Utilizador');
const userEmail = computed(() => page.props.auth?.user?.email || 'admin@erp.test');

// Estado reativo Multi-Tenancy partilhado pelo Inertia
const tenants = computed(() => page.props.auth?.tenants || []);
const activeTenantId = computed(() => page.props.auth?.active_tenant_id);

// 🚀 CORRIGIDO: Agora usa rigorosamente a rota /tenant/switch definida no web.php
const switchTenant = (tenantId) => {
  router.post('/tenant/switch', {
    tenant_id: tenantId
  }, {
    preserveState: false, // Força a atualização do estado global da aplicação
    preserveScroll: true
  });
};
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex">
    <AppSidebar />

    <div class="flex-1 ml-64 flex flex-col min-h-screen">
      <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-40 shadow-sm shadow-slate-100">
        <div class="text-sm font-medium text-slate-500 flex items-center space-x-2">
          <span>Consola</span>
          <span class="text-slate-300">/</span>
          <span class="text-slate-800 font-semibold capitalize">{{ page.component }}</span>
        </div>

        <div class="flex items-center space-x-4">
          <div class="relative inline-block text-left" v-if="tenants.length > 0">
            <div class="flex items-center space-x-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 focus-within:ring-2 focus-within:ring-blue-500 transition-all">
              <Building2 class="h-4 w-4 text-slate-500" />
              <select 
                :value="activeTenantId" 
                @change="switchTenant(Number($event.target.value))"
                class="bg-transparent text-xs font-bold text-slate-700 border-none focus:ring-0 cursor-pointer pr-8 py-0 focus:outline-none"
              >
                <option v-for="tenant in tenants" :key="tenant.id" :value="tenant.id">
                  {{ tenant.name }}
                </option>
              </select>
            </div>
          </div>

          <button class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-full hover:bg-slate-100">
            <Bell class="h-5 w-5" />
          </button>
          
          <div class="h-8 w-px bg-slate-200"></div>

          <div class="flex items-center space-x-3 group cursor-pointer">
            <div class="text-right">
              <p class="text-sm font-semibold text-slate-700 group-hover:text-blue-600 transition-colors">{{ userName }}</p>
              <p class="text-xs text-slate-400">{{ userEmail }}</p>
            </div>
            <div class="bg-slate-100 p-1.5 rounded-full text-slate-600 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
              <UserCircle class="h-6 w-6" />
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 p-8">
        <slot />
      </main>
    </div>

    <FlashAlerts />
  </div>
</template>