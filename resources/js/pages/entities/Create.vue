<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

const props = defineProps<{
    type: 'cliente' | 'fornecedor';
}>();

const form = useForm({
    name: '',
    nif: '',
    email: '',
    phone: '',
    address: '',
    zip_code: '',
    city: '',
    type: props.type
});

const submit = () => {
    form.post('/entities', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const goBack = () => {
    window.history.back();
};
</script>

<template>
    <Head :title="'Criar ' + (type === 'cliente' ? 'Cliente' : 'Fornecedor')" />

    <AuthenticatedLayout>
        <div class="p-6 max-w-4xl mx-auto">
            <Card class="shadow-md bg-white border-slate-300">
                <CardHeader class="pb-4 border-b border-slate-300">
                    <CardTitle class="text-2xl font-black text-slate-950 capitalize">
                        Novo {{ type }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                            <Label for="name" class="font-black text-slate-950 text-sm uppercase tracking-wide">Nome / Razão Social *</Label>
                            <Input id="name" v-model="form.name" required placeholder="Ex: Empresa Exemplo Lda" class="border-slate-400 font-medium text-slate-950" />
                            <div v-if="form.errors.name" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.name }}</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="grid gap-2">
                                <Label for="nif" class="font-black text-slate-950 text-sm uppercase tracking-wide">NIF *</Label>
                                <Input id="nif" v-model="form.nif" placeholder="9 dígitos" required class="border-slate-400 font-mono font-bold text-slate-950" />
                                <div v-if="form.errors.nif" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.nif }}</div>
                            </div>
                            <div class="grid gap-2">
                                <Label for="email" class="font-black text-slate-950 text-sm uppercase tracking-wide">Email *</Label>
                                <Input id="email" type="email" v-model="form.email" placeholder="contacto@empresa.com" required class="border-slate-400 font-medium text-slate-950" />
                                <div v-if="form.errors.email" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.email }}</div>
                            </div>
                        </div>

                        <div class="grid gap-2">
                            <Label for="address" class="font-black text-slate-950 text-sm uppercase tracking-wide">Morada</Label>
                            <Input id="address" v-model="form.address" placeholder="Rua, nº, andar..." class="border-slate-400 font-medium text-slate-950" />
                            <div v-if="form.errors.address" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.address }}</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="grid gap-2">
                                <Label for="city" class="font-black text-slate-950 text-sm uppercase tracking-wide">Cidade</Label>
                                <Input id="city" v-model="form.city" class="border-slate-400 font-medium text-slate-950" />
                                <div v-if="form.errors.city" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.city }}</div>
                            </div>
                            <div class="grid gap-2">
                                <Label for="phone" class="font-black text-slate-950 text-sm uppercase tracking-wide">Telefone</Label>
                                <Input id="phone" v-model="form.phone" class="border-slate-400 font-medium text-slate-950" />
                                <div v-if="form.errors.phone" class="text-red-600 text-sm font-bold mt-1">{{ form.errors.phone }}</div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-4 pt-6 border-t border-slate-300">
                            <Button type="button" @click="goBack" class="bg-slate-900 hover:bg-slate-950 text-white font-black px-5 py-2 rounded-lg transition-colors shadow">
                                Cancelar
                            </Button>
                            <Button type="submit" :disabled="form.processing" class="bg-blue-600 hover:bg-blue-700 text-white font-black px-5 py-2 rounded-lg transition-colors shadow">
                                {{ form.processing ? 'A criar...' : 'Confirmar e Guardar' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>