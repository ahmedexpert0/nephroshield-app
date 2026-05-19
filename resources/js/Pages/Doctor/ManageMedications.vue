<script setup>
import { ref, computed } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';

const props = defineProps({
    patient: Object,
    allMeds: Array,      // كل الأدوية من Seeder
    currentMeds: Array   // الأدوية المفعلة حالياً للمريض
});

// إعداد النموذج مع المعرفات المفعلة مسبقاً
const form = useForm({
    medication_ids: props.currentMeds.map(m => m.kidney_medication_id)
});

const searchQuery = ref('');

// فلترة الأدوية للبحث السريع (حسب الاسم التجاري أو الفئة)
const filteredMeds = computed(() => {
    return props.allMeds.filter(med => 
        med.trade_name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        med.category.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});

const toggleMed = (id) => {
    const index = form.medication_ids.indexOf(id);
    if (index > -1) {
        form.medication_ids.splice(index, 1);
    } else {
        form.medication_ids.push(id);
    }
};

const submit = () => {
    form.post(route('doctor.patients.meds.store', props.patient.id), {
        preserveScroll: true,
        onSuccess: () => alert('Medications Updated Successfully')
    });
};
</script>

<template>
    <Head title="Manage Medications" />

    <div class="max-w-5xl mx-auto p-6">
        <div class="mb-8 flex justify-between items-end border-b pb-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Prescription Control</h1>
                <p class="text-slate-500">Assigning medications for: <span class="font-bold text-blue-600">{{ patient.name }}</span></p>
            </div>
            <button 
                @click="submit"
                :disabled="form.processing"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-bold transition shadow-lg shadow-emerald-100 disabled:opacity-50"
            >
                {{ form.processing ? 'Saving...' : 'Update Treatment Plan' }}
            </button>
        </div>

        <div class="mb-6">
            <input 
                v-model="searchQuery"
                type="text" 
                placeholder="Search by Medicine Name (e.g. Co-Aprovel) or Category..."
                class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div 
                v-for="med in filteredMeds" 
                :key="med.id"
                @click="toggleMed(med.id)"
                :class="[
                    'p-4 rounded-xl border-2 cursor-pointer transition all duration-200 relative overflow-hidden',
                    form.medication_ids.includes(med.id) 
                        ? 'border-blue-500 bg-blue-50 shadow-md' 
                        : 'border-slate-100 bg-white hover:border-slate-300'
                ]"
            >
                <div v-if="form.medication_ids.includes(med.id)" class="absolute top-2 right-2 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>

                <div class="pr-6">
                    <h3 class="font-black text-slate-800 text-lg leading-tight">{{ med.trade_name }}</h3>
                    <p class="text-xs text-slate-500 italic mb-2">{{ med.generic_name }}</p>
                    <span class="inline-block px-2 py-0.5 bg-slate-200 text-slate-700 rounded text-[10px] font-bold uppercase tracking-wider">
                        {{ med.category }}
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-10 p-4 bg-slate-900 rounded-2xl text-white flex justify-between items-center sticky bottom-6 shadow-2xl">
            <div class="flex items-center gap-4">
                <div class="bg-blue-500 p-3 rounded-xl">
                    <span class="font-black text-xl">{{ form.medication_ids.length }}</span>
                </div>
                <div>
                    <p class="font-bold text-sm">Medications Selected</p>
                    <p class="text-xs text-slate-400">The patient will only see these in their daily log.</p>
                </div>
            </div>
        </div>
    </div>
</template>