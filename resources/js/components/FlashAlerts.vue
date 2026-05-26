<script setup lang="ts">
import { computed, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, AlertOctagon, AlertTriangle, X } from 'lucide-vue-next';

const page = usePage();

// Captura as propriedades reativas injetadas pelo HandleInertiaRequests
const flash = computed(() => page.props.flash as { success: string | null; error: string | null; warning: string | null });

// Função auxiliar para limpar a mensagem visualmente
const clearAlert = (type: 'success' | 'error' | 'warning') => {
    if (page.props.flash) {
        (page.props.flash as any)[type] = null;
    }
};
</script>

<template>
    <div class="fixed bottom-5 right-5 z-50 max-w-md w-full space-y-3 pointer-events-none">
        
        <div v-if="flash.success" class="pointer-events-auto bg-slate-950 border border-slate-800 text-white p-4 rounded-xl shadow-2xl flex items-start gap-3 animate-slide-in">
            <CheckCircle2 class="h-5 w-5 text-emerald-400 mt-0.5 flex-shrink-0 stroke-[2.5]" />
            <div class="flex-1">
                <p class="text-xs font-black tracking-wide uppercase text-slate-400">Operação Concluída</p>
                <p class="text-xs font-bold text-slate-200 mt-0.5">{{ flash.success }}</p>
            </div>
            <button @click="clearAlert('success')" class="text-slate-400 hover:text-white transition-colors">
                <X class="h-4 w-4" />
            </button>
        </div>

        <div v-if="flash.error" class="pointer-events-auto bg-rose-950 border border-rose-800 text-white p-4 rounded-xl shadow-2xl flex items-start gap-3 animate-slide-in">
            <AlertOctagon class="h-5 w-5 text-rose-400 mt-0.5 flex-shrink-0 stroke-[2.5]" />
            <div class="flex-1">
                <p class="text-xs font-black tracking-wide uppercase text-rose-300">Bloqueio de Segurança / Subscrição</p>
                <p class="text-xs font-bold text-rose-100 mt-0.5">{{ flash.error }}</p>
            </div>
            <button @click="clearAlert('error')" class="text-rose-400 hover:text-white transition-colors">
                <X class="h-4 w-4" />
            </button>
        </div>

        <div v-if="flash.warning" class="pointer-events-auto bg-amber-950 border border-amber-800 text-white p-4 rounded-xl shadow-2xl flex items-start gap-3 animate-slide-in">
            <AlertTriangle class="h-5 w-5 text-amber-400 mt-0.5 flex-shrink-0 stroke-[2.5]" />
            <div class="flex-1">
                <p class="text-xs font-black tracking-wide uppercase text-amber-300">Aviso do Sistema</p>
                <p class="text-xs font-bold text-amber-100 mt-0.5">{{ flash.warning }}</p>
            </div>
            <button @click="clearAlert('warning')" class="text-amber-400 hover:text-white transition-colors">
                <X class="h-4 w-4" />
            </button>
        </div>

    </div>
</template>

<style scoped>
.animate-slide-in {
    animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
</style>