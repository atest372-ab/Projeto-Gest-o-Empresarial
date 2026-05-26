<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { ShieldCheck, Zap, AlertTriangle, CheckCircle2, BarChart3 } from 'lucide-vue-next';

const props = defineProps<{
    subscription: {
        plan_type: string;
        trial_ends_at: string | null;
        days_left: number;
        is_pro: boolean;
    };
    usage: {
        clients: { current: number; max: number; percent: number };
        products: { current: number; max: number; percent: number };
        proposals: { current: number; max: number; percent: number };
    };
}>();

const form = useForm({});

const handleUpgrade = () => {
    form.post(route('billing.upgrade'));
};

const handleDowngrade = () => {
    form.post(route('billing.downgrade'));
};
</script>

<template>
    <Head title="Faturação e Consumo" />

    <AuthenticatedLayout>
        <div class="space-y-6 animate-fade-in">
            
            <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-5 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-3xl font-black tracking-tight text-slate-950">
                        Gestão de Subscrição & Consumo
                    </h2>
                    <p class="text-sm font-bold text-slate-600 mt-1">
                        Controlo de limites transacionais e escalabilidade do plano SaaS por Workspace.
                    </p>
                </div>
            </div>

            <div v-if="!subscription.is_pro" class="bg-amber-50 border border-amber-300 rounded-xl p-4 flex items-start gap-3">
                <AlertTriangle class="h-5 w-5 text-amber-700 mt-0.5 flex-shrink-0 stroke-[2.5]" />
                <div>
                    <h3 class="text-sm font-black text-amber-950">Workspace em Período de Avaliação (Free Trial)</h3>
                    <p class="text-xs font-medium text-amber-900 mt-0.5">
                        Restam <span class="font-black text-slate-950">{{ subscription.days_left }} dias</span> de teste gratuito. O teu plano atual impõe limites operacionais rígidos sobre os controladores de dados.
                    </p>
                </div>
            </div>

            <div v-else class="bg-emerald-50 border border-emerald-300 rounded-xl p-4 flex items-start gap-3">
                <ShieldCheck class="h-5 w-5 text-emerald-700 mt-0.5 flex-shrink-0 stroke-[2.5]" />
                <div>
                    <h3 class="text-sm font-black text-emerald-950">Workspace Licenciado com Sucesso (Plano PRO)</h3>
                    <p class="text-xs font-medium text-emerald-900 mt-0.5">
                        A tua organização está sob regras de Billing corporativo ilimitado. O isolamento de recursos encontra-se expandido.
                    </p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                
                <Card class="border-slate-300 bg-white">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase flex items-center justify-between">
                            Módulo de Entidades
                            <BarChart3 class="h-4 w-4 text-slate-500" />
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-black text-slate-950">
                            {{ usage.clients.current }} <span class="text-xs font-bold text-slate-500">/ {{ subscription.is_pro ? 'Ilimitado' : usage.clients.max }}</span>
                        </div>
                        <div class="mt-4 w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200">
                            <div :style="{ width: (subscription.is_pro ? 10 : usage.clients.percent) + '%' }" :class="['h-full transition-all duration-500', usage.clients.percent >= 100 && !subscription.is_pro ? 'bg-rose-600' : 'bg-slate-950']"></div>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 mt-2">Volume de Clientes/Fornecedores ativos.</p>
                    </CardContent>
                </Card>

                <Card class="border-slate-300 bg-white">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase flex items-center justify-between">
                            Catálogo de Artigos
                            <BarChart3 class="h-4 w-4 text-slate-500" />
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-black text-slate-950">
                            {{ usage.products.current }} <span class="text-xs font-bold text-slate-500">/ {{ subscription.is_pro ? 'Ilimitado' : usage.products.max }}</span>
                        </div>
                        <div class="mt-4 w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200">
                            <div :style="{ width: (subscription.is_pro ? 5 : usage.products.percent) + '%' }" :class="['h-full transition-all duration-500', usage.products.percent >= 100 && !subscription.is_pro ? 'bg-rose-600' : 'bg-slate-950']"></div>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 mt-2">Produtos registados no inventário local.</p>
                    </CardContent>
                </Card>

                <Card class="border-slate-300 bg-white">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-xs font-black text-slate-950 tracking-wide uppercase flex items-center justify-between">
                            Ciclo de Faturação (Propostas)
                            <BarChart3 class="h-4 w-4 text-slate-500" />
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-black text-slate-950">
                            {{ usage.proposals.current }} <span class="text-xs font-bold text-slate-500">/ {{ subscription.is_pro ? 'Ilimitado' : usage.proposals.max }}</span>
                        </div>
                        <div class="mt-4 w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200">
                            <div :style="{ width: (subscription.is_pro ? 8 : usage.proposals.percent) + '%' }" :class="['h-full transition-all duration-500', usage.proposals.percent >= 100 && !subscription.is_pro ? 'bg-rose-600' : 'bg-slate-950']"></div>
                        </div>
                        <p class="text-[11px] font-bold text-slate-500 mt-2">Rascunhos e propostas comerciais emitidas.</p>
                    </CardContent>
                </Card>

            </div>

            <div class="grid gap-6 md:grid-cols-2 mt-8">
                
                <Card :class="['border-slate-300 bg-white relative overflow-hidden', !subscription.is_pro ? 'ring-2 ring-slate-950' : 'opacity-70']">
                    <div v-if="!subscription.is_pro" class="absolute top-0 right-0 bg-slate-950 text-white font-black text-[10px] px-3 py-1 uppercase tracking-wider rounded-bl">
                        Plano Ativo
                    </div>
                    <CardHeader>
                        <CardTitle class="text-xl font-black text-slate-950">Plano Micro-Enterprise</CardTitle>
                        <CardDescription class="text-xs font-bold text-slate-500">Ideal para validação e testes iniciais de escopo.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="text-3xl font-black text-slate-950">0€ <span class="text-xs font-bold text-slate-500">/ eterno</span></div>
                        
                        <ul class="space-y-2 text-xs font-bold text-slate-700 pt-2 border-t border-slate-100">
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-emerald-600" /> Limite máximo de 3 clientes</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-emerald-600" /> Limite máximo de 5 produtos</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-emerald-600" /> Limite máximo de 3 propostas</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-emerald-600" /> Isolamento Multi-Tenancy Ativo</li>
                        </ul>

                        <div class="pt-4">
                            <button v-if="subscription.is_pro" @click="handleDowngrade" :disabled="form.processing" class="w-full py-2 border border-slate-950 text-xs font-black rounded-lg bg-white text-slate-950 hover:bg-slate-50 transition-colors">
                                Simular Downgrade Automático
                            </button>
                            <div v-else class="text-center text-xs font-black text-slate-500 py-2 bg-slate-100 rounded-lg">
                                Estás atualmente sob este plano
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card :class="['border-slate-300 bg-white relative overflow-hidden', subscription.is_pro ? 'ring-2 ring-indigo-600' : '']">
                    <div v-if="subscription.is_pro" class="absolute top-0 right-0 bg-indigo-600 text-white font-black text-[10px] px-3 py-1 uppercase tracking-wider rounded-bl">
                        Plano Ativo
                    </div>
                    <CardHeader>
                        <CardTitle class="text-xl font-black text-indigo-950 flex items-center gap-2">
                            Plano PRO Enterprise 
                            <Zap class="h-4 w-4 text-indigo-600 fill-indigo-600" />
                        </CardTitle>
                        <CardDescription class="text-xs font-bold text-slate-500">Faturação pesada, upgrades automáticos e volumetria livre.</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="text-3xl font-black text-slate-950">29€ <span class="text-xs font-bold text-slate-500">/ mês (Pró-rata)</span></div>
                        
                        <ul class="space-y-2 text-xs font-bold text-slate-700 pt-2 border-t border-slate-100">
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-indigo-600" /> Clientes Ilimitados</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-indigo-600" /> Catálogo de Produtos Livre</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-indigo-600" /> Emissão de Propostas Ilimitada</li>
                            <li class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 text-indigo-600" /> Suporte Premium Integrado</li>
                        </ul>

                        <div class="pt-4">
                            <button v-if="!subscription.is_pro" @click="handleUpgrade" :disabled="form.processing" class="w-full py-2 text-xs font-black rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition-colors">
                                Efetuar Upgrade Pró-Rata (Simulado)
                            </button>
                            <div v-else class="text-center text-xs font-black text-indigo-700 py-2 bg-indigo-50 rounded-lg">
                                A tua organização usufrui de acessos PRO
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
    animation: fadeInUp 0.5s ease-out forwards;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>