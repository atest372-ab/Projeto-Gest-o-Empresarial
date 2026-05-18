<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{ products: any[] }>();

const form = useForm({
    reference: '',
    name: '',
    price: '',
    tax: 23,
    status: 'active'
});

const submit = () => {
    form.post('/products', {
        onSuccess: () => form.reset()
    });
};
</script>

<template>
    <AppLayout title="Artigos">
        <div class="p-6 max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center text-zinc-900 dark:text-zinc-100">
                <h1 class="text-2xl font-bold">Configurações - Artigos</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-zinc-900 dark:text-zinc-100">
                <div class="lg:col-span-2 bg-white dark:bg-zinc-900 border rounded-xl overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800 border-b">
                            <tr>
                                <th class="p-3 text-left">Ref</th>
                                <th class="p-3 text-left">Nome</th>
                                <th class="p-3 text-left">Preço</th>
                                <th class="p-3 text-right">IVA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in products" :key="p.id" class="border-b dark:border-zinc-800">
                                <td class="p-3 font-mono text-xs">{{ p.reference }}</td>
                                <td class="p-3 font-medium">{{ p.name }}</td>
                                <td class="p-3">{{ p.price }}€</td>
                                <td class="p-3 text-right">{{ p.tax }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-6 rounded-xl border border-dashed">
                    <h2 class="font-bold mb-4">Novo Artigo</h2>
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <Label>Referência</Label>
                            <Input v-model="form.reference" placeholder="REF001" required />
                        </div>
                        <div>
                            <Label>Nome</Label>
                            <Input v-model="form.name" required />
                        </div>
                        <div>
                            <Label>Preço Base (€)</Label>
                            <Input v-model="form.price" type="number" step="0.01" required />
                        </div>
                        <div>
                            <Label>IVA (%)</Label>
                            <Input v-model="form.tax" type="number" />
                        </div>
                        <Button class="w-full" :disabled="form.processing">Criar Artigo</Button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>