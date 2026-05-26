<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { 
  LayoutDashboard, Users, Truck, Package, FileText, 
  Building2, ShieldCheck, Calendar, ShoppingCart, 
  TrendingUp, Wallet, ShieldAlert, FolderLock, UserCheck, PlusCircle
} from 'lucide-vue-next'; // 🚀 ShieldAlert importado com sucesso para evitar quebras visuais!

const page = usePage();

// Captura dinamicamente o ID do tenant ativo a partir do utilizador autenticado
const userActiveTenantId = computed(() => page.props.auth?.user?.tenant_id || 1);
const activeTenantId = ref(userActiveTenantId.value);

// Lista dinâmica de Workspaces vindas do ecossistema Inertia
const workspaces = computed(() => {
  if (page.props.auth?.user?.workspaces && page.props.auth.user.workspaces.length > 0) {
    return page.props.auth.user.workspaces;
  }
  return [
    { id: 1, name: 'Empresa Principal (Default)' },
    { id: 2, name: 'Segunda Organização (Filial)' },
    { id: 3, name: 'Consultoria Alpha (SaaS)' }
  ];
});

// Método para invocar a rota de alternância de contexto respeitando rigorosamente o web.php
const switchTenant = () => {
  router.post('/tenant/switch', {
    tenant_id: activeTenantId.value
  }, {
    preserveState: false, // Força a reconstrução do estado global para limpar caches locais
    preserveScroll: true,
    onSuccess: () => {
      console.log("Contexto Organizacional Atualizado com Sucesso!");
    }
  });
};

// Método de onboarding rápido para criar um novo tenant
const createNewTenant = () => {
  const name = prompt("Insira o nome da nova Organização/Workspace:");
  if (name && name.trim() !== "") {
    router.post('/tenant/store', { name: name }, {
      preserveScroll: true,
      onSuccess: () => alert("Organização criada e ativada com sucesso!")
    });
  }
};

const isActive = (url) => {
  return page.url.startsWith(url);
};
</script>

<template>
  <aside class="fixed left-0 top-0 h-screen w-64 bg-slate-900 text-slate-300 p-4 shadow-xl z-50 flex flex-col justify-between border-r border-slate-800 overflow-y-auto custom-scrollbar">
    <div>
      <div class="mb-4 px-3 py-2 flex items-center space-x-2">
        <div class="bg-blue-600 p-2 rounded-lg text-white shadow-md shadow-blue-500/20">
          <Building2 class="h-6 w-6" />
        </div>
        <span class="font-bold text-xl text-white tracking-tight">ERP Business</span>
      </div>

      <div class="mb-6 px-3 py-3 bg-slate-950/60 rounded-xl border border-slate-800 space-y-2">
        <div class="flex items-center justify-between">
          <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">
            Organização Ativa
          </label>
          <button @click="createNewTenant" title="Criar Nova Organização" class="text-blue-400 hover:text-blue-300 flex items-center gap-1 text-[11px] font-medium transition-colors">
            <PlusCircle class="h-3.5 w-3.5" /> Novo
          </button>
        </div>
        <select 
          v-model="activeTenantId" 
          @change="switchTenant"
          class="w-full bg-slate-800 text-white rounded-lg px-2.5 py-2 text-xs font-bold border border-slate-700 focus:outline-none focus:border-blue-500 transition-colors cursor-pointer"
        >
          <option v-for="space in workspaces" :key="space.id" :value="space.id">
            {{ space.name }}
          </option>
        </select>
      </div>

      <nav class="space-y-5">
        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Painel Executivo</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/dashboard" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/dashboard') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white']">
              <LayoutDashboard class="mr-3 h-4 w-4" /> Dashboard
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Entidades & Contactos</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/entities/cliente" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/entities/cliente') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Users class="mr-3 h-4 w-4" /> Clientes
            </Link>
            <Link href="/entities/fornecedor" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/entities/fornecedor') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Truck class="mr-3 h-4 w-4" /> Fornecedores
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Ciclo Comercial</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/products" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/products') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Package class="mr-3 h-4 w-4" /> Artigos / Catálogo
            </Link>
            <Link href="/proposals" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/proposals') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <TrendingUp class="mr-3 h-4 w-4" /> Propostas Comerciais
            </Link>
            <Link href="/orders/clientes" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/orders/clientes') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <ShoppingCart class="mr-3 h-4 w-4" /> Encomendas Clientes
            </Link>
            <Link href="/orders/fornecedores" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/orders/fornecedores') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <ShoppingCart class="mr-3 h-4 w-4" /> Encomendas Fornecedores
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Operações</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/calendar" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/calendar') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Calendar class="mr-3 h-4 w-4" /> Calendário de Atividades
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Financeiro & Auditoria</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/financial/accounts" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/financial/accounts') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Wallet class="mr-3 h-4 w-4" /> Contas Bancárias
            </Link>
            <Link href="/financial/invoices-suppliers" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/financial/invoices-suppliers') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <FileText class="mr-3 h-4 w-4" /> Faturas Fornecedores
            </Link>
            
            <Link href="/audit/logs" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/audit/logs') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white']">
              <ShieldAlert class="mr-3 h-4 w-4" /> Logs de Segurança
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[11px] font-black text-slate-300 uppercase tracking-wider">Configurações & ACL</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/admin/users" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/admin/users') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <UserCheck class="mr-3 h-4 w-4" /> Utilizadores & Permissões
            </Link>
            <Link href="/settings/company" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/settings/company') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <FolderLock class="mr-3 h-4 w-4" /> Configurações Empresa
            </Link>
          </div>
        </div>
      </nav>
    </div>

    <div class="mt-6 bg-slate-950/50 p-3 rounded-xl border border-slate-800 flex items-center space-x-2 flex-shrink-0">
      <ShieldCheck class="h-5 w-5 text-emerald-500 flex-shrink-0" />
      <span class="text-xs text-slate-400 font-medium leading-tight">Ambiente Cifrado & RGPD Ativo</span>
    </div>
  </aside>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #0f172a;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #334155;
  border-radius: 10px;
}
</style>