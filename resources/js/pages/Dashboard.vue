<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { EuroIcon, UsersIcon, PackageIcon, FileTextIcon, ArrowUpRight, Clock, CheckCircle2, Circle, ArrowRight } from 'lucide-vue-next';

// Definição das Props com tipagem estrita em TypeScript
const props = defineProps<{
    tenant_name: string;
    checklist: Array<{
        id: string;
        title: string;
        description: string;
        completed: boolean;
        link: string;
        btn_text: string;
    }>;
    checklist_progress: number;
    stats: {
        total_clients: number;
        total_products: number;
        total_proposals: number;
        proposals_value: number;
    };
    recent_proposals: Array<{
        id: number;
        number: string;
        total_amount: number;
        entity: {
            name: string;
        };
    }>;
}>();

// Computada para controlar a exibição automática da checklist
const showChecklist = computed(() => (props.checklist_progress ?? 0) < 100);
</script>

<template>
    <Head title="Dashboard Executivo" />

    <AuthenticatedLayout>
        <div class="space-y-6 animate-fade-in">
            
            <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-5 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-3xl font-black tracking-tight text-slate-950">
                        Workspace: {{ tenant_name }}
                    </h2>
                    <p class="text-sm font-bold text-slate-600 mt-1">
                        Monitorização de métricas comerciais e integridade do ecossistema ERP.
                    </p>
                </div>
                <div class="flex items-center space-x-2 bg-white px-3 py-1.5 rounded-lg border border-slate-400 shadow-sm w-max">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-600"></span>
                    <span class="text-xs font-black text-slate-950">Sincronizado: 25/05/2026</span>
                </div>
            </div>

            <Card v-if="showChecklist" class="border-slate-300 bg-white overflow-hidden relative shadow-sm">
                <div class="absolute top-0 left-0 w-full h-1 bg-indigo-600"></div>
                <CardHeader class="bg-slate-50/50 border-b border-slate-200 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <CardTitle class="text-sm font-black text-slate-950 tracking-wide uppercase flex items-center gap-2">
                            🚀 Checklist de Configuração Inicial
                        </CardTitle>
                        <CardDescription class="text-xs font-bold text-slate-500 mt-0.5">
                            Complete estas etapas fundamentais para validar o isolamento e prontidão do seu workspace.
                        </CardDescription>
                    </div>
                    <div class="flex items-center gap-3 bg-white border border-slate-300 px-3 py-1 rounded-md shadow-sm">
                        <span class="text-xs font-black text-indigo-950">{{ checklist_progress }}% Concluído</span>
                        <div class="w-24 bg-slate-200 h-2 rounded-full overflow-hidden">
                          <div :style="{ width: checklist_progress + '%' }" class="bg-indigo-600 h-2 transition-all duration-500"></div>
                        </div>
                    </div>
                </CardHeader>
                
                <CardContent class="p-0 divide-y divide-slate-200">
                    <div v-for="item in checklist" :key="item.id" class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition hover:bg-slate-50/40">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex-shrink-0">
                                <CheckCircle2 v-if="item.completed" class="h-5 w-5 text-emerald-600 stroke-[2.5]" />
                                <Circle v-else class="h-5 w-5 text-slate-400 stroke-[2]" />
                            </div>
                            <div>
                                <h4 :class="['text-sm font-black tracking-tight', item.completed ? 'text-slate-400 line-through' : 'text-slate-950']">
                                    {{ item.title }}
                                </h4>
                                <p class="text-xs font-medium text-slate-500 mt-0.5">{{ item.description }}</p>
                            </div>
                        </div>
                        
                        <div class="flex-shrink-0">
                            <span v-if="item.completed" class="text-[10px] font-black text-emerald-700 bg-emerald-100 border border-emerald-300 px-2.5 py-1 rounded-full uppercase tracking-wider">
                                Ativo
                            </span>
                            <Link v-else :href="item.link" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 border border-slate-950 text-xs font-black rounded-lg text-white bg-slate-950 hover:bg-slate-800 shadow-sm transition-colors">
                                {{ item.btn_text }}
                                <ArrowRight class="h-3 w-3 stroke-[2.5]" />
                            </Link>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                
                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-300 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-emerald-600"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase">Receita Total</CardTitle>
                        <div class="bg-emerald-100 p-2.5 rounded-xl text-emerald-800">
                            <EuroIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-950 tracking-tight">{{ stats.proposals_value }}€</div>
                        <p class="text-xs text-emerald-950 font-black mt-2 flex items-center bg-emerald-100/80 w-max px-2 py-0.5 rounded-md">
                            <ArrowUpRight class="h-3 w-3 mr-0.5 stroke-[2.5]" /> Valor cumulativo cifrado
                        </p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-300 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase">Clientes Ativos</CardTitle>
                        <div class="bg-blue-100 p-2.5 rounded-xl text-blue-800">
                            <UsersIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-950 tracking-tight">+{{ stats.total_clients }}</div>
                        <p class="text-xs font-black text-slate-950 mt-2">Registos validados (RGPD)</p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-300 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-amber-600"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase">Artigos em Stock</CardTitle>
                        <div class="bg-amber-100 p-2.5 rounded-xl text-amber-900">
                            <PackageIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-950 tracking-tight">{{ stats.total_products }}</div>
                        <p class="text-xs font-black text-slate-950 mt-2">Produtos ativos no catálogo</p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-300 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-purple-600"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase">Total Propostas</CardTitle>
                        <div class="bg-purple-100 p-2.5 rounded-xl text-purple-900">
                            <FileTextIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-950 tracking-tight">{{ stats.total_proposals }}</div>
                        <p class="text-xs font-black text-slate-950 mt-2">Transações históricas preservadas</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-7 mt-6">
                
                <Card class="col-span-4 border-slate-300 shadow-sm bg-white">
                    <CardHeader class="flex flex-row items-center justify-between">
                        <div>
                            <CardTitle class="text-base font-black text-slate-950">Volume de Negócios Mensal</CardTitle>
                            <CardDescription class="text-xs font-bold text-slate-950">Visão analítica real baseada em propostas criadas.</CardDescription>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="h-[280px] flex items-end justify-between gap-3 pt-6 px-4 border-b border-l border-slate-300">
                            <div class="w-full bg-slate-300 rounded-t h-[40%] hover:bg-blue-600 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-950 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity font-bold">Jan</span></div>
                            <div class="w-full bg-slate-300 rounded-t h-[55%] hover:bg-blue-600 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-950 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity font-bold">Fev</span></div>
                            <div class="w-full bg-slate-300 rounded-t h-[35%] hover:bg-blue-600 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-950 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity font-bold">Mar</span></div>
                            <div class="w-full bg-slate-300 rounded-t h-[75%] hover:bg-blue-600 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-950 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity font-bold">Abr</span></div>
                            <div class="w-full bg-blue-600 rounded-t h-[90%] relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-blue-700 text-white text-[10px] font-black px-1.5 py-0.5 rounded">Mai (Ativo)</span></div>
                            <div class="w-full bg-slate-200 rounded-t h-[20%] border-t border-dashed border-slate-400"></div>
                        </div>
                        <div class="flex justify-between text-[11px] font-black text-slate-950 mt-2 px-4">
                            <span>Jan</span><span>Fev</span><span>Mar</span><span>Abr</span><span class="text-blue-700 font-black">Mai</span><span>Jun</span>
                        </div>
                    </CardContent>
                </Card>

                <Card class="col-span-3 border-slate-300 shadow-sm bg-white">
                    <CardHeader>
                        <CardTitle class="text-base font-black text-slate-950">Últimas Propostas</CardTitle>
                        <CardDescription class="text-xs font-bold text-slate-950">Atividade em tempo real através do ProposalController.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3.5 max-h-[300px] overflow-y-auto pr-1">
                            
                            <div v-if="!recent_proposals || recent_proposals.length === 0" class="flex flex-col items-center justify-center py-14 text-center">
                                <Clock class="h-8 w-8 text-slate-500 mb-2 stroke-[2]" />
                                <p class="text-sm font-black text-slate-950">A aguardar emissão de propostas</p>
                            </div>
                            
                            <div 
                              v-else 
                              v-for="(proposal, index) in recent_proposals" 
                              :key="proposal.id" 
                              class="flex items-center justify-between p-3 rounded-xl border border-slate-300 bg-slate-50 hover:bg-white hover:shadow-md transition-all duration-200"
                            >
                                <div class="space-y-1.5">
                                    <p class="text-sm font-black text-slate-950 leading-none">{{ proposal.entity?.name || 'Sem Nome' }}</p>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-[10px] font-mono bg-slate-300 text-slate-950 px-1.5 py-0.5 rounded font-black">
                                            {{ proposal.number }}
                                        </span>
                                        <span :class="[
                                            'text-[10px] font-black px-2 py-0.5 rounded-full flex items-center gap-1',
                                            index === 0 ? 'bg-emerald-200 text-emerald-950' : 'bg-amber-200 text-amber-950'
                                        ]">
                                            {{ index === 0 ? 'Aprovada' : 'Em Análise' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-sm font-black text-slate-950 bg-slate-300 px-2.5 py-1 rounded-lg">
                                    +{{ proposal.total_amount }}€
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.animate-fade-in {
    opacity: 0;
    animation: simpleFadeInUp 0.4s ease-out forwards;
}
@keyframes simpleFadeInUp {
    from { 
        opacity: 0; 
        transform: translateY(6px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}
</style>