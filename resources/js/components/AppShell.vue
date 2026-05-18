<script setup lang="ts">
import { SidebarProvider } from '@/components/ui/sidebar';
import type { AppVariant } from '@/types';

defineProps<{
    variant?: AppVariant;
}>();
</script>

<template>
    <div v-if="variant === 'header'" class="flex min-h-screen w-full flex-col">
        <slot />
    </div>
    <SidebarProvider v-else :default-open="true">
        <div class="flex min-h-screen w-full">
            <slot />
        </div>
    </SidebarProvider>
</template>