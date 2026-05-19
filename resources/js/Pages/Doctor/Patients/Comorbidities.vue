<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    patient: Object,
    comorbidities: Array,
    selected: Array,
})

const form = useForm({
    comorbidities: props.selected ?? [],
})

const submit = () => {
    form.put(
        route('doctor.patients.comorbidities.update', props.patient.id)
    )
}
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4">
        <Head :title="`Comorbidities - ${patient.name}`" />

        <div class="max-w-5xl w-full flex flex-col lg:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="hidden lg:flex flex-col lg:w-[35%] bg-indigo-700 p-12 text-white justify-between relative">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold tracking-tight text-white">Medical History</h1>
                    <p class="mt-6 text-indigo-100 text-lg leading-relaxed">
                        Documenting co-existing conditions for <span class="font-bold text-white">{{ patient.name }}</span> is essential for accurate CKD risk stratification.
                    </p>
                </div>
                
                <div class="relative z-10">
                    <div class="bg-white/10 p-5 rounded-2xl border border-white/5 backdrop-blur-sm">
                        <h4 class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-2">Did you know?</h4>
                        <p class="text-sm">Comorbidities like Hypertension and Diabetes are the leading primary causes of Chronic Kidney Disease globally.</p>
                    </div>
                </div>

                <div class="absolute -top-10 -left-10 w-40 h-40 bg-indigo-500 rounded-full blur-3xl opacity-40"></div>
            </div>

            <div class="flex-1 p-8 lg:p-12">
                <div class="mb-10">
                    <div class="flex items-center space-x-2 text-indigo-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="text-sm font-bold uppercase tracking-widest">Clinical Assessment</span>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Comorbidities</h2>
                    <p class="text-gray-500 mt-1">Select all pre-existing conditions that apply to this patient.</p>
                </div>

                <form @submit.prevent="submit">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        <label 
                            v-for="c in comorbidities" 
                            :key="c.id"
                            class="relative flex items-center p-4 rounded-2xl border-2 cursor-pointer transition-all duration-200 group"
                            :class="form.comorbidities.includes(c.id) 
                                ? 'border-indigo-600 bg-indigo-50/50 ring-4 ring-indigo-50' 
                                : 'border-gray-100 hover:border-gray-300 hover:bg-gray-50'"
                        >
                            <input 
                                type="checkbox" 
                                :value="c.id" 
                                v-model="form.comorbidities" 
                                class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 transition-all"
                            />
                            <span 
                                class="ml-4 font-semibold transition-colors"
                                :class="form.comorbidities.includes(c.id) ? 'text-indigo-900' : 'text-gray-700'"
                            >
                                {{ c.name }}
                            </span>

                            <span v-if="form.comorbidities.includes(c.id)" class="absolute top-2 right-2 w-2 h-2 bg-indigo-600 rounded-full"></span>
                        </label>
                    </div>

                    <div class="mt-10 pt-8 border-t border-gray-100 flex items-center justify-between">
                        <Link :href="route('clinical-records.index')" class="text-sm font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest transition-colors">
                            Cancel
                        </Link>
                        
                        <PrimaryButton 
                            type="submit"
                            class="px-12 py-4 bg-indigo-600 shadow-xl shadow-indigo-100"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Saving...' : 'Update Records' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom styling for the scrollable area if the list is very long */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1;
}

/* Hide default checkbox focus if needed, but keeping for accessibility */
input[type="checkbox"]:focus {
    box-shadow: none;
}
</style>