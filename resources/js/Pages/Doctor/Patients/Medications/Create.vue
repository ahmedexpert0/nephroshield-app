<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({ patient: Object })

const form = useForm({
    has_diabetes_medication: false,
    has_cardio_medication: false,
    has_diuretic: false,
    total_medications: null,
})

const submit = () => {
    form.post(route('patients.medications.store', props.patient.id))
}
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4">
        <Head :title="`Medications - ${patient.name}`" />

        <div class="max-w-5xl w-full flex flex-col lg:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="hidden lg:flex flex-col lg:w-[35%] bg-indigo-700 p-12 text-white justify-between relative">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold tracking-tight">Medication History</h1>
                    <p class="mt-6 text-indigo-100 text-lg leading-relaxed">
                        Finalize the profile for <span class="font-bold text-white">{{ patient.name }}</span> by documenting their current pharmacological load.
                    </p>
                </div>
                
                <div class="relative z-10">
                    <div class="flex items-center space-x-3 bg-emerald-500/20 p-4 rounded-2xl border border-emerald-400/30 backdrop-blur-sm">
                        <span class="text-2xl">💊</span>
                        <p class="text-sm font-medium text-emerald-100">Medication data helps refine the risk score for drug-induced renal stress.</p>
                    </div>
                </div>

                <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
            </div>

            <div class="flex-1 p-8 lg:p-12">
                <div class="mb-10">
                    <h2 class="text-3xl font-bold text-gray-900">Patient Medications</h2>
                    <p class="text-gray-500 mt-1">Select all that apply to the current treatment plan.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-8">
                    
                    <div class="grid grid-cols-1 gap-4">
                        <label 
                            class="group flex items-center justify-between p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                            :class="form.has_diabetes_medication ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-100 hover:border-gray-200'"
                        >
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl transition-colors" :class="form.has_diabetes_medication ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-400'">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">Diabetes Medication</p>
                                    <p class="text-xs text-gray-500">Includes Insulin, Metformin, or SGLT2 inhibitors.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="form.has_diabetes_medication" class="h-6 w-6 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                        </label>

                        <label 
                            class="group flex items-center justify-between p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                            :class="form.has_cardio_medication ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-100 hover:border-gray-200'"
                        >
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl transition-colors" :class="form.has_cardio_medication ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-400'">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">Cardiovascular Medication</p>
                                    <p class="text-xs text-gray-500">ACE inhibitors, Statins, or Beta-blockers.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="form.has_cardio_medication" class="h-6 w-6 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                        </label>

                        <label 
                            class="group flex items-center justify-between p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                            :class="form.has_diuretic ? 'border-indigo-600 bg-indigo-50/50' : 'border-gray-100 hover:border-gray-200'"
                        >
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl transition-colors" :class="form.has_diuretic ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-400'">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">Diuretic Usage</p>
                                    <p class="text-xs text-gray-500">Any water pills or fluid management therapy.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="form.has_diuretic" class="h-6 w-6 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                        </label>
                    </div>

                    <div class="pt-4">
                        <InputLabel value="Total Daily Medications (Count)" />
                        <TextInput 
                            type="number" 
                            v-model="form.total_medications" 
                            class="block w-full mt-1" 
                            placeholder="e.g. 5" 
                        />
                        <InputError :message="form.errors.total_medications" class="mt-1" />
                    </div>

                    <div class="pt-8 flex items-center justify-between border-t border-gray-100">
                        <Link :href="route('clinical-records.index')" class="text-sm font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest">
                            Cancel
                        </Link>
                        <PrimaryButton 
                            class="px-12 py-4 bg-emerald-600 hover:bg-emerald-700 shadow-xl shadow-emerald-100 text-white border-none"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Saving...' : 'Finish & View Analysis' }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Standard transition for the toggle cards */
label {
    user-select: none;
}
</style>