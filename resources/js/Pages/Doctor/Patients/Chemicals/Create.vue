<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    patient: Object
})

const form = useForm({
    total_mercury: null,
    lutein_zeaxanthin: null,
    urinary_cadmium: null,
    lycopene: null,
    vitamin_e: null,
    sodium: null,
    blood_lead: null,
    blood_cadmium: null,
    blood_selenium: null,
    vitamin_d: null,
    blood_cobalt: null,
    vitamin_a: null,
    silicon: null,
})

const submit = () => {
    form.post(route('doctor.patients.chemicals.store', props.patient.id))
}

// Helper to format labels (e.g., "blood_lead" -> "Blood Lead")
const formatLabel = (str) => str.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4">
        <Head :title="`Chemicals - ${patient.name}`" />

        <div class="max-w-6xl w-full flex flex-col lg:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="hidden lg:flex flex-col lg:w-[30%] bg-indigo-700 p-12 text-white justify-between relative">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold tracking-tight">Chemical Analysis</h1>
                    <p class="mt-6 text-indigo-100 text-lg leading-relaxed">
                        Input heavy metal levels and nutrient concentrations for <span class="font-bold text-white">{{ patient.name }}</span>.
                    </p>
                </div>
                
                <div class="relative z-10 space-y-6">
                    <div class="bg-white/10 p-5 rounded-2xl border border-white/10 backdrop-blur-md">
                        <p class="text-xs uppercase font-black tracking-widest text-indigo-300 mb-2">Patient Focus</p>
                        <p class="text-sm font-medium">Environmental toxins like Cadmium and Lead are critical markers for long-term renal health assessment.</p>
                    </div>
                </div>

                <div class="absolute -top-20 -right-20 w-64 h-64 bg-indigo-600 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-indigo-800 rounded-full blur-2xl opacity-50"></div>
            </div>

            <div class="flex-1 p-8 lg:p-12 overflow-y-auto max-h-[90vh]">
                <div class="mb-10 flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Lab Results</h2>
                        <p class="text-gray-500 mt-1">Chemicals, Toxins, and Vitamins</p>
                    </div>
                    <Link :href="route('clinical-records.index')" class="text-gray-400 hover:text-indigo-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </Link>
                </div>

                <form @submit.prevent="submit" class="space-y-10">
                    
                    <section class="space-y-6">
                        <div class="flex items-center space-x-2 border-b border-gray-100 pb-2">
                            <span class="p-1.5 bg-rose-100 rounded-md text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </span>
                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Heavy Metals & Toxins</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div v-for="field in ['total_mercury', 'urinary_cadmium', 'blood_lead', 'blood_cadmium', 'blood_cobalt']" :key="field">
                                <InputLabel :value="formatLabel(field)" class="text-xs" />
                                <TextInput type="number" step="0.01" v-model="form[field]" class="w-full mt-1" :placeholder="`Enter ${formatLabel(field)}`" />
                                <InputError :message="form.errors[field]" />
                            </div>
                        </div>
                    </section>

                    <section class="space-y-6">
                        <div class="flex items-center space-x-2 border-b border-gray-100 pb-2">
                            <span class="p-1.5 bg-emerald-100 rounded-md text-emerald-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </span>
                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Nutritional Markers</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div v-for="field in ['vitamin_a', 'vitamin_d', 'vitamin_e', 'lycopene', 'lute_zeax', 'blood_selenium', 'sodium', 'silicon']" :key="field">
                                <InputLabel :value="formatLabel(field === 'lute_zeax' ? 'lutein_zeaxanthin' : field)" class="text-xs" />
                                <TextInput type="number" step="0.01" v-model="form[field === 'lute_zeax' ? 'lutein_zeaxanthin' : field]" class="w-full mt-1" />
                            </div>
                        </div>
                    </section>

                    <div class="pt-8 flex items-center justify-between gap-4 border-t border-gray-100">
                        <Link :href="route('clinical-records.index')" class="text-sm font-bold text-gray-400 hover:text-indigo-600 transition-colors uppercase tracking-widest">
                            Cancel
                        </Link>
                        <PrimaryButton 
                            class="px-10 py-4 bg-indigo-600 shadow-xl shadow-indigo-100 text-lg"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Saving Results...' : 'Save & Finalize Analysis' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Ensure smooth transitions for inputs */
input {
    @apply transition-all duration-200 focus:ring-2 focus:ring-indigo-500/20;
}

/* Custom scrollbar for the right side */
.overflow-y-auto::-webkit-scrollbar {
    width: 5px;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: #e2e8f0;
    border-radius: 10px;
}
</style>