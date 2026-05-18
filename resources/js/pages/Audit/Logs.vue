<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { ShieldAlert, Terminal, Cpu, Network, Calendar, Clock } from 'lucide-vue-next';

// Recebe os logs paginados do AuditLogController
defineProps<{
    logs: {
        data: Array<{
            id: number;
            user_name: string;
            menu_accessed: string;
            action: string;
            ip_address: string;
            user_agent: string;
            created_at: string;
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
    };
}>();

// Função auxiliar para formatar a data/hora vinda do MySQL
const formatDateTime = (dateTimeString: string) => {
    const date = new Date(dateTimeString);
    return {
        date: date.toLocaleDateString('pt-PT'),
        time: date.toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' })
    };
};

// Função para dar cor à Badge dependendo da ação (Create, Update, Delete)
const getActionClass = (action: string) => {
    switch (action.toUpperCase()) {
        case 'CREATE': return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'UPDATE': return 'bg-amber-50 text-amber-700 border-amber-200';
        case 'DELETE': return 'bg-rose-50 text-rose-700 border-rose-200';
        default: return 'bg-blue-50 text-blue-700 border-blue-200';
    }
};
</script>

<template>
    <Head title="Logs de Auditoria" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="flex items-center space-x-3 pb-5 border-b border-slate-200">
                <div class="bg-slate-900 p-2.5 rounded-xl text-white shadow-md">
                    <ShieldAlert class="h-6 w-6" />
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Logs de Auditoria & Segurança</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Rastreabilidade em tempo real de acessos e modificações estruturais (Requisito RGPD).</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4 w-40">Data / Hora</th>
                            <th class="p-4">Utilizador</th>
                            <th class="p-4">Menu / Endpoint</th>
                            <th class="p-4 w-32">Ação</th>
                            <th class="p-4 w-44">Endereço IP</th>
                            <th class="p-4 hidden lg:table-cell">Dispositivo (User Agent)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <tr v-if="logs.data.length === 0">
                            <td colspan="6" class="p-8 text-center text-slate-400 font-medium">
                                Nenhum evento de segurança registado na base de dados.
                            </td>
                        </tr>
                        <tr v-else v-for="log in logs.data" :key="log.id" class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-slate-800 flex items-center gap-1">
                                        <Calendar class="h-3 w-3 text-slate-400" /> {{ formatDateTime(log.created_at).date }}
                                    </span>
                                    <span class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                        <Clock class="h-3 w-3 text-slate-300" /> {{ formatDateTime(log.created_at).time }}
                                    </span>
                                </div>
                            </td>
                            
                            <td class="p-4 font-medium text-slate-900">
                                {{ log.user_name }}
                            </td>
                            
                            <td class="p-4 font-mono text-xs text-slate-600 max-w-xs truncate">
                                <div class="flex items-center gap-1.5 bg-slate-100/60 px-2 py-1 rounded w-max">
                                    <Terminal class="h-3 w-3 text-slate-400" /> /{{ log.menu_accessed }}
                                </div>
                            </td>
                            
                            <td class="p-4">
                                <span :class="['text-xs font-bold px-2.5 py-1 rounded-md border', getActionClass(log.action)]">
                                    {{ log.action }}
                                </span>
                            </td>
                            
                            <td class="p-4 font-mono text-xs text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <Network class="h-3.5 w-3.5 text-slate-400" /> {{ log.ip_address }}
                                </div>
                            </td>
                            
                            <td class="p-4 text-xs text-slate-400 max-w-xs truncate hidden lg:table-cell">
                                <div class="flex items-center gap-1.5">
                                    <Cpu class="h-3.5 w-3.5 text-slate-300 flex-shrink-0" />
                                    <span class="truncate" :title="log.user_agent">{{ log.user_agent }}</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs text-slate-500 font-medium">
                        A mostrar {{ logs.data.length }} registos nesta página
                    </span>
                    <div class="flex space-x-1">
                        <template v-for="link in logs.links" :key="link.label">
                            <Component
                                :is="link.url ? 'Link' : 'span'"
                                :href="link.url"
                                v-html="link.label"
                                :class="[
                                    'px-3 py-1.5 text-xs font-semibold rounded-md transition-all border',
                                    link.active 
                                        ? 'bg-slate-900 text-white border-slate-900 shadow-sm' 
                                        : link.url 
                                            ? 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' 
                                            : 'text-slate-300 border-slate-100 cursor-not-allowed'
                                ]"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>