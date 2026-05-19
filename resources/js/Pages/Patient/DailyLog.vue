<script setup>
import { ref, computed } from 'vue';
import { useForm, Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    assignedMeds: Array,
    todayLogs: Array
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-GB', {
        weekday: 'long', day: 'numeric', month: 'short'
    });
};

const submitLog = (medId, status) => {
    const form = useForm({
        patient_medication_id: medId,
        status: status,
        log_date: new Date().toISOString().split('T')[0]
    });

    form.post(route('patient.meds.log'), {
        preserveScroll: true
    });
};

const isLogged = (medId) => {
    return props.todayLogs.find(log => log.patient_medication_id === medId);
};

const progressWidth = computed(() => {
    if (props.assignedMeds.length === 0) return 0;
    return (props.todayLogs.length / props.assignedMeds.length) * 100;
});

const completedCount = computed(() => props.todayLogs.length);
const totalCount = computed(() => props.assignedMeds.length);

// SVG Icons
const svgIcons = {
    medication: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zm0 4.5c0 2.278-3.694 4.125-8.25 4.125S3.75 13.153 3.75 10.875m16.5 4.5c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" /></svg>`,
    pill: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 4.5L12 6.75 14.25 4.5M12 19.5v-9M3.75 12h16.5" /></svg>`,
    check: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>`,
    calendar: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>`,
    checkCircle: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
    warning: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`,
    arrowLeft: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>`,
    home: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>`,
};
</script>

<template>
    <Head title="Daily Treatment" />

    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 pb-32">
        <!-- Header Section with Glassmorphism -->
        <div class="relative overflow-hidden bg-gradient-to-r from-[#4f46e5] to-[#4338ca] pt-8 pb-16 px-6 rounded-b-[2rem] shadow-xl">
            <!-- Decorative circles -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-24 -mb-24"></div>
            
            <div class="max-w-md mx-auto relative z-10">
                <!-- Back Navigation -->
                <div class="flex justify-between items-center mb-6">
                    <Link :href="route('patient.dashboard')" class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center hover:bg-white/30 transition">
                        <div class="w-5 h-5 text-white" v-html="svgIcons.arrowLeft"></div>
                    </Link>
                    <Link :href="route('patient.dashboard')" class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center hover:bg-white/30 transition">
                        <div class="w-5 h-5 text-white" v-html="svgIcons.home"></div>
                    </Link>
                </div>
                
                <div class="flex justify-between items-end">
                    <div>
                        <h1 class="text-3xl font-black text-white tracking-tight">Daily Treatment</h1>
                        <div class="flex items-center gap-2 mt-2">
                            <div class="w-4 h-4 text-white/70" v-html="svgIcons.calendar"></div>
                            <p class="text-white/80 font-medium text-sm">
                                {{ formatDate(new Date()) }}
                            </p>
                        </div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl">
                        <div class="w-6 h-6 text-white" v-html="svgIcons.medication"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-md mx-auto px-4 -mt-8">
            <!-- Empty State -->
            <div v-if="assignedMeds.length === 0" 
                class="backdrop-blur-lg bg-white/70 rounded-3xl p-10 text-center shadow-xl border border-white/30">
                <div class="bg-[#4f46e5]/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-5">
                    <div class="w-10 h-10 text-[#4f46e5]" v-html="svgIcons.warning"></div>
                </div>
                <p class="text-slate-900 font-bold text-xl mb-2">No Medications Assigned</p>
                <p class="text-slate-500 text-sm leading-relaxed">Your healthcare provider hasn't updated your daily schedule yet. Please check back later.</p>
                <Link :href="route('patient.dashboard')" class="inline-block mt-6 px-6 py-3 bg-[#4f46e5] text-white rounded-xl font-semibold text-sm hover:bg-[#4338ca] transition">
                    Back to Dashboard
                </Link>
            </div>

            <!-- Medication Cards List -->
            <div class="space-y-4">
                <div 
                    v-for="med in assignedMeds" 
                    :key="med.id"
                    class="group backdrop-blur-lg bg-white/80 rounded-2xl p-5 shadow-md border transition-all duration-300 hover:shadow-xl"
                    :class="isLogged(med.id) ? 'border-indigo-200 bg-indigo-50/60' : 'border-white/50'"
                >
                    <!-- Medication Header -->
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-4">
                            <!-- Medication Icon -->
                            <div class="w-14 h-14 rounded-xl flex items-center justify-center transition-all"
                                :class="isLogged(med.id) ? 'bg-indigo-100' : 'bg-[#4f46e5]/10'">
                                <div class="w-7 h-7" :class="isLogged(med.id) ? 'text-indigo-600' : 'text-[#4f46e5]'" v-html="svgIcons.pill"></div>
                            </div>
                            
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg group-hover:text-[#4f46e5] transition-colors">
                                    {{ med.drug_info.trade_name }}
                                </h3>
                                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">
                                    {{ med.drug_info.category || 'Medication' }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        <div v-if="isLogged(med.id)" 
                            :class="isLogged(med.id).status === 'taken' ? 'bg-indigo-100 text-indigo-700' : 'bg-rose-100 text-rose-700'"
                            class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-tight flex items-center gap-1.5">
                            <div class="w-3.5 h-3.5" v-html="svgIcons.check"></div>
                            {{ isLogged(med.id).status }}
                        </div>
                    </div>

                    <!-- Dosage Info (if available) -->
                    <div v-if="med.dosage" class="mb-4 text-sm text-slate-500 flex items-center gap-2">
                        <span class="px-2 py-0.5 bg-slate-100 rounded-lg text-xs font-medium">💊 {{ med.dosage }}</span>
                    </div>

                    <!-- Action Buttons -->
                    <div v-if="!isLogged(med.id)" class="grid grid-cols-2 gap-3">
                        <button 
                            @click="submitLog(med.id, 'taken')"
                            class="flex items-center justify-center gap-2 py-3.5 bg-[#4f46e5] hover:bg-[#4338ca] text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-md active:scale-95 transition-all duration-200"
                        >
                            <div class="w-4 h-4" v-html="svgIcons.check"></div>
                            Taken
                        </button>
                        <button 
                            @click="submitLog(med.id, 'skipped')"
                            class="flex items-center justify-center gap-2 py-3.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-xl font-bold text-xs uppercase tracking-wider active:scale-95 transition-all duration-200"
                        >
                            <div class="w-4 h-4" v-html="svgIcons.warning"></div>
                            Skipped
                        </button>
                    </div>
                    
                    <!-- Completed State -->
                    <div v-else class="flex items-center justify-center gap-2 py-2 text-slate-400 text-sm font-medium">
                        <div class="w-4 h-4 text-indigo-500" v-html="svgIcons.checkCircle"></div>
                        <span>Entry recorded for today</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Progress Bar - Glassmorphism -->
        <div class="fixed bottom-5 left-1/2 -translate-x-1/2 w-[90%] max-w-md">
            <div class="backdrop-blur-xl bg-white/95 rounded-2xl p-5 shadow-2xl border border-white/30">
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">Today's Progress</p>
                        <p class="font-bold text-slate-800 text-xl">
                            {{ completedCount }}
                            <span class="text-slate-400 text-sm font-medium"> / {{ totalCount }} Completed</span>
                        </p>
                    </div>
                    <div v-if="progressWidth === 100" class="bg-indigo-500 text-white text-[11px] font-bold px-3 py-1.5 rounded-full animate-pulse shadow-lg">
                        All Done! ✓
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="h-2.5 w-full bg-slate-100 rounded-full overflow-hidden">
                    <div 
                        class="h-full bg-gradient-to-r from-[#4f46e5] to-[#4338ca] transition-all duration-700 ease-out rounded-full shadow-[0_0_10px_rgba(79,70,229,0.5)]" 
                        :style="{ width: progressWidth + '%' }"
                    ></div>
                </div>
                
                <!-- Encouraging Message -->
                <p class="text-xs text-slate-400 mt-3 text-center">
                    {{ progressWidth === 100 ? 'Great job! You\'ve completed all your medications for today.' : 'Keep going! Taking medications on time helps protect your kidneys.' }}
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.9;
        transform: scale(1.02);
    }
}

.animate-pulse {
    animation: pulse 1s ease-in-out infinite;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 6px;
}
::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: rgba(79, 70, 229, 0.3);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(79, 70, 229, 0.5);
}
</style>