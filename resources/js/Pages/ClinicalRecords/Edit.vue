<script setup>
import { useForm, Link, Head } from '@inertiajs/vue3'
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    record: Object,
    patients: Array
})

const form = useForm({
    user_id: props.record.user_id,
    egfr: props.record.egfr,
    creatinine: props.record.creatinine,
    urea: props.record.urea,
    albumin: props.record.albumin,
    systolic_bp: props.record.systolic_bp,
    diastolic_bp: props.record.diastolic_bp,
    cholesterol: props.record.cholesterol,
    triglycerides: props.record.triglycerides,
    hemoglobin: props.record.hemoglobin,
    glycohemoglobin: props.record.glycohemoglobin,
    uric_acid: props.record.uric_acid,
    waist_circumference: props.record.waist_circumference,
    recorded_at: props.record.recorded_at
})

function submit() {
    form.put(route('clinical-records.update', props.record.id));
}
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4">
        <Head title="Edit Record" />

        <div class="max-w-5xl w-full flex flex-col lg:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="hidden lg:flex flex-col lg:w-[35%] bg-indigo-700 p-12 text-white justify-between relative">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold tracking-tight text-white">Update Data</h1>
                    <p class="mt-6 text-indigo-100 text-lg leading-relaxed">
                        Precision matters. Ensure the patient's updated laboratory values are accurate for the best prediction results.
                    </p>
                </div>
                
                <div class="relative z-10 space-y-4">
                    <div class="flex items-center space-x-3 bg-white/10 p-4 rounded-2xl border border-white/5 backdrop-blur-sm">
                        <span class="text-2xl">📝</span>
                        <div class="text-xs">
                            <p class="font-bold uppercase opacity-60">Record ID</p>
                            <p class="text-sm">#{{ props.record.id }}</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-indigo-500 rounded-full blur-3xl opacity-50"></div>
            </div>

            <div class="flex-1 p-8 lg:p-12 overflow-y-auto max-h-[85vh]">
                <div class="mb-10 flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Edit Record</h2>
                        <p class="text-gray-500 mt-1">Modify the clinical parameters below.</p>
                    </div>
                    <Link :href="route('clinical-records.index')" class="text-gray-400 hover:text-indigo-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </Link>
                </div>

                <form @submit.prevent="submit" class="space-y-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-2xl border border-gray-100 transition-all hover:border-indigo-200">
                        <div class="space-y-1">
                            <InputLabel value="Patient Name" />
                            <select v-model="form.user_id" class="custom-select block w-full">
                                <option v-for="patient in patients" :key="patient.id" :value="patient.id">{{ patient.name }}</option>
                            </select>
                            <InputError :message="form.errors.user_id" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Examination Date" />
                            <TextInput type="date" class="block w-full" v-model="form.recorded_at" required />
                            <InputError :message="form.errors.recorded_at" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        
                        <div class="sm:col-span-2 xl:col-span-3 border-b border-gray-100 pb-2">
                            <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-widest">Renal Indicators</h3>
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="eGFR" />
                            <TextInput type="number" step="0.01" v-model="form.egfr" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Creatinine" />
                            <TextInput type="number" step="0.01" v-model="form.creatinine" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Albumin" />
                            <TextInput type="number" step="0.01" v-model="form.albumin" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Urea" />
                            <TextInput type="number" step="0.01" v-model="form.urea" class="w-full" />
                        </div>

                        <div class="sm:col-span-2 xl:col-span-3 border-b border-gray-100 pb-2 mt-4">
                            <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-widest">Vital Signs</h3>
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Systolic BP" />
                            <TextInput type="number" v-model="form.systolic_bp" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Diastolic BP" />
                            <TextInput type="number" v-model="form.diastolic_bp" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Hemoglobin" />
                            <TextInput type="number" step="0.01" v-model="form.hemoglobin" class="w-full" />
                        </div>

                        <div class="sm:col-span-2 xl:col-span-3 border-b border-gray-100 pb-2 mt-4">
                            <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-widest">Blood Chemistry</h3>
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Cholesterol" />
                            <TextInput type="number" step="0.01" v-model="form.cholesterol" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Triglycerides" />
                            <TextInput type="number" step="0.01" v-model="form.triglycerides" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Glycohemoglobin" />
                            <TextInput type="number" step="0.01" v-model="form.glycohemoglobin" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Uric Acid" />
                            <TextInput type="number" step="0.01" v-model="form.uric_acid" class="w-full" />
                        </div>
                        <div class="space-y-1">
                            <InputLabel value="Waist (cm)" />
                            <TextInput type="number" step="0.01" v-model="form.waist_circumference" class="w-full" />
                        </div>
                    </div>

                    <div class="pt-10 flex items-center justify-between gap-4">
                        <Link :href="route('clinical-records.index')" class="text-sm font-medium text-gray-400 hover:text-gray-600 underline">
                            Discard Changes
                        </Link>
                        <PrimaryButton 
                            class="px-10 py-3.5 bg-indigo-600 shadow-xl shadow-indigo-100"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Updating...' : 'Update Record' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Matching the custom select from previous pages */
.custom-select {
    @apply rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-all py-3;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236366F1'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1.5em;
}

/* Ensure smooth scrolling on form side */
form::-webkit-scrollbar {
    width: 6px;
}
form::-webkit-scrollbar-thumb {
    background-color: #e2e8f0;
    border-radius: 10px;
}
</style>