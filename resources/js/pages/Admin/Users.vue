<script setup>
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { UserCheck, Shield } from 'lucide-vue-next';
</script>

<template>
  <Head title="Utilizadores & Permissões" />

  <AuthenticatedLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Utilizadores & Permissões</h1>
        <p class="text-sm text-slate-500 mt-1">Controlo de acessos à consola empresarial (ACL) e níveis de segurança.</p>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <div class="bg-emerald-50 p-3 rounded-lg text-emerald-600">
            <UserCheck class="h-6 w-6" />
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="font-semibold text-slate-800">Administrador Global</h3>
              <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                <Shield class="h-3 w-3 mr-1" /> Root
              </span>
            </div>
            <p class="text-xs text-slate-400 mt-0.5">Acesso irrestrito a todos os módulos financeiros, comerciais e logs.</p>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>