<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { BreadcrumbItem } from '@/types';

interface Entity {
    id: number;
    type: string;
    name: string;
    nif: string;
    email: string;
    phone: string;
    address: string;
    zip_code: string;
    city: string;
}

const props = defineProps<{
    entity: Entity;
    type: 'cliente' | 'fornecedor';
}>();

// Breadcrumbs com caminhos diretos para evitar erros do Ziggy
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: props.type === 'cliente' ? 'Clientes' : 'Fornecedores', href: `/entities/${props.type}` },
    { title: 'Editar', href: '#' },
];

const form = useForm({
    name: props.entity.name,
    nif: props.entity.nif,
    email: props.entity.email,
    phone: props.entity.phone,
    address: props.entity.address,
    zip_code: props.entity.zip_code,
    city: props.entity.city,
});

const submit = () => {
    // Usamos a URL direta no PUT para garantir que o formulário é enviado
    form.put(`/entities/${props.type}/${props.entity.id}`);
};

const goBack = () => {
    window.history.back();
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="'Editar ' + (type === 'cliente' ? 'Cliente' : 'Fornecedor')" />

        <div class="p-6">
            <Card class="max-w-2xl mx-auto shadow-md">
                <CardHeader>
                    <CardTitle class="text-xl">Editar {{ type === 'cliente' ? 'Cliente' : 'Fornecedor' }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                            <Label for="name">Nome / Razão Social</Label>
                            <Input id="name" v-model="form.name" required placeholder="Nome completo" />
                            <div v-if="form.errors.name" class="text-red-500 text-sm">{{ form.errors.name }}</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="grid gap-2">
                                <Label for="nif">NIF</Label>
                                <Input id="nif" v-model="form.nif" placeholder="Nº de Contribuinte" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="email">Email</Label>
                                <Input id="email" type="email" v-model="form.email" placeholder="email@exemplo.com" />
                            </div>
                        </div>

                        <div class="grid gap-2">
                            <Label for="address">Morada</Label>
                            <Input id="address" v-model="form.address" placeholder="Rua, nº, andar..." />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="grid gap-2">
                                <Label for="city">Cidade</Label>
                                <Input id="city" v-model="form.city" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="phone">Telefone</Label>
                                <Input id="phone" v-model="form.phone" />
                            </div>
                        </div>

                        <div class="flex justify-end gap-4 pt-6 border-t">
                            <Button type="button" variant="outline" @click="goBack">
                                Cancelar
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'A guardar...' : 'Guardar Alterações' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>