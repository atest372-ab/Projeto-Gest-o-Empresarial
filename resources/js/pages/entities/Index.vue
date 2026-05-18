<script setup lang="ts">
// Removemos a importação do ziggy que está a dar erro
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import type { BreadcrumbItem } from '@/types';

interface Entity {
    id: number;
    number: string;
    name: string;
    nif: string;
    email: string;
    city: string;
}

const props = defineProps<{
    entities: Entity[];
    type: 'cliente' | 'fornecedor';
}>();

// Usamos URLs diretas para evitar o erro "route not defined"
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: props.type === 'cliente' ? 'Clientes' : 'Fornecedores', href: '#' },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="type === 'cliente' ? 'Clientes' : 'Fornecedores'" />
        
        <div class="p-6 text-zinc-900 dark:text-zinc-100">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold capitalize">{{ type }}s</h1>
                
                <Button as-child>
                    <a :href="'/entities/create?type=' + type" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">
                        Novo {{ type }}
                    </a>
                </Button>
            </div>

            <div class="border rounded-lg bg-white dark:bg-zinc-900 shadow-sm overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-32">Número</TableHead>
                            <TableHead>Nome</TableHead>
                            <TableHead>NIF</TableHead>
                            <TableHead>Email</TableHead>
                            <TableHead>Cidade</TableHead>
                            <TableHead class="text-right">Ações</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="entity in entities" :key="entity.id">
                            <TableCell class="font-medium">{{ entity.number }}</TableCell>
                            
                            <TableCell>
                                <a :href="'/entities/' + type + '/' + entity.id" class="font-semibold text-blue-600 hover:underline">
                                    {{ entity.name }}
                                </a>
                            </TableCell>

                            <TableCell>{{ entity.nif }}</TableCell>
                            <TableCell>{{ entity.email }}</TableCell>
                            <TableCell>{{ entity.city }}</TableCell>
                            
                            <TableCell class="text-right space-x-2">
                                <a :href="'/entities/' + type + '/' + entity.id + '/edit'" class="text-sm border p-2 rounded hover:bg-gray-100 dark:hover:bg-zinc-800">
                                    Editar
                                </a>
                            </TableCell>
                        </TableRow>
                        
                        <TableRow v-if="entities.length === 0">
                            <TableCell colspan="6" class="text-center py-10 text-zinc-500">
                                Nenhum(a) {{ type }} registado(a).
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>