<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const props = defineProps<{ settings: any }>();

const form = useForm({
    name: props.settings.name ?? '',
    nif: props.settings.nif ?? '',
    address: props.settings.address ?? '',
    postal_code: props.settings.postal_code ?? '',
    city: props.settings.city ?? '',
    email: props.settings.email ?? '',
});

const submit = () => {
    form.post('/settings/company');
};
</script>

<template>
    <AppLayout title="Dados da Empresa">
        
        <template #header>
            <h2 class="text-3xl font-black text-slate-950 dark:text-white tracking-tight">
                Dados da Empresa
            </h2>
        </template>

        <div class="p-6 max-w-2xl mx-auto">
            <form @submit.prevent="submit" class="bg-white dark:bg-zinc-900 p-8 rounded-xl border border-slate-300 dark:border-zinc-700 shadow-md space-y-5">
                
                <div class="space-y-2">
                    <Label for="name" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">Nome da Empresa</Label>
                    <Input id="name" v-model="form.name" required class="border-slate-400 font-medium text-slate-950 focus:border-blue-600" />
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <Label for="nif" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">NIF / Contribuinte</Label>
                        <Input id="nif" v-model="form.nif" required class="border-slate-400 font-mono font-bold text-slate-950" />
                    </div>
                    <div class="space-y-2">
                        <Label for="email" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">Email Geral</Label>
                        <Input id="email" v-model="form.email" type="email" class="border-slate-400 font-medium text-slate-950" />
                    </div>
                </div>

                <div class="space-y-2">
                    <Label for="address" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">Morada Sede</Label>
                    <Input id="address" v-model="form.address" class="border-slate-400 font-medium text-slate-950" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <Label for="pc" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">Código Postal</Label>
                        <Input id="pc" v-model="form.postal_code" placeholder="XXXX-XXX" class="border-slate-400 font-medium text-slate-950 placeholder:text-slate-500" />
                    </div>
                    <div class="space-y-2">
                        <Label for="city" class="text-sm font-black text-slate-950 dark:text-zinc-100 uppercase tracking-wide">Localidade</Label>
                        <Input id="city" v-model="form.city" class="border-slate-400 font-medium text-slate-950" />
                    </div>
                </div>

                <Button class="w-full mt-6 bg-blue-600 text-white hover:bg-blue-700 font-black text-sm py-2.5 rounded-lg transition-all shadow" :disabled="form.processing">
                    {{ form.processing ? 'A Gravar...' : 'Gravar Configurações' }}
                </Button>
            </form>
        </div>
    </AppLayout>
</template>