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
    <AppLayout title="Configurações da Empresa">
        <div class="p-6 max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-zinc-900 dark:text-zinc-100">Dados da Empresa</h1>
            
            <form @submit.prevent="submit" class="bg-white dark:bg-zinc-900 p-8 rounded-xl border shadow-sm space-y-4">
                <div class="space-y-2">
                    <Label for="name">Nome da Empresa</Label>
                    <Input id="name" v-model="form.name" required />
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <Label for="nif">NIF / Contribuinte</Label>
                        <Input id="nif" v-model="form.nif" required />
                    </div>
                    <div class="space-y-2">
                        <Label for="email">Email Geral</Label>
                        <Input id="email" v-model="form.email" type="email" />
                    </div>
                </div>

                <div class="space-y-2">
                    <Label for="address">Morada Sede</Label>
                    <Input id="address" v-model="form.address" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <Label for="pc">Código Postal</Label>
                        <Input id="pc" v-model="form.postal_code" placeholder="XXXX-XXX" />
                    </div>
                    <div class="space-y-2">
                        <Label for="city">Localidade</Label>
                        <Input id="city" v-model="form.city" />
                    </div>
                </div>

                <Button class="w-full mt-6" :disabled="form.processing">
                    Gravar Configurações
                </Button>
            </form>
        </div>
    </AppLayout>
</template>