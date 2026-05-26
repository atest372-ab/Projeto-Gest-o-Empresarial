<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ShieldAlert, User, Terminal, Globe, Monitor, Calendar } from 'lucide-vue-next';

// Recebe os logs paginados do AuditLogController
defineProps({
  logs: Object
});

// Helper para colorir as badges de ações de segurança
const getActionBadgeClass = (action) => {
  switch (action) {
    case 'CREATE': return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    case 'UPDATE': return 'bg-blue-50 text-blue-700 border-blue-200';
    case 'DELETE': return 'bg-rose-50 text-rose-700 border-rose-200';
    default: return 'bg-slate-50 text-slate-600 border-slate-200';
  }
};

// Formata a data de forma amigável para Portugal
const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString('pt-PT', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  });
};
</script>

<template>
  <Head title="Trilho de Auditoria" />

  <AuthenticatedLayout>
    <div class="space-y-6">
      
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
            <ShieldAlert class="h-6 w-6 text-slate-800" />
            Trilho de Auditoria (SIEM / Logs)
          </h1>
          <p class="text-sm text-slate-500 mt-1">
            Registo imutável de operações e acessos estruturados para conformidade de segurança e auditoria multi-tenant.
          </p>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                <th class="px-6 py-4">Utilizador</th>
                <th class="px-6 py-4">Ação</th>
                <th class="px-6 py-4">Módulo / Rota Acedida</th>
                <th class="px-6 py-4">Endereço IP</th>
                <th class="px-6 py-4">Agente / Dispositivo</th>
                <th class="px-6 py-4">Data & Hora</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-slate-50/80 transition-colors">
                
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <div class="p-1 bg-slate-100 rounded-md text-slate-500">
                      <User class="h-3.5 w-3.5" />
                    </div>
                    <div>
                      <p class="font-bold text-slate-900">{{ log.user_name || 'Anónimo' }}</p>
                      <p class="text-[10px] text-slate-400">ID: {{ log.user_id || 'N/A' }}</p>
                    </div>
                  </div>
                </td>

                <td class="px-6 py-4">
                  <span :class="['px-2 py-1 rounded-md text-[10px] font-black border uppercase tracking-wide', getActionBadgeClass(log.action)]">
                    {{ log.action }}
                  </span>
                </td>

                <td class="px-6 py-4">
                  <div class="flex items-center gap-1.5 font-mono text-slate-600 bg-slate-50 border border-slate-100 px-2 py-1 rounded max-w-xs truncate" :title="log.menu_accessed">
                    <Terminal class="h-3 w-3 text-slate-400 flex-shrink-0" />
                    <span class="truncate">/{{ log.menu_accessed }}</span>
                  </div>
                </td>

                <td class="px-6 py-4 font-mono text-slate-500">
                  <div class="flex items-center gap-1">
                    <Globe class="h-3 w-3 text-slate-400" />
                    {{ log.ip_address || '127.0.0.1' }}
                  </div>
                </td>

                <td class="px-6 py-4 text-slate-400 max-w-xs truncate" :title="log.user_agent">
                  <div class="flex items-center gap-1 text-[11px]">
                    <Monitor class="h-3 w-3 text-slate-400 flex-shrink-0" />
                    <span class="truncate">{{ log.user_agent }}</span>
                  </div>
                </td>

                <td class="px-6 py-4 text-slate-500">
                  <div class="flex items-center gap-1">
                    <Calendar class="h-3 w-3 text-slate-400" />
                    {{ formatDate(log.created_at) }}
                  </div>
                </td>

              </tr>

              <tr v-if="logs.data.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                  Nenhum evento de segurança registado até ao momento.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="logs.links && logs.links.length > 3" class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
          <p class="text-xs text-slate-500">
            A mostrar <span class="font-bold text-slate-700">{{ logs.from || 0 }}</span> a <span class="font-bold text-slate-700">{{ logs.to || 0 }}</span> de <span class="font-bold text-slate-700">{{ logs.total }}</span> registos.
          </p>
          <div class="flex items-center space-x-1">
            <template v-for="(link, key) in logs.links" :key="key">
              <div v-if="link.url === null" class="px-3 py-1.5 text-xs text-slate-400 bg-slate-100 rounded-lg border border-slate-200 cursor-not-allowed" v-html="link.label" />
              <Link v-else :href="link.url" :class="['px-3 py-1.5 text-xs rounded-lg border transition-all font-bold', link.active ? 'bg-slate-950 border-slate-950 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50']" v-html="link.label" />
            </template>
          </div>
        </div>

      </div>

    </div>
  </AuthenticatedLayout>
</template>