<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ptLocale from '@fullcalendar/core/locales/pt';
import { Calendar, Plus, Users, BookOpen, User, Tag, Clock } from 'lucide-vue-next';

// Recebe os dados do Laravel Controller
const props = defineProps<{
    events: Array<{
        id: number;
        title: string;
        date: string;
        time: string;
        duration: number;
        share_with?: string;
        notes?: string;
        entity_id?: number;
        calendar_type_id?: number;
        calendar_action_id?: number;
        type?: { name: string; color: string };
        action?: { name: string };
        entity?: { name: string };
    }>;
    calendarTypes: Array<{ id: number; name: string; color: string }>;
    calendarActions: Array<{ id: number; name: string }>;
    entities: Array<{ id: number; name: string; type: string }>;
}>();

// Mapeia os eventos do Eloquent para o formato esperado pelo FullCalendar
const calendarEvents = ref(
    props.events.map(event => ({
        id: String(event.id),
        title: event.title,
        start: `${event.date}T${event.time}`,
        backgroundColor: event.type?.color || '#3b82f6',
        borderColor: event.type?.color || '#3b82f6',
        extendedProps: {
            duration: event.duration,
            share_with: event.share_with,
            notes: event.notes,
            entity: event.entity?.name,
            action: event.action?.name,
            typeName: event.type?.name
        }
    }))
);

// Configurações base do FullCalendar
const calendarOptions = {
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    locale: ptLocale,
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    editable: true,
    selectable: true,
    height: 'auto',
    events: calendarEvents.value
};

// Formulário Reativo com o Inertia Form
const form = useForm({
    title: '',
    date: '',
    time: '',
    duration: 30, // Padrão 30 minutos
    entity_id: '',
    calendar_type_id: '',
    calendar_action_id: '',
    share_with: '',
    notes: ''
});

// Submissão do agendamento
const submitActivity = () => {
    form.post('/calendar', {
        onSuccess: () => {
            form.reset();
            // Atualiza os eventos visualmente sem precisar de dar F5 completo
            window.location.reload();
        }
    });
};
</script>

<template>
    <Head title="Calendário de Atividades" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="flex items-center space-x-3 pb-5 border-b border-slate-200">
                <div class="bg-indigo-600 p-2.5 rounded-xl text-white shadow-md shadow-indigo-500/10">
                    <Calendar class="h-6 w-6" />
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Calendário de Atividades</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Agendamento centralizado, partilha de reuniões e histórico comercial (CRM).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
                
                <div class="xl:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-sm shadow-slate-100/40">
                    <div class="fc-theme-custom">
                        <FullCalendar :options="calendarOptions" />
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-5 layout-form-fix">
                    <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                        <Plus class="h-4 w-4 text-indigo-600" />
                        <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wider">Agendar Nova Atividade</h3>
                    </div>

                    <form class="space-y-4 text-sm" @submit.prevent>
                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700">Assunto / Título *</label>
                            <input v-model="form.title" type="text" placeholder="Ex: Reunião para fechar proposta"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white placeholder-slate-400 focus:outline-none focus:border-indigo-500 transition-colors" />
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block font-semibold text-slate-700">Data *</label>
                                <input v-model="form.date" type="date"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors" />
                            </div>
                            <div class="space-y-1">
                                <label class="block font-semibold text-slate-700">Hora *</label>
                                <input v-model="form.time" type="time"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <Clock class="h-3.5 w-3.5 text-slate-400" /> Duração (Minutos) *
                            </label>
                            <input v-model="form.duration" type="number" min="5"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors" />
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <User class="h-3.5 w-3.5 text-slate-400" /> Entidade / Terceiro
                            </label>
                            <select v-model="form.entity_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Nenhuma entidade associada</option>
                                <option v-for="ent in entities" :key="ent.id" :value="ent.id" class="text-slate-900 bg-white">
                                    [{{ ent.type.toUpperCase() }}] {{ ent.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <Tag class="h-3.5 w-3.5 text-slate-400" /> Tipo de Atividade
                            </label>
                            <select v-model="form.calendar_type_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Selecionar tipo...</option>
                                <option v-for="t in calendarTypes" :key="t.id" :value="t.id" class="text-slate-900 bg-white">
                                    {{ t.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <Tag class="h-3.5 w-3.5 text-slate-400" /> Ação de Negócio
                            </label>
                            <select v-model="form.calendar_action_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Selecionar ação...</option>
                                <option v-for="a in calendarActions" :key="a.id" :value="a.id" class="text-slate-900 bg-white">
                                    {{ a.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <Users class="h-3.5 w-3.5 text-slate-400" /> Partilha (Notificar Equipa)
                            </label>
                            <input v-model="form.share_with" type="text" placeholder="Ex: geral@empresa.com"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white placeholder-slate-400 focus:outline-none focus:border-indigo-500 transition-colors" />
                        </div>

                        <div class="space-y-1">
                            <label class="block font-semibold text-slate-700 flex items-center gap-1">
                                <BookOpen class="h-3.5 w-3.5 text-slate-400" /> Conhecimento / Notas da Atividade
                            </label>
                            <textarea v-model="form.notes" rows="3" placeholder="Insira notas, detalhes ou atas desta reunião..."
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm text-slate-900 bg-white placeholder-slate-400 focus:outline-none focus:border-indigo-500 transition-colors resize-none"></textarea>
                        </div>

                        <button type="button" :disabled="form.processing" @click="submitActivity"
                            class="w-full inline-flex items-center justify-center gap-1.5 bg-slate-900 text-white text-xs font-semibold py-2.5 rounded-lg hover:bg-slate-800 transition-all shadow-sm disabled:opacity-50">
                            {{ form.processing ? 'A agendar...' : 'Confirmar Agendamento' }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
/* Customização para embutir o FullCalendar perfeitamente no estilo Shadcn */
.fc .fc-toolbar-title {
    font-size: 1.1rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    text-transform: capitalize;
}
.fc .fc-button-primary {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #334155 !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    text-transform: capitalize !important;
    padding: 0.4rem 0.7rem !important;
    border-radius: 0.375rem !important;
}
.fc .fc-button-primary:hover {
    background-color: #f8fafc !important;
}
.fc .fc-button-active {
    background-color: #0f172a !important;
    color: #ffffff !important;
    border-color: #0f172a !important;
}
.fc th {
    background-color: #f8fafc !important;
    color: #64748b !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    padding: 0.5rem 0 !important;
}
.fc-daygrid-event {
    border-radius: 4px !important;
    padding: 2px 4px !important;
    font-size: 0.75rem !important;
    font-weight: 500 !important;
}

/* Forçar reset de estilos de seleção e cor de texto contra conflitos de CSS global */
.layout-form-fix input,
.layout-form-fix select,
.layout-form-fix textarea {
    color: #0f172a !important;
    background-color: #ffffff !important;
}

.layout-form-fix input::selection,
.layout-form-fix select::selection,
.layout-form-fix textarea::selection {
    background-color: #cbd5e1 !important;
    color: #0f172a !important;
}
</style>