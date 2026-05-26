<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { BreadcrumbItem } from '@/types';

const props = defineProps<{
    entity: any;
    type: 'cliente' | 'fornecedor';
}>();

// Breadcrumbs com links manuais para evitar erros de renderização
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: props.type === 'cliente' ? 'Clientes' : 'Fornecedores', href: `/entities/${props.type}` },
    { title: props.entity.name, href: '#' },
];

const form = useForm({
    entity_id: props.entity.id,
    name: '',
    role: '', 
    email: '',
    phone: '',
});

const submit = () => {
    form.post('/contacts', {
        onSuccess: () => form.reset('name', 'role', 'email', 'phone'),
        preserveScroll: true,
    });
};

const deleteContact = (id: number) => {
    if (confirm('Tem a certeza que deseja eliminar este contacto?')) {
        router.delete(`/contacts/${id}`, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="entity.name" />

        <div class="p-6 space-y-6 max-w-7xl mx-auto">
            <div class="flex justify-between items-start text-zinc-900 dark:text-zinc-100">
                <div>
                    <h1 class="text-3xl font-bold text-slate-950 dark:text-white">{{ entity.name }}</h1>
                    <p class="text-slate-950 dark:text-zinc-50 font-black mt-1 bg-slate-100 dark:bg-zinc-800 px-2 py-1 rounded inline-block border border-slate-300 dark:border-zinc-700 text-sm tracking-wide shadow-sm">
                        NIF: <span class="font-mono font-bold">{{ entity.nif }}</span> | Número: <span class="font-mono font-bold">{{ entity.number }}</span>
                    </p>
                </div>
                <Button as-child variant="outline">
                    <Link :href="`/entities/${type}/${entity.id}/edit`" class="text-zinc-900 dark:text-zinc-100">
                        Editar Empresa
                    </Link>
                </Button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border shadow-sm space-y-4">
                    <h2 class="font-semibold border-b pb-2 text-zinc-900 dark:text-zinc-100">Informações Gerais</h2>
                    <div class="text-sm space-y-2 text-zinc-600 dark:text-zinc-400">
                        <div><span class="text-zinc-500 font-medium">Email:</span> {{ entity.email || 'N/A' }}</div>
                        <div><span class="text-zinc-500 font-medium">Cidade:</span> {{ entity.city || 'N/A' }}</div>
                        <div><span class="text-zinc-500 font-medium">Morada:</span> {{ entity.address || 'N/A' }}</div>
                        <div>
                            <span class="text-zinc-500 font-medium">RGPD:</span> 
                            <span :class="entity.gdpr_consent ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
                                {{ entity.gdpr_consent ? ' Autorizado' : ' Não Autorizado' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-6 text-zinc-900 dark:text-zinc-100">
                    <div class="bg-white dark:bg-zinc-900 rounded-xl border shadow-sm overflow-hidden">
                        <div class="p-4 border-b font-semibold bg-zinc-50/50 dark:bg-zinc-800/50">Pessoas de Contacto</div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-zinc-50 dark:bg-zinc-800/50 text-left border-b dark:border-zinc-800 text-zinc-500">
                                        <th class="p-3 font-medium uppercase tracking-wider text-xs">Nome</th>
                                        <th class="p-3 font-medium uppercase tracking-wider text-xs">Cargo</th>
                                        <th class="p-3 font-medium uppercase tracking-wider text-xs">Contacto</th>
                                        <th class="p-3 font-medium uppercase tracking-wider text-xs text-right">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y dark:divide-zinc-800">
                                    <tr v-for="contact in entity.contacts" :key="contact.id" class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                        <td class="p-3 font-medium">{{ contact.name }}</td>
                                        <td class="p-3 text-zinc-600 dark:text-zinc-400">{{ contact.role || contact.position || 'N/A' }}</td>
                                        <td class="p-3">
                                            <div class="text-xs">{{ contact.email }}</div>
                                            <div class="text-xs text-zinc-500">{{ contact.phone }}</div>
                                        </td>
                                        <td class="p-3 text-right">
                                            <button @click="deleteContact(contact.id)" class="text-xs font-bold text-red-500 hover:text-red-700">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!entity.contacts || entity.contacts.length === 0">
                                        <td colspan="4" class="p-10 text-center text-zinc-500 italic">Nenhum contacto associado.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-zinc-50 dark:bg-zinc-900/40 p-6 rounded-xl border border-dashed border-zinc-300 dark:border-zinc-700">
                        <h3 class="font-medium mb-4 text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            Novo Contacto
                        </h3>
                        <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <Label for="c-name">Nome</Label>
                                <Input id="c-name" v-model="form.name" required />
                            </div>
                            <div class="space-y-1">
                                <Label for="c-role">Cargo</Label>
                                <Input id="c-role" v-model="form.role" />
                            </div>
                            <div class="space-y-1">
                                <Label for="c-email">Email</Label>
                                <Input id="c-email" v-model="form.email" type="email" />
                            </div>
                            <div class="space-y-1">
                                <Label for="c-phone">Telemóvel</Label>
                                <Input id="c-phone" v-model="form.phone" />
                            </div>
                            <div class="col-span-1 md:col-span-2 pt-2">
                                <Button type="submit" class="w-full" :disabled="form.processing">
                                    {{ form.processing ? 'A guardar...' : 'Adicionar Contacto' }}
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>