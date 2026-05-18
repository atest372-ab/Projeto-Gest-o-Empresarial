<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { 
  LayoutDashboard, Users, Truck, Package, FileText, 
  Building2, ShieldCheck, Calendar, ShoppingCart, 
  TrendingUp, Wallet, ShieldAlert, FolderLock, UserCheck
} from 'lucide-vue-next';

const page = usePage();

const isActive = (url) => {
  return computed(() => page.url.startsWith(url));
};
</script>

<template>
  <aside class="fixed left-0 top-0 h-screen w-64 bg-slate-900 text-slate-300 p-4 shadow-xl z-50 flex flex-col justify-between border-r border-slate-800 overflow-y-auto custom-scrollbar">
    <div>
      <div class="mb-6 px-3 py-2 flex items-center space-x-2">
        <div class="bg-blue-600 p-2 rounded-lg text-white shadow-md shadow-blue-500/20">
          <Building2 class="h-6 w-6" />
        </div>
        <span class="font-bold text-xl text-white tracking-tight">ERP Business</span>
      </div>

      <nav class="space-y-5">
        
        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Painel Executivo</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/dashboard" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/dashboard').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <LayoutDashboard class="mr-3 h-4 w-4" /> Dashboard
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Entidades & Contactos</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/entities/cliente" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/entities/cliente').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Users class="mr-3 h-4 w-4" /> Clientes
            </Link>
            <Link href="/entities/fornecedor" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/entities/fornecedor').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Truck class="mr-3 h-4 w-4" /> Fornecedores
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Ciclo Comercial</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/products" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/products').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Package class="mr-3 h-4 w-4" /> Artigos / Catálogo
            </Link>
            
            <a href="/proposals" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', page.url.startsWith('/proposals') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <TrendingUp class="mr-3 h-4 w-4" /> Propostas Comerciais
            </a>

            <Link href="/orders/clientes" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/orders/clientes').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <ShoppingCart class="mr-3 h-4 w-4" /> Encomendas Clientes
            </Link>
            <Link href="/orders/fornecedores" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/orders/fornecedores').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <ShoppingCart class="mr-3 h-4 w-4" /> Encomendas Fornecedores
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Operações</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/calendar" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/calendar').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Calendar class="mr-3 h-4 w-4" /> Calendário de Atividades
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Financeiro & Auditoria</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/financial/accounts" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/financial/accounts').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <Wallet class="mr-3 h-4 w-4" /> Contas Bancárias
            </Link>
            <Link href="/financial/invoices-suppliers" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/financial/invoices-suppliers').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <FileText class="mr-3 h-4 w-4" /> Faturas Fornecedores
            </Link>
            <Link href="/audit/logs" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/audit/logs').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <ShieldAlert class="mr-3 h-4 w-4" /> Logs de Segurança
            </Link>
          </div>
        </div>

        <div>
          <p class="px-3 py-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Configurações & ACL</p>
          <div class="mt-1.5 space-y-0.5">
            <Link href="/admin/users" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/admin/users').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
              <UserCheck class="mr-3 h-4 w-4" /> Utilizadores & Permissões
            </Link>
            <Link href="/settings/company" :class="['flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all', isActive('/settings/company').value ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white']">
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