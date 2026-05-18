<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { ShoppingCart, FileText, Calendar, User, ArrowRight, Plus } from 'lucide-vue-next';

// Recebe os dados mapeados pelo controlador
const props = defineProps<{
    orders: {
        data: Array<{
            id: number;
            order_number: string;
            type: string;
            status: string;
            issue_date: string;
            total_amount: number;
            client?: {
                name: string;
            };
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
    };
    currentType: string;
}>();

// Formatação de valores monetários para Euros
const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('pt-PT', { style: 'currency', currency: 'EUR' }).format(value);
};

// Formatação de datas
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-PT');
};

// Badges de Estado das Encomendas
const getStatusClass = (status: string) => {
    switch (status.toLowerCase()) {
        case 'rascunho': return 'bg-slate-100 text-slate-700 border-slate-200';
        case 'pendente': return 'bg-amber-50 text-amber-700 border-amber-200';
        case 'processada': return 'bg-blue-50 text-blue-700 border-blue-200';
        case 'concluida': return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'cancelada': return 'bg-rose-50 text-rose-700 border-rose-200';
        default: return 'bg-slate-50 text-slate-600 border-slate-200';
    }
};
</script>

<template>
    <Head :title="currentType === 'clientes' ? 'Encomendas de Clientes' : 'Encomendas de Fornecedores'" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between pb-5 border-b border-slate-200">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-600 p-2.5 rounded-xl text-white shadow-md shadow-blue-500/10">
                        <ShoppingCart class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                            {{ currentType === 'clientes' ? 'Encomendas de Clientes' : 'Encomendas de Fornecedores' }}
                        </h2>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Gestão do ciclo de suprimentos, faturabilidade e estados de entrega.
                        </p>
                    </div>
                </div>

                <button class="inline-flex items-center gap-1.5 bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg hover:bg-slate-800 transition-all shadow-sm">
                    <Plus class="h-4 w-4" /> Nova Encomenda
                </button>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4 w-44">Nº Encomenda</th>
                            <th class="p-4">Entidade / Terceiro</th>
                            <th class="p-4 w-40">Data de Emissão</th>
                            <th class="p-4 w-36">Estado</th>
                            <th class="p-4 w-40 text-right">Valor Total</th>
                            <th class="p-4 w-20 text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <tr v-if="orders.data.length === 0">
                            <td colspan="6" class="p-12 text-center text-slate-400 font-medium">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <FileText class="h-8 w-8 text-slate-300" />
                                    <span>Nenhuma encomenda registada para este tipo de fluxo.</span>
                                </div>
                            </td>
                        </tr>
                        <tr v-else v-for="order in orders.data" :key="order.id" class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 font-mono font-semibold text-slate-900">
                                {{ order.order_number }}
                            </td>
                            
                            <td class="p-4 font-medium text-slate-900">
                                <div class="flex items-center gap-2">
                                    <User class="h-3.5 w-3.5 text-slate-400" />
                                    {{ order.client ? order.client.name : 'Entidade Não Identificada' }}
                                </div>
                            </td>
                            
                            <td class="p-4 whitespace-nowrap text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <Calendar class="h-3.5 w-3.5 text-slate-400" />
                                    {{ formatDate(order.issue_date) }}
                                </div>
                            </td>
                            
                            <td class="p-4">
                                <span :class="['text-xs font-bold px-2.5 py-1 rounded-md border uppercase tracking-wider text-[10px]', getStatusClass(order.status)]">
                                    {{ order.status }}
                                </span>
                            </td>
                            
                            <td class="p-4 font-semibold text-slate-900 text-right font-mono">
                                {{ formatCurrency(order.total_amount) }}
                            </td>
                            
                            <td class="p-4 text-center">
                                <button class="p-1 text-slate-400 hover:text-blue-600 transition-colors" title="Visualizar Detalhes">
                                    <ArrowRight class="h-4 w-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="orders.data.length > 0" class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs text-slate-500 font-medium">
                        A mostrar {{ orders.data.length }} encomendas nesta página
                    </span>
                    <div class="flex space-x-1">
                        <template v-for="link in orders.links" :key="link.label">
                            <Component
                                :is="link.url ? 'Link' : 'span'"
                                :href="link.url"
                                v-html="link.label"
                                :class="[
                                    'px-3 py-1.5 text-xs font-semibold rounded-md transition-all border',
                                    link.active 
                                        ? 'bg-slate-900 text-white border-slate-900' 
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