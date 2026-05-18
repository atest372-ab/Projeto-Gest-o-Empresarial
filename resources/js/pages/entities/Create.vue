<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { BreadcrumbItem } from '@/types';

const props = defineProps<{
    type: 'cliente' | 'fornecedor';
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: props.type === 'cliente' ? 'Clientes' : 'Fornecedores', href: `/entities/${props.type}` },
    { title: 'Novo', href: '#' },
];

const form = useForm({
    type: props.type,
    name: '',
    nif: '',
    email: '',
    address: '',
    postal_code: '',
    city: '',
    phone: '',
    gdpr_consent: false,
});

const submit = () => {
    form.post('/entities', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="'Novo ' + type" />

        <div class="p-6 max-w-3xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold capitalize text-zinc-900 dark:text-zinc-100">Registar {{ type }}</h1>
                <p class="text-sm text-zinc-500">Introduza os detalhes da nova entidade para gestão comercial.</p>
            </div>
            
            <form @submit.prevent="submit" class="space-y-5 bg-white dark:bg-zinc-900 p-6 rounded-lg border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <div>
                    <Label for="name">Nome da Empresa</Label>
                    <Input id="name" v-model="form.name" :class="{ 'border-red-500': form.errors.name }" placeholder="Ex: Tech Solutions Lda" />
                    <p v-if="form.errors.name" class="text-xs text-red-500 mt-1">{{ form.errors.name }}</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <Label for="nif">NIF</Label>
                        <Input id="nif" v-model="form.nif" placeholder="9 dígitos" />
                    </div>
                    <div>
                        <Label for="email">E-mail</Label>
                        <Input id="email" type="email" v-model="form.email" placeholder="contacto@empresa.pt" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <Label for="address">Morada</Label>
                        <Input id="address" v-model="form.address" />
                    </div>
                    <div>
                        <Label for="phone">Telefone</Label>
                        <Input id="phone" v-model="form.phone" />
                    </div>
                </div>

                <div class="pt-2">
                    <div class="flex items-start space-x-2">
                        <input 
                            type="checkbox" 
                            id="gdpr" 
                            v-model="form.gdpr_consent" 
                            class="mt-1 h-4 w-4 rounded border-zinc-300"
                            required
                        >
                        <Label for="gdpr" class="text-sm text-zinc-600 dark:text-zinc-400 cursor-pointer">
                            Confirmo o tratamento de dados segundo o RGPD.
                        </Label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t dark:border-zinc-800">
                    <Button type="button" variant="outline" as-child>
                        <Link :href="'/entities/' + type">Cancelar</Link>
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'A guardar...' : 'Guardar ' + type }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>