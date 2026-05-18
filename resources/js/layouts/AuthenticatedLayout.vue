<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppSidebar from '@/components/AppSidebar.vue';
import { UserCircle, Bell } from 'lucide-vue-next';

const page = usePage();

// Vai buscar o nome do utilizador autenticado dinamicamente
const userName = computed(() => page.props.auth?.user?.name || 'Utilizador');
const userEmail = computed(() => page.props.auth?.user?.email || 'admin@erp.test');
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex">
    <AppSidebar />

    <div class="flex-1 ml-64 flex flex-col min-h-screen">
      <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-40 shadow-sm shadow-slate-100">
        <div class="text-sm font-medium text-slate-500 flex items-center space-x-2">
          <span>Consola</span>
          <span class="text-slate-300">/</span>
          <span class="text-slate-800 font-semibold capitalize">{{ page.component }}</span>
        </div>

        <div class="flex items-center space-x-4">
          <button class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-full hover:bg-slate-100">
            <Bell class="h-5 w-5" />
          </button>
          
          <div class="h-8 w-px bg-slate-200"></div>

          <div class="flex items-center space-x-3 group cursor-pointer">
            <div class="text-right">
              <p class="text-sm font-semibold text-slate-700 group-hover:text-blue-600 transition-colors">{{ userName }}</p>
              <p class="text-xs text-slate-400">{{ userEmail }}</p>
            </div>
            <div class="bg-slate-100 p-1.5 rounded-full text-slate-600 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
              <UserCircle class="h-6 w-6" />
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 p-8">
        <slot />
      </main>
    </div>
  </div>
</template>