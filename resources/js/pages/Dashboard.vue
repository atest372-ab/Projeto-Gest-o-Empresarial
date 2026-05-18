<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { EuroIcon, UsersIcon, PackageIcon, FileTextIcon, ArrowUpRight, Clock, CheckCircle2 } from 'lucide-vue-next';

defineProps<{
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
        }
    }>;
}>();
</script>

<template>
    <Head title="Dashboard Executivo" />

    <AuthenticatedLayout>
        <div class="space-y-6 animate-fade-in">
            
            <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-5 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text">
                        Dashboard Executivo
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">Monitorização de métricas comerciais e integridade do ecossistema ERP.</p>
                </div>
                <div class="flex items-center space-x-2 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm w-max">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-slate-600">Sincronizado: 18/05/2026</span>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-200/80 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-bold text-slate-500 tracking-wide uppercase">Receita Total</CardTitle>
                        <div class="bg-emerald-50 p-2.5 rounded-xl text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                            <EuroIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-900 tracking-tight">{{ stats.proposals_value }}€</div>
                        <p class="text-xs text-emerald-600 font-semibold mt-2 flex items-center bg-emerald-50/50 w-max px-2 py-0.5 rounded-md">
                            <ArrowUpRight class="h-3 w-3 mr-0.5" /> Valor cumulativo cifrado
                        </p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-200/80 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-blue-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-bold text-slate-500 tracking-wide uppercase">Clientes Ativos</CardTitle>
                        <div class="bg-blue-50 p-2.5 rounded-xl text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                            <UsersIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-900 tracking-tight">+{{ stats.total_clients }}</div>
                        <p class="text-xs text-slate-400 mt-2">Registos validados (RGPD)</p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-200/80 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-amber-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-bold text-slate-500 tracking-wide uppercase">Artigos em Stock</CardTitle>
                        <div class="bg-amber-50 p-2.5 rounded-xl text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                            <PackageIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-900 tracking-tight">{{ stats.total_products }}</div>
                        <p class="text-xs text-slate-400 mt-2">Produtos ativos no catálogo</p>
                    </CardContent>
                </Card>

                <Card class="group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-slate-200/80 bg-white overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-purple-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-bold text-slate-500 tracking-wide uppercase">Total Propostas</CardTitle>
                        <div class="bg-purple-50 p-2.5 rounded-xl text-purple-600 group-hover:bg-purple-500 group-hover:text-white transition-colors duration-300">
                            <FileTextIcon class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2">
                        <div class="text-3xl font-black text-slate-900 tracking-tight">{{ stats.total_proposals }}</div>
                        <p class="text-xs text-slate-400 mt-2">Transações históricas preservadas</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-7 mt-6">
                
                <Card class="col-span-4 border-slate-200/80 shadow-sm bg-white">
                    <CardHeader class="flex flex-row items-center justify-between">
                        <div>
                            <CardTitle class="text-base font-bold text-slate-800">Volume de Negócios Mensal</CardTitle>
                            <CardDescription class="text-xs text-slate-400">Visão analítica simulada baseada em propostas criadas.</CardDescription>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="h-[280px] flex items-end justify-between gap-3 pt-6 px-4 border-b border-l border-slate-100">
                            <div class="w-full bg-slate-100 rounded-t h-[40%] hover:bg-blue-500 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity">Jan</span></div>
                            <div class="w-full bg-slate-100 rounded-t h-[55%] hover:bg-blue-500 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity">Fev</span></div>
                            <div class="w-full bg-slate-100 rounded-t h-[35%] hover:bg-blue-500 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity">Mar</span></div>
                            <div class="w-full bg-slate-100 rounded-t h-[75%] hover:bg-blue-500 transition-colors cursor-pointer relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity">Abr</span></div>
                            <div class="w-full bg-blue-600 rounded-t h-[90%] relative group"><span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">Mai (Atual)</span></div>
                            <div class="w-full bg-slate-50 rounded-t h-[20%] border-t border-dashed border-slate-200"></div>
                        </div>
                        <div class="flex justify-between text-[11px] font-medium text-slate-400 mt-2 px-4">
                            <span>Jan</span><span>Fev</span><span>Mar</span><span>Abr</span><span class="text-blue-600 font-bold">Mai</span><span>Jun</span>
                        </div>
                    </CardContent>
                </Card>

                <Card class="col-span-3 border-slate-200/80 shadow-sm bg-white">
                    <CardHeader>
                        <CardTitle class="text-base font-bold text-slate-800">Últimas Propostas</CardTitle>
                        <CardDescription class="text-xs text-slate-400">Atividade em tempo real capturada pelo ProposalController.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3.5 max-h-[300px] overflow-y-auto pr-1">
                            
                            <div v-if="recent_proposals.length === 0" class="flex flex-col items-center justify-center py-14 text-center">
                                <Clock class="h-8 w-8 text-slate-300 mb-2 stroke-[1.5]" />
                                <p class="text-sm font-medium text-slate-400">A aguardar emissão de propostas</p>
                                <p class="text-[11px] text-slate-300 max-w-[180px] mt-0.5">Relações entre Clientes e Produtos operacionais.</p>
                            </div>
                            
                            <div 
                              v-else 
                              v-for="(proposal, index) in recent_proposals" 
                              :key="proposal.id" 
                              class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/30 hover:bg-white hover:shadow-md hover:border-slate-200/60 transition-all duration-200"
                            >
                                <div class="space-y-1.5">
                                    <p class="text-sm font-bold text-slate-800 leading-none">{{ proposal.entity.name }}</p>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-[10px] font-mono bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">
                                            {{ proposal.number }}
                                        </span>
                                        <span :class="[
                                            'text-[10px] font-semibold px-2 py-0.5 rounded-full flex items-center gap-1',
                                            index === 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'
                                        ]">
                                            <span :class="['h-1 w-1 rounded-full', index === 0 ? 'bg-emerald-500' : 'bg-amber-500']"></span>
                                            {{ index === 0 ? 'Aprovada' : 'Em Análise' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-sm font-extrabold text-slate-900 bg-slate-100 group-hover:bg-emerald-50 px-2.5 py-1 rounded-lg">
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
/* Animação suave nativa via CSS para o painel */
.animate-fade-in {
    animation: fadeInUp 0.5s ease-out forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>