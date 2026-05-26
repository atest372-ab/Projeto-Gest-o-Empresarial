<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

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
    // Submissão via PUT apontando explicitamente para a rota do Inertia
    form.put(`/entities/${props.entity.id}`, {
        preserveScroll: true,
    });
};

const goBack = () => window.history.back();
</script>

<template>
    <Head :title="type === 'cliente' ? 'Editar Cliente' : 'Editar Fornecedor'" />

    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 capitalize">
                    Editar {{ type }}
                </h1>
            </div>

            <Card class="border-slate-200 bg-white shadow-sm">
                <CardHeader>
                    <CardTitle class="text-base font-semibold text-slate-900">
                        Informações Gerais
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="name">Nome / Razão Social</Label>
                                <Input id="name" v-model="form.name" required />
                                <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <div class="space-y-2">
                                <Label for="nif">NIF</Label>
                                <Input id="nif" v-model="form.nif" required maxlength="9" />
                                <div v-if="form.errors.nif" class="text-red-500 text-sm mt-1">{{ form.errors.nif }}</div>
                            </div>

                            <div class="space-y-2">
                                <Label for="email">E-mail</Label>
                                <Input id="email" type="email" v-model="form.email" required />
                                <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
                            </div>

                            <div class="space-y-2">
                                <Label for="phone">Telefone</Label>
                                <Input id="phone" v-model="form.phone" />
                            </div>

                            <div class="col-span-1 md:col-span-2 space-y-2">
                                <Label for="address">Morada</Label>
                                <Input id="address" v-model="form.address" />
                            </div>

                            <div class="space-y-2">
                                <Label for="zip_code">Código Postal</Label>
                                <Input id="zip_code" v-model="form.zip_code" />
                            </div>

                            <div class="space-y-2">
                                <Label for="city">Localidade</Label>
                                <Input id="city" v-model="form.city" />
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                            <Button type="button" variant="outline" @click="goBack">
                                Cancelar
                            </Button>
                            <Button type="submit" :disabled="form.processing" class="bg-blue-600 hover:bg-blue-700 text-white">
                                {{ form.processing ? 'A guardar...' : 'Guardar Alterações' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>