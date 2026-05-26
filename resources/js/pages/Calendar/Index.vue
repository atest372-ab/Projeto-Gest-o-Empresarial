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

const calendarEvents = ref(
    props.events.map(event => ({
        id: String(event.id),
        title: event.title,
        start: `${event.date}T${event.time}`,
        backgroundColor: event.type?.color || '#3b82f6',
        borderColor: event.type?.color || '#3b82f6',
        textColor: '#ffffff',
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

const form = useForm({
    title: '',
    date: '',
    time: '',
    duration: 30,
    entity_id: '',
    calendar_type_id: '',
    calendar_action_id: '',
    share_with: '',
    notes: ''
});

const submitActivity = () => {
    form.post('/calendar', {
        onSuccess: () => {
            form.reset();
            window.location.reload();
        }
    });
};
</script>

<template>
    <Head title="Calendário de Atividades" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="flex items-center space-x-3 pb-5 border-b border-slate-300">
                <div class="bg-indigo-600 p-2.5 rounded-xl text-white shadow-md shadow-indigo-500/10">
                    <Calendar class="h-6 w-6 stroke-[2.5]" />
                </div>
                <div>
                    <h2 class="text-2xl font-black text-slate-950 tracking-tight">Calendário de Atividades</h2>
                    <p class="text-sm font-bold text-slate-950 mt-0.5">Agendamento centralizado, partilha de reuniões e histórico comercial (CRM).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
                <div class="xl:col-span-2 bg-white p-5 rounded-xl border border-slate-300 shadow-sm">
                    <div class="fc-theme-custom">
                        <FullCalendar :options="calendarOptions" />
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-300 shadow-sm space-y-5 layout-form-fix">
                    <div class="flex items-center gap-2 pb-3 border-b border-slate-300">
                        <Plus class="h-4 w-4 text-indigo-600 stroke-[3]" />
                        <h3 class="font-black text-slate-950 text-sm uppercase tracking-wider">Agendar Nova Atividade</h3>
                    </div>

                    <form class="space-y-4 text-sm" @submit.prevent>
                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide">Assunto / Título *</label>
                            <input v-model="form.title" type="text" placeholder="Ex: Reunião para fechar proposta"
                                class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-medium text-slate-950 bg-white placeholder-slate-500 focus:outline-none focus:border-indigo-600 transition-colors" />
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block font-black text-slate-950 uppercase text-xs tracking-wide">Data *</label>
                                <input v-model="form.date" type="date"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors" />
                            </div>
                            <div class="space-y-1">
                                <label class="block font-black text-slate-950 uppercase text-xs tracking-wide">Hora *</label>
                                <input v-model="form.time" type="time"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <Clock class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Duração (Minutos) *
                            </label>
                            <input v-model="form.duration" type="number" min="5"
                                class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors" />
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <User class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Entidade / Terceiro
                            </label>
                            <select v-model="form.entity_id" class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Nenhuma entidade associada</option>
                                <option v-for="ent in entities" :key="ent.id" :value="ent.id" class="text-slate-900 bg-white">
                                    [{{ ent.type.toUpperCase() }}] {{ ent.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <Tag class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Tipo de Atividade
                            </label>
                            <select v-model="form.calendar_type_id" class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Selecionar tipo...</option>
                                <option v-for="t in calendarTypes" :key="t.id" :value="t.id" class="text-slate-900 bg-white">
                                    {{ t.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <Tag class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Ação de Negócio
                            </label>
                            <select v-model="form.calendar_action_id" class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-bold text-slate-950 bg-white focus:outline-none focus:border-indigo-600 transition-colors">
                                <option value="" class="text-slate-900 bg-white">Selecionar ação...</option>
                                <option v-for="a in calendarActions" :key="a.id" :value="a.id" class="text-slate-900 bg-white">
                                    {{ a.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <Users class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Partilha (Notificar Equipa)
                            </label>
                            <input v-model="form.share_with" type="text" placeholder="Ex: geral@empresa.com"
                                class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-medium text-slate-950 bg-white placeholder-slate-500 focus:outline-none focus:border-indigo-600 transition-colors" />
                        </div>

                        <div class="space-y-1">
                            <label class="block font-black text-slate-950 uppercase text-xs tracking-wide flex items-center gap-1">
                                <BookOpen class="h-3.5 w-3.5 text-slate-950 stroke-[2.5]" /> Notas da Atividade
                            </label>
                            <textarea v-model="form.notes" rows="3" placeholder="Insira notas, detalhes ou atas desta reunião..."
                                class="w-full px-3 py-2 rounded-lg border border-slate-400 text-sm font-medium text-slate-950 bg-white placeholder-slate-500 focus:outline-none focus:border-indigo-600 transition-colors resize-none"></textarea>
                        </div>

                        <button type="button" :disabled="form.processing" @click="submitActivity"
                            class="w-full inline-flex items-center justify-center gap-1.5 bg-blue-600 text-white text-xs font-black py-2.5 rounded-lg hover:bg-blue-700 transition-all shadow disabled:opacity-50 uppercase tracking-wider">
                            {{ form.processing ? 'A agendar...' : 'Confirmar Agendamento' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
.fc .fc-toolbar-title {
    font-size: 1.25rem !important;
    font-weight: 900 !important;
    color: #0f172a !important;
    text-transform: capitalize;
}
.fc .fc-button-primary {
    background-color: #ffffff !important;
    border-color: #94a3b8 !important; /* Bordas mais escuras para acessibilidade */
    color: #0f172a !important;
    font-size: 0.8rem !important;
    font-weight: 900 !important;
    padding: 0.45rem 0.8rem !important;
    border-radius: 0.375rem !important;
}
.fc .fc-button-primary:hover {
    background-color: #f1f5f9 !important;
}
.fc .fc-button-active {
    background-color: #2563eb !important;
    color: #ffffff !important;
    border-color: #2563eb !important;
}
.fc th {
    background-color: #e2e8f0 !important; /* Cabeçalho mais contrastado */
    color: #0f172a !important;
    font-size: 0.8rem !important;
    font-weight: 900 !important;
    text-transform: uppercase !important;
    padding: 0.6rem 0 !important;
}
/* PONTO 7: Otimização total para leitura perfeita no calendário mensal */
.fc-daygrid-event {
    border-radius: 6px !important;
    padding: 3px 6px !important;
    font-size: 0.8rem !important;
    font-weight: 900 !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
}
.fc-event-title, .fc-event-time {
    color: #ffffff !important;
    font-weight: 900 !important;
    /* Sombras reforçadas no texto para garantir que as fontes saltam à vista mesmo com fundos claros */
    text-shadow: 2px 2px 3px rgba(0, 0, 0, 0.9), -1px -1px 0 rgba(0, 0, 0, 0.9), 1px -1px 0 rgba(0, 0, 0, 0.9), -1px 1px 0 rgba(0, 0, 0, 0.9), 1px 1px 0 rgba(0, 0, 0, 0.9) !important;
}
.layout-form-fix input,
.layout-form-fix select,
.layout-form-fix textarea {
    color: #0f172a !important;
    background-color: #ffffff !important;
}
</style>