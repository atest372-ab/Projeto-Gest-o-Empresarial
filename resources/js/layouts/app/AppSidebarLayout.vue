<script setup lang="ts">
import AppSidebar from '@/components/AppSidebar.vue';
import type { BreadcrumbItem } from '@/types';

defineProps<{ breadcrumbs?: BreadcrumbItem[] }>();
</script>

<template>
    <div class="flex h-screen w-full !bg-white !text-black overflow-hidden">
        
        <aside class="w-64 flex-shrink-0 border-r bg-gray-100 overflow-y-auto">
            <AppSidebar />
        </aside>

        <div class="flex flex-1 flex-col min-w-0 overflow-hidden !bg-white">
            <main class="flex-1 overflow-y-auto p-10">
                <slot />
            </main>
        </div>
    </div>
</template>