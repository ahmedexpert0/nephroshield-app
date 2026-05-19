<script setup>
import { computed, ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import Chart from 'chart.js/auto';

const props = defineProps(['patientData', 'can', 'authUser']);

const egfrChart = ref(null);
const bpChart = ref(null);
const selectedMedication = ref(null);
const showMedicationModal = ref(false);

const formatDate = (date) => {
    if(!date) return '--';
    return new Date(date).toLocaleDateString('en-GB', {
        year: 'numeric', month: 'short', day: 'numeric'
    });
};

// Determine user role
const isDoctor = computed(() => props.can?.edit === true || props.authUser?.role === 'doctor');
const isPatient = computed(() => !isDoctor.value);

// Handle logout with POST method
const handleLogout = () => {
    router.post(route('logout'));
};

// SVG Icons
const svgIcons = {
    user: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>`,
    email: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>`,
    kidney: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>`,
    chart: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>`,
    trendUp: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>`,
    trendDown: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.511m-3.182 5.51l-5.511-3.181" /></svg>`,
    clipboard: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>`,
    medication: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zm0 4.5c0 2.278-3.694 4.125-8.25 4.125S3.75 13.153 3.75 10.875m16.5 4.5c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" /></svg>`,
    chemical: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3L15.75 9M9.75 9L15.75 3M12 12.75L15 15.75M12 12.75L9 15.75M12 12.75V21" /></svg>`,
    environmental: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>`,
    emptyData: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" /></svg>`,
    home: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>`,
    calendar: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>`,
    info: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>`,
    arrowRight: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>`,
};

// Get CKD stage based on eGFR - with increasing color intensity
const getCKDStage = (egfr) => {
    if (!egfr) return null;
    if (egfr >= 90) return { 
        stage: 'Stage 1', 
        color: '#14b8a6', 
        bg: '#10b98108',
        border: '#10b98130',
        textColor: '#065f46',
        risk: 'Low Risk',
        description: 'Normal kidney function with signs of kidney damage.'
    };
    if (egfr >= 60) return { 
        stage: 'Stage 2', 
        color: '#22c55e',
        bg: '#84cc1608',
        border: '#84cc1630',
        textColor: '#3f6212',
        risk: 'Mild Risk',
        description: 'Mildly decreased kidney function.'
    };
    if (egfr >= 45) return { 
        stage: 'Stage 3a', 
        color: '#f59e0b',
        bg: '#f59e0b08',
        border: '#f59e0b30',
        textColor: '#92400e',
        risk: 'Moderate Risk',
        description: 'Mild to moderate loss of kidney function.'
    };
    if (egfr >= 30) return { 
        stage: 'Stage 3b', 
        color: '#ea580c',
        bg: '#ea580c08',
        border: '#ea580c30',
        textColor: '#9a3412',
        risk: 'High Risk',
        description: 'Moderate to severe loss of kidney function.'
    };
    if (egfr >= 15) return { 
        stage: 'Stage 4', 
        color: '#dc2626',
        bg: '#dc262608',
        border: '#dc262630',
        textColor: '#991b1b',
        risk: 'Very High Risk',
        description: 'Severe loss of kidney function.'
    };
    return { 
        stage: 'Stage 5', 
        color: '#991b1b',
        bg: '#991b1b08',
        border: '#991b1b30',
        textColor: '#7f1d1d',
        risk: 'Critical Risk',
        description: 'Kidney failure.'
    };
};

// Get current CKD stage from latest record
const currentCKDStage = computed(() => {
    const latestRecord = props.patientData.records?.[0];
    if (!latestRecord?.egfr) {
        return { hasData: false };
    }
    const stageInfo = getCKDStage(latestRecord.egfr);
    return {
        hasData: true,
        ...stageInfo,
        egfr: latestRecord.egfr
    };
});

// Get theme color (from stage or default)
const themeColor = computed(() => {
    return currentCKDStage.value.hasData ? currentCKDStage.value.color : '#09BC8A';
});

// Calculate eGFR decline rate
const egfrDeclineRate = computed(() => {
    const records = [...props.patientData.records].filter(r => r.egfr);
    if (records.length < 2) return null;
    
    const oldest = records[records.length - 1];
    const newest = records[0];
    const timeDiffMonths = (new Date(newest.recorded_at) - new Date(oldest.recorded_at)) / (1000 * 60 * 60 * 24 * 30);
    const decline = ((oldest.egfr - newest.egfr) / timeDiffMonths).toFixed(1);
    
    return {
        rate: decline,
        isDeclining: decline > 0,
        timeMonths: timeDiffMonths.toFixed(1)
    };
});

// Prepare chart data
const egfrTrendData = computed(() => {
    const records = [...props.patientData.records].reverse();
    return {
        labels: records.map(r => formatDate(r.recorded_at)),
        values: records.map(r => r.egfr)
    };
});

const bpTrendData = computed(() => {
    const records = [...props.patientData.records].reverse().filter(r => r.systolic_bp && r.diastolic_bp);
    return {
        labels: records.map(r => formatDate(r.recorded_at)),
        systolic: records.map(r => r.systolic_bp),
        diastolic: records.map(r => r.diastolic_bp)
    };
});

const hasClinicalData = computed(() => {
    return props.patientData.records && props.patientData.records.length > 0;
});

// Get patient-friendly recommendation
const getStageRecommendation = (stage) => {
    if (!stage) return '';
    if (stage.includes('Stage 1')) return 'Keep monitoring blood pressure and blood sugar. Avoid medications that can harm kidneys.';
    if (stage.includes('Stage 2')) return 'Check kidney function yearly. Control blood pressure below 130/80.';
    if (stage.includes('Stage 3a')) return 'Visit a kidney doctor. Get blood tests every 6 months.';
    if (stage.includes('Stage 3b')) return 'Strict blood pressure control. Monthly monitoring needed.';
    if (stage.includes('Stage 4')) return 'Start learning about dialysis options. Follow a kidney-friendly diet.';
    if (stage.includes('Stage 5')) return 'Discuss dialysis or transplant immediately with your doctor.';
    return 'Regular check-ups recommended.';
};

// Initialize charts
onMounted(() => {
    if (!hasClinicalData.value) return;
    
    if (egfrTrendData.value.labels.length > 0 && egfrChart.value) {
        new Chart(egfrChart.value, {
            type: 'line',
            data: {
                labels: egfrTrendData.value.labels,
                datasets: [{
                    label: 'eGFR (mL/min)',
                    data: egfrTrendData.value.values,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: (ctx) => {
                        const value = ctx.raw;
                        if (value >= 60) return '#10b981';
                        if (value >= 30) return '#f59e0b';
                        return '#ef4444';
                    },
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: { y: { title: { display: true, text: 'eGFR (mL/min)' }, min: 0, grid: { color: '#e5e7eb' } } }
            }
        });
    }
    
    if (bpTrendData.value.labels.length > 0 && bpChart.value) {
        new Chart(bpChart.value, {
            type: 'line',
            data: {
                labels: bpTrendData.value.labels,
                datasets: [
                    { label: 'Systolic BP (mmHg)', data: bpTrendData.value.systolic, borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0.4, pointRadius: 4 },
                    { label: 'Diastolic BP (mmHg)', data: bpTrendData.value.diastolic, borderColor: '#f59e0b', backgroundColor: 'rgba(245, 158, 11, 0.1)', fill: true, tension: 0.4, pointRadius: 4 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { title: { display: true, text: 'Blood Pressure (mmHg)' }, grid: { color: '#e5e7eb' } } } }
        });
    }
});
</script>

<template>
  <div class="min-h-screen" :style="{ background: `linear-gradient(135deg, ${currentCKDStage.hasData ? currentCKDStage.bg : '#f0fdf4'} 0%, #F8FAFC 100%)` }">
    
    <!-- Navigation Bar - Role Based -->
    <nav class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 border-b" :style="{ borderBottomColor: currentCKDStage.hasData ? currentCKDStage.border : '#e2e8f0' }">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <!-- Logo - Icon color changes based on CKD stage, text stays black -->
<Link :href="isDoctor ? route('doctor.dashboard') : route('patient.dashboard')" class="flex items-center gap-2 group">
    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white shadow-md transition-all duration-300" 
         :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
        <div class="logo-icon"><img :src="'/second-app/images/logo.svg'" /></div>
    </div>
    <span class="font-bold text-slate-800 text-lg">NephroShield</span>
</Link>
          
          <!-- Navigation Links - Different for Doctor vs Patient -->
          <div class="hidden md:flex items-center gap-6">
            <!-- Doctor Navigation -->
            <template v-if="isDoctor">
              <Link :href="route('doctor.dashboard')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Dashboard</Link>
              <Link :href="route('doctor.patients.index')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">My Patients</Link>
              <Link :href="route('clinical-records.index')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Records</Link>
              <Link :href="route('ckd.assessment')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">AI Assessment</Link>
             
            </template>
            
            <!-- Patient Navigation -->
            <template v-else>
              <Link :href="route('patient.dashboard')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Dashboard</Link>
              <Link :href="route('patient.profile1')" class="text-sm font-medium pb-1" :style="{ color: themeColor, borderBottom: `2px solid ${themeColor}` }">My Profile</Link>
              <Link :href="route('patient.health-portal')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Health Report</Link>
              <Link :href="route('patient.meds.daily')" class="text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">Daily Meds</Link>
              
            </template>
          </div>
          
          <!-- User Menu with Logout Form (POST method) -->
          <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 text-sm text-slate-500 bg-white/50 px-3 py-1.5 rounded-full">
              <div class="w-4 h-4" v-html="svgIcons.calendar"></div>
              <span>{{ new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) }}</span>
            </div>
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md" :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
              {{ patientData.info.name?.charAt(0) || 'P' }}
            </div>
            <form @submit.prevent="handleLogout" class="inline">
              <button type="submit" class="text-slate-500 hover:text-red-600 transition text-sm font-medium flex items-center gap-1.5 px-2 py-1 rounded-lg hover:bg-red-50">
                <div class="w-4 h-4" v-html="svgIcons.medication"></div>
                <span class="hidden sm:inline">Sign Out</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
      
      <!-- Patient Header -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 p-6">
        <div class="flex justify-between items-start flex-wrap gap-4">
          <div class="flex items-center gap-5">
            <div class="w-20 h-20 rounded-2xl flex items-center justify-center shadow-lg" :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
              <div class="w-10 h-10 text-white" v-html="svgIcons.user"></div>
            </div>
            <div>
              <h1 class="text-3xl font-bold text-slate-800">{{ patientData.info.name }}</h1>
              <div class="flex items-center gap-2 mt-1 text-slate-500">
                <div class="w-4 h-4" v-html="svgIcons.email"></div>
                <span>{{ patientData.info.email }}</span>
              </div>
              <div class="flex items-center gap-2 mt-1 text-slate-400 text-sm">
                <div class="w-4 h-4" v-html="svgIcons.calendar"></div>
                <span>Patient since {{ new Date().getFullYear() }}</span>
              </div>
            </div>
          </div>
          <div v-if="isDoctor" class="backdrop-blur-sm px-5 py-2 rounded-xl text-sm font-medium shadow-sm" :style="{ background: `${themeColor}15`, border: `1px solid ${themeColor}30`, color: themeColor }">
            Doctor View
          </div>
        </div>
      </div>

      <!-- CKD Stage Card with Circle Gauge -->
      <div v-if="currentCKDStage.hasData" class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 p-6 overflow-hidden relative transition-all">
        <!-- Color accent bar - intensity increases with stage -->
        <div class="absolute top-0 left-0 right-0 h-1.5" :style="{ background: currentCKDStage.color }"></div>
        
        <div class="flex flex-col lg:flex-row gap-8 items-center">
          <div class="flex-1">
            <div class="flex items-center gap-3 mb-4">
              <div class="w-10 h-10" :style="{ color: currentCKDStage.color }" v-html="svgIcons.kidney"></div>
              <h2 class="text-xl font-semibold text-slate-800">Chronic Kidney Disease</h2>
            </div>
            <div class="space-y-3">
              <p class="text-4xl font-bold" :style="{ color: currentCKDStage.color }">{{ currentCKDStage.stage }}</p>
              <p class="text-slate-600 text-lg leading-relaxed">{{ currentCKDStage.description }}</p>
              <div class="flex flex-wrap gap-4 pt-3">
                <div class="backdrop-blur-sm bg-white/50 rounded-xl px-4 py-2 shadow-sm">
                  <span class="text-xs text-slate-500">Current eGFR</span>
                  <p class="text-2xl font-bold text-slate-800">{{ currentCKDStage.egfr }} <span class="text-sm font-normal">mL/min</span></p>
                </div>
                <div class="backdrop-blur-sm bg-white/50 rounded-xl px-4 py-2 shadow-sm">
                  <span class="text-xs text-slate-500">Risk Level</span>
                  <p class="text-xl font-bold" :style="{ color: currentCKDStage.color }">{{ currentCKDStage.risk }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Circle Gauge -->
          <div class="relative">
            <svg class="w-44 h-44 transform -rotate-90">
              <circle cx="88" cy="88" r="78" fill="none" stroke="rgba(0,0,0,0.05)" stroke-width="12"/>
              <circle cx="88" cy="88" r="78" fill="none" :stroke="currentCKDStage.color" stroke-width="12" 
                      stroke-dasharray="490" :stroke-dashoffset="490 - (490 * Math.min(currentCKDStage.egfr / 120, 1))"
                      stroke-linecap="round"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
              <span class="text-3xl font-bold text-slate-800">{{ currentCKDStage.egfr }}</span>
              <span class="text-xs text-slate-400">eGFR</span>
            </div>
          </div>

          <div class="flex-1 backdrop-blur-sm bg-white/50 rounded-xl p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-700 mb-2">Recommendation</p>
            <p class="text-sm text-slate-600 leading-relaxed">{{ getStageRecommendation(currentCKDStage.stage) }}</p>
            <p class="text-xs text-slate-400 mt-3">eGFR = Estimated kidney function. Normal is 90 or higher.</p>
          </div>
        </div>
      </div>

      <div v-else class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 p-12 text-center">
        <div class="w-20 h-20 mx-auto text-slate-300 mb-4" v-html="svgIcons.emptyData"></div>
        <h3 class="text-xl font-semibold text-slate-700 mb-2">No Clinical Records Available</h3>
        <p class="text-slate-500">Add clinical records to determine CKD stage</p>
      </div>

      <!-- Action Buttons - Role Based -->
      <div class="flex gap-4 flex-wrap">
        <!-- Doctor: Manage Medications (assign meds to patient) -->
        <Link 
          v-if="isDoctor" 
          :href="route('doctor.patients.meds.manage', patientData.info.id)"
          class="text-white px-6 py-3 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2 shadow-md" 
          :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }"
        >
          <div class="w-4 h-4" v-html="svgIcons.medication"></div>
          Manage Medications for {{ patientData.info.name.split(' ')[0] }}
        </Link>
        
        <!-- Patient: My Daily Medications -->
        <Link 
          v-else
          :href="route('patient.meds.daily')"
          class="text-white px-6 py-3 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2 shadow-md" 
          :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }"
        >
          <div class="w-4 h-4" v-html="svgIcons.medication"></div>
          My Daily Medications
        </Link>
        
        <!-- Doctor: Back to Patients List -->
        <Link 
          v-if="isDoctor"
          :href="route('doctor.patients.index')"
          class="bg-white/70 backdrop-blur-sm border border-white/50 text-slate-700 px-6 py-3 rounded-xl text-sm font-medium hover:bg-white transition flex items-center gap-2"
        >
          <div class="w-4 h-4" v-html="svgIcons.home"></div>
          Back to Patients
        </Link>
        
        <!-- Patient: Message Doctor -->
        <Link 
          v-else
          href="/messages"
          class="bg-white/70 backdrop-blur-sm border border-white/50 text-slate-700 px-6 py-3 rounded-xl text-sm font-medium hover:bg-white transition flex items-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
          Message Doctor
        </Link>
      </div>

      <!-- Charts Section -->
      <div v-if="hasClinicalData">
        
        <!-- eGFR Trend Chart -->
        <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 p-6 mb-6">
          <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
            <div class="flex items-center gap-3">
              <div class="w-6 h-6" :style="{ color: themeColor }" v-html="svgIcons.chart"></div>
              <h3 class="font-semibold text-slate-800 text-lg">eGFR Trend Over Time</h3>
            </div>
            <div class="text-xs text-slate-500 bg-white/50 px-3 py-1 rounded-full">Normal: ≥60 | CKD: &lt;60</div>
          </div>
          <div class="h-80"><canvas ref="egfrChart"></canvas></div>
          <div class="mt-5 p-4 rounded-xl" :style="{ background: `${themeColor}10`, border: `1px solid ${themeColor}20` }">
            <p class="text-sm font-medium" :style="{ color: themeColor }">What this means:</p>
            <p class="text-sm text-slate-600 mt-1">eGFR shows how well your kidneys are filtering waste. A decline may indicate progression of kidney disease.</p>
          </div>
        </div>

        <!-- Blood Pressure Chart -->
        <div v-if="bpTrendData.labels.length > 0" class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 p-6 mb-6">
          <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
            <div class="flex items-center gap-3">
              <div class="w-6 h-6 text-red-500" v-html="svgIcons.chart"></div>
              <h3 class="font-semibold text-slate-800 text-lg">Blood Pressure History</h3>
            </div>
            <div class="text-xs text-slate-500 bg-white/50 px-3 py-1 rounded-full">Target: &lt;130/80 mmHg</div>
          </div>
          <div class="h-80"><canvas ref="bpChart"></canvas></div>
          <div class="mt-4 p-3 bg-white/50 rounded-lg text-sm text-slate-600">High blood pressure can damage kidneys over time. Keeping it under control helps protect kidney function.</div>
        </div>
      </div>

      <!-- Clinical Records Table -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
        <div class="px-6 py-4" :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
          <div class="flex items-center gap-2">
            <div class="w-5 h-5 text-white" v-html="svgIcons.clipboard"></div>
            <h2 class="font-semibold text-white text-xl">Clinical Records</h2>
          </div>
          <p class="text-white/80 text-sm mt-1">Laboratory results and measurements</p>
        </div>
        <div v-if="patientData.records?.length > 0" class="overflow-x-auto">
          <table class="w-full text-left">
            <thead :style="{ background: `${themeColor}15` }">
              <tr>
                <th class="p-3 text-sm font-semibold text-slate-600">Date</th>
                <th class="p-3 text-sm font-semibold text-slate-600">eGFR</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Creatinine</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Urea</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Systolic BP</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Diastolic BP</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Cholesterol</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Hemoglobin</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="record in patientData.records" :key="record.id" class="hover:bg-slate-50 transition">
                <td class="p-3 text-sm text-slate-700">{{ formatDate(record.recorded_at) }}</td>
                <td class="p-3"><span :class="record.egfr < 60 ? 'text-red-600' : 'text-green-600'" class="text-sm font-medium">{{ record.egfr || '--' }}</span></td>
                <td class="p-3 text-sm text-slate-700">{{ record.creatinine || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ record.urea || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ record.systolic_bp || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ record.diastolic_bp || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ record.cholesterol || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ record.hemoglobin || '--' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="p-12 text-center">
          <div class="w-16 h-16 mx-auto text-slate-300 mb-3" v-html="svgIcons.emptyData"></div>
          <p class="text-slate-500">No clinical records available</p>
        </div>
      </div>

      <!-- Comorbidities Section -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-red-600 to-rose-600">
          <div class="flex items-center gap-2">
            <div class="w-5 h-5 text-white" v-html="svgIcons.hospital"></div>
            <h2 class="font-semibold text-white text-xl">Chronic Diseases & Comorbidities</h2>
          </div>
        </div>
        <div v-if="patientData.comorbidities?.length > 0" class="p-6">
          <div class="flex flex-wrap gap-3">
            <div v-for="c in patientData.comorbidities" :key="c.id" class="bg-white/50 backdrop-blur-sm border border-white/50 rounded-xl px-4 py-3">
              <p class="text-sm font-medium text-slate-800">{{ c.name }}</p>
              <p class="text-xs text-slate-500 mt-1">Diagnosed: {{ formatDate(c.pivot?.diagnosed_at) || 'Date not recorded' }}</p>
            </div>
          </div>
        </div>
        <div v-else class="p-12 text-center">
          <div class="w-16 h-16 mx-auto text-slate-300 mb-3" v-html="svgIcons.emptyData"></div>
          <p class="text-slate-500">No comorbidities recorded</p>
        </div>
      </div>

      <!-- Medications Section -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-600">
          <div class="flex items-center gap-2">
            <div class="w-5 h-5 text-white" v-html="svgIcons.medication"></div>
            <h2 class="font-semibold text-white text-xl">Medication Records</h2>
          </div>
          <p class="text-green-100 text-sm mt-1">Click on any medication card to view full details</p>
        </div>
        <div v-if="patientData.medications?.length > 0" class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="med in patientData.medications" :key="med.id" @click="selectedMedication = med; showMedicationModal = true" 
                 class="bg-white/50 backdrop-blur-sm border border-white/50 rounded-xl p-4 cursor-pointer hover:shadow-lg transition-all hover:scale-[1.02]">
              <div class="flex items-center justify-between mb-3">
                <div class="w-8 h-8" :style="{ color: themeColor }" v-html="svgIcons.medication"></div>
                <div class="flex gap-1">
                  <span v-if="med.has_diabetes_medication" class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">Diabetes</span>
                  <span v-if="med.has_cardio_medication" class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs">Cardio</span>
                  <span v-if="med.has_diuretic" class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full text-xs">Diuretic</span>
                </div>
              </div>
              <p class="text-3xl font-bold text-slate-800">{{ med.total_medications }}</p>
              <p class="text-xs text-slate-500">Total medications</p>
              <p class="text-xs mt-3" :style="{ color: themeColor }">Click for details →</p>
            </div>
          </div>
        </div>
        <div v-else class="p-12 text-center">
          <div class="w-16 h-16 mx-auto text-slate-300 mb-3" v-html="svgIcons.emptyData"></div>
          <p class="text-slate-500">No medications recorded</p>
        </div>
      </div>

      <!-- Chemical Analysis Section -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-blue-600">
          <div class="flex items-center gap-2">
            <div class="w-5 h-5 text-white" v-html="svgIcons.chemical"></div>
            <h2 class="font-semibold text-white text-xl">Chemical Analysis</h2>
          </div>
          <p class="text-indigo-100 text-sm mt-1">Heavy metals and chemical markers in blood</p>
        </div>
        <div v-if="patientData.chemicals?.length > 0" class="overflow-x-auto">
          <table class="w-full text-left">
            <thead :style="{ background: `${themeColor}15` }">
              <tr>
                <th class="p-3 text-sm font-semibold text-slate-600">Date</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Blood Lead</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Blood Cadmium</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Blood Selenium</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Blood Cobalt</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Total Mercury</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="ch in patientData.chemicals" :key="ch.id" class="hover:bg-slate-50 transition">
                <td class="p-3 text-sm text-slate-700">{{ formatDate(ch.created_at) }}</td>
                <td class="p-3"><span :class="ch.blood_lead > 5 ? 'text-red-600' : 'text-green-600'" class="text-sm font-medium">{{ ch.blood_lead || '--' }}</span></td>
                <td class="p-3 text-sm text-slate-700">{{ ch.blood_cadmium || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.blood_selenium || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.blood_cobalt || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.total_mercury || '--' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="p-12 text-center">
          <div class="w-16 h-16 mx-auto text-slate-300 mb-3" v-html="svgIcons.emptyData"></div>
          <p class="text-slate-500">No chemical analysis records available</p>
        </div>
      </div>

      <!-- Environmental & Nutritional Analysis Section -->
      <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-teal-600 to-cyan-600">
          <div class="flex items-center gap-2">
            <div class="w-5 h-5 text-white" v-html="svgIcons.environmental"></div>
            <h2 class="font-semibold text-white text-xl">Environmental & Nutritional Analysis</h2>
          </div>
          <p class="text-teal-100 text-sm mt-1">Vitamins, minerals, and environmental exposure markers</p>
        </div>
        <div v-if="patientData.chemicals?.length > 0" class="overflow-x-auto">
          <table class="w-full text-left">
            <thead :style="{ background: `${themeColor}15` }">
              <tr>
                <th class="p-3 text-sm font-semibold text-slate-600">Date</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Vitamin D</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Vitamin A</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Vitamin E</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Sodium</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Lycopene</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Lutein</th>
                <th class="p-3 text-sm font-semibold text-slate-600">Silicon</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="ch in patientData.chemicals" :key="ch.id" class="hover:bg-slate-50 transition">
                <td class="p-3 text-sm text-slate-700">{{ formatDate(ch.created_at) }}</td>
                <td class="p-3"><span :class="ch.vitamin_d < 20 ? 'text-red-600' : 'text-green-600'" class="text-sm font-medium">{{ ch.vitamin_d || '--' }}</span></td>
                <td class="p-3 text-sm text-slate-700">{{ ch.vitamin_a || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.vitamin_e || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.sodium || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.lycopene || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.lutein_zeaxanthin || '--' }}</td>
                <td class="p-3 text-sm text-slate-700">{{ ch.silicon || '--' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="p-12 text-center">
          <div class="w-16 h-16 mx-auto text-slate-300 mb-3" v-html="svgIcons.emptyData"></div>
          <p class="text-slate-500">No environmental analysis records available</p>
        </div>
      </div>

      <!-- Medication Details Modal -->
      <div v-if="showMedicationModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="showMedicationModal = false">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl">
          <div class="p-6 text-white" :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
            <div class="flex justify-between items-center">
              <div class="flex items-center gap-3">
                <div class="w-6 h-6 text-white" v-html="svgIcons.medication"></div>
                <h3 class="text-xl font-bold">Medication Details</h3>
              </div>
              <button @click="showMedicationModal = false" class="text-white/80 hover:text-white text-3xl leading-none">&times;</button>
            </div>
          </div>
          <div class="p-5 space-y-4">
            <div class="rounded-xl p-4 text-center" :style="{ background: `${themeColor}10` }">
              <p class="text-xs text-slate-500">Total Medications</p>
              <p class="text-3xl font-bold" :style="{ color: themeColor }">{{ selectedMedication?.total_medications }}</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div class="bg-blue-50 rounded-xl p-3 text-center">
                <p class="text-xs font-medium text-blue-800">Diabetes Medication</p>
                <p class="text-lg font-bold mt-1">{{ selectedMedication?.has_diabetes_medication ? 'Yes' : 'No' }}</p>
              </div>
              <div class="bg-red-50 rounded-xl p-3 text-center">
                <p class="text-xs font-medium text-red-800">Cardio Medication</p>
                <p class="text-lg font-bold mt-1">{{ selectedMedication?.has_cardio_medication ? 'Yes' : 'No' }}</p>
              </div>
              <div class="bg-amber-50 rounded-xl p-3 text-center">
                <p class="text-xs font-medium text-amber-800">Diuretics</p>
                <p class="text-lg font-bold mt-1">{{ selectedMedication?.has_diuretic ? 'Yes' : 'No' }}</p>
              </div>
              <div class="bg-slate-50 rounded-xl p-3 text-center">
                <p class="text-xs font-medium text-slate-600">Recorded</p>
                <p class="text-xs font-bold mt-1">{{ formatDate(selectedMedication?.created_at) }}</p>
              </div>
            </div>
          </div>
          <div class="p-5 pt-0">
            <button @click="showMedicationModal = false" class="w-full py-3 rounded-xl font-bold hover:shadow-lg transition-all text-white" :style="{ background: `linear-gradient(135deg, ${themeColor}, ${themeColor}dd)` }">
              Close
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Smooth transitions */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}
::-webkit-scrollbar-track {
  background: rgba(0,0,0,0.05);
  border-radius: 10px;
}
::-webkit-scrollbar-thumb {
  background: rgba(9, 188, 138, 0.3);
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: rgba(9, 188, 138, 0.5);
}
</style>