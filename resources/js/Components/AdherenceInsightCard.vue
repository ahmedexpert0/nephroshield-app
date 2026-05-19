<template>
    <div v-if="loading" class="animate-pulse bg-slate-100 h-32 rounded-xl mb-6 border border-slate-200"></div>
    
    <div v-else-if="insight && insight.risk_level" :class="[
        'p-5 rounded-xl border-2 transition-all shadow-sm mb-6',
        insight.risk_level === 'High Risk' 
            ? 'bg-red-50 border-red-200 text-red-900' 
            : 'bg-emerald-50 border-emerald-200 text-emerald-900'
    ]">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="font-black uppercase text-[10px] tracking-widest opacity-70">Clinical Insight</h3>
                <p class="text-2xl font-black">{{ insight.adherence_rate }} Adherence</p>
            </div>
            <span :class="[
                'px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter',
                insight.risk_level === 'High Risk' ? 'bg-red-600 text-white' : 'bg-emerald-600 text-white'
            ]">
                {{ insight.risk_level }}
            </span>
        </div>

        <div class="space-y-3">
            <p class="text-sm font-medium leading-relaxed italic">
                "{{ insight.message }}"
            </p>

            <div class="flex items-center gap-4 pt-3 border-t border-black/5 text-[11px]">
                <div class="text-center bg-white/50 px-2 py-1 rounded">
                    <span class="block text-[9px] uppercase font-bold opacity-60">Last eGFR</span>
                    <span class="font-black">{{ insight.last_egfr }}</span>
                </div>
                <div v-if="insight.is_decline_consistent" class="flex items-center gap-1 text-red-600 font-bold underline decoration-wavy">
                    <span>⚠️ Correlation Detected</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps(['patientId']);

// الإصلاح 1: تعيين كائن فارغ كقيمة ابتدائية أو التحقق الصارم
const insight = ref(null);
const loading = ref(true);

onMounted(async () => {
    try {
        const response = await axios.get(route('doctor.patients.adherence.insight', props.patientId));
        
        // الإصلاح 2: التأكد من أننا نحدث الـ value
        if (response.data) {
            insight.value = response.data;
        }
    } catch (error) {
        console.error("Backend 500 Error:", error.response?.data || error.message);
    } finally {
        // ننهي التحميل في كل الحالات
        loading.value = false;
    }
});
</script>