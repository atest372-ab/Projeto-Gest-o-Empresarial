<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Button } from '@/components/ui/button';
import { Plus, Pencil, Trash2 } from 'lucide-vue-next';

interface Entity {
    id: number;
    name: string;
    nif: string;
    email: string;
    phone: string;
    city: string;
}

defineProps<{
    entities: Entity[];
    type: 'cliente' | 'fornecedor';
}>();

const deleteEntity = (id: number) => {
    if (confirm('Tem a certeza que deseja remover este registo?')) {
        router.delete(`/entities/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head :title="type === 'cliente' ? 'Gestão de Clientes' : 'Gestão de Fornecedores'" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-300">
                <div>
                    <h2 class="text-2xl font-black tracking-tight text-slate-950">
                        {{ type === 'cliente' ? 'Gestão de Clientes' : 'Gestão de Fornecedores' }}
                    </h2>
                    <p class="text-sm font-bold text-slate-950 mt-1">Listagem de registos associados à organização ativa.</p>
                </div>
                <Link :href="`/entities/create?type=${type}`">
                    <Button class="inline-flex items-center gap-1.5 bg-blue-600 text-white hover:bg-blue-700 font-black">
                        <Plus class="h-4 w-4 stroke-[3]" /> Adicionar {{ type === 'cliente' ? 'Cliente' : 'Fornecedor' }}
                    </Button>
                </Link>
            </div>

            <div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-300 text-xs font-black uppercase tracking-wider text-slate-950">
                            <th class="p-4">Nome / Razão Social</th>
                            <th class="p-4">NIF</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Telefone</th>
                            <th class="p-4">Localidade</th>
                            <th class="p-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm text-slate-950">
                        <tr v-if="entities.length === 0">
                            <td colspan="6" class="p-8 text-center text-slate-950 font-black">
                                Nenhum registo encontrado para esta organização.
                            </td>
                        </tr>
                        <tr v-for="entity in entities" :key="entity.id" class="hover:bg-slate-100/80 transition-colors">
                            <td class="p-4 font-black text-slate-950">{{ entity.name }}</td>
                            <td class="p-4 font-mono text-xs font-bold text-slate-950">{{ entity.nif }}</td>
                            <td class="p-4 font-medium text-slate-950">{{ entity.email }}</td>
                            <td class="p-4 font-medium text-slate-950">{{ entity.phone || '-' }}</td>
                            <td class="p-4 font-medium text-slate-950">{{ entity.city || '-' }}</td>
                            <td class="p-4 text-right space-x-2">
                                <Link :href="`/entities/${type}/${entity.id}/edit`">
                                    <button class="inline-flex items-center p-1.5 text-slate-950 hover:text-blue-600 hover:bg-blue-100 rounded-lg transition-colors border border-slate-300" title="Editar">
                                        <Pencil class="h-4 w-4 stroke-[2.5]" />
                                    </button>
                                </Link>
                                <button @click="deleteEntity(entity.id)" class="inline-flex items-center p-1.5 text-slate-950 hover:text-red-600 hover:bg-red-100 rounded-lg transition-colors border border-slate-300" title="Remover">
                                    <Trash2 class="h-4 w-4 stroke-[2.5]" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>