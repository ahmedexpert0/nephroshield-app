<script setup>
import { Link, Head } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    data: Object
});

const currentLang = ref('en'); // 'en', 'fr', 'ar'

// Translations
const translations = {
    en: {
        // Navigation
        dashboard: 'Dashboard',
        healthReport: 'Health Report',
        
        // Hero section
        aiAnalysis: 'AI-Powered Health Analysis',
        yourKidney: 'Your Kidney',
        healthReportTitle: 'Health Report',
        lastUpdated: 'Last Updated',
        basedOn: 'Based on',
        biomarkers: 'biomarkers',
        
        // CKD Stage section
        aiDiagnosis: 'AI Diagnosis',
        ckdStage: 'CKD Stage',
        of: 'of',
        normal: 'Normal',
        mild: 'Mild',
        moderate: 'Moderate',
        severe: 'Severe',
        failure: 'Failure',
        
        // Biomarkers section
        labAnalysis: 'Lab Analysis',
        keyBiomarkers: 'Key Biomarkers',
        normalRange: 'Normal range',
        
        // Understanding section
        understandingYourBody: 'Understanding Your Body',
        whatsHappeningInside: 'What\'s Happening Inside',
        
        // Action Plan section
        yourRoadmap: 'Your Roadmap',
        recommendedSteps: 'Recommended Steps',
        
        // Score status
        goodHealth: 'Good Health',
        moderateRisk: 'Moderate Risk',
        criticalRisk: 'Critical Risk',
        
        // Button
        viewRecommendations: 'View Personalized Recommendations',
        
        // Status texts
        belowNormal: 'Below Normal',
        highNeedsAction: 'High — Needs Action',
        elevated: 'Elevated',
        slightlyHigh: 'Slightly High',
    },
    fr: {
        // Navigation
        dashboard: 'Tableau de Bord',
        healthReport: 'Rapport de Santé',
        
        // Hero section
        aiAnalysis: 'Analyse de Santé par IA',
        yourKidney: 'Vos Reins',
        healthReportTitle: 'Rapport de Santé',
        lastUpdated: 'Dernière mise à jour',
        basedOn: 'Basé sur',
        biomarkers: 'biomarqueurs',
        
        // CKD Stage section
        aiDiagnosis: 'Diagnostic IA',
        ckdStage: 'Stade MRC',
        of: 'sur',
        normal: 'Normal',
        mild: 'Léger',
        moderate: 'Modéré',
        severe: 'Sévère',
        failure: 'Insuffisance',
        
        // Biomarkers section
        labAnalysis: 'Analyse de Laboratoire',
        keyBiomarkers: 'Biomarqueurs Clés',
        normalRange: 'Plage normale',
        
        // Understanding section
        understandingYourBody: 'Comprendre Votre Corps',
        whatsHappeningInside: 'Ce qui se passe à l\'intérieur',
        
        // Action Plan section
        yourRoadmap: 'Votre Feuille de Route',
        recommendedSteps: 'Étapes Recommandées',
        
        // Score status
        goodHealth: 'Bonne Santé',
        moderateRisk: 'Risque Modéré',
        criticalRisk: 'Risque Critique',
        
        // Button
        viewRecommendations: 'Voir les Recommandations Personnalisées',
        
        // Status texts
        belowNormal: 'En Dessous de la Normale',
        highNeedsAction: 'Élevé — Nécessite une Action',
        elevated: 'Élevé',
        slightlyHigh: 'Légèrement Élevé',
    },
    ar: {
        // Navigation
        dashboard: 'لوحة التحكم',
        healthReport: 'تقرير الصحة',
        
        // Hero section
        aiAnalysis: 'تحليل الصحة بالذكاء الاصطناعي',
        yourKidney: 'كليتك',
        healthReportTitle: 'تقرير الصحة',
        lastUpdated: 'آخر تحديث',
        basedOn: 'بناءً على',
        biomarkers: 'مؤشر حيوي',
        
        // CKD Stage section
        aiDiagnosis: 'تشخيص الذكاء الاصطناعي',
        ckdStage: 'مرحلة مرض الكلى المزمن',
        of: 'من',
         normal: 'طبيعي',
    mild: 'خفيف',
    moderate: 'متوسط',
    severe: 'شديد',
    failure: 'فشل كلوي',
    
    // Action plan categories (add these)
    medications: 'الأدوية',
    diet: 'النظام الغذائي',
    lifestyle: 'نمط الحياة',
    
    // Biomarker status texts
    belowNormal: 'أقل من الطبيعي',
    highNeedsAction: 'مرتفع - يحتاج إلى علاج',
    elevated: 'مرتفع',
    slightlyHigh: 'مرتفع قليلاً',
    
    // Additional texts
    healthScore: 'درجة الصحة',
    viewFullReport: 'عرض التقرير الكامل',
    riskLevel: 'مستوى الخطر',
    yourHealthScore: 'درجة صحتك',
    aiPoweredAnalysis: 'تحليل بالذكاء الاصطناعي',
    basedOnBiomarkers: 'بناءً على المؤشرات الحيوية',
    lastCheck: 'آخر فحص',
    recommendedForYou: 'موصى به لك',
    learnMore: 'اعرف أكثر',
        
        // Biomarkers section
        labAnalysis: 'تحليل المختبر',
        keyBiomarkers: 'المؤشرات الحيوية الرئيسية',
        normalRange: 'النطاق الطبيعي',
        
        // Understanding section
        understandingYourBody: 'فهم جسمك',
        whatsHappeningInside: 'ماذا يحدث بالداخل',
        
        // Action Plan section
        yourRoadmap: 'خريطة الطريق الخاصة بك',
        recommendedSteps: 'الخطوات الموصى بها',
        
        // Score status
        goodHealth: 'صحة جيدة',
        moderateRisk: 'خطر متوسط',
        criticalRisk: 'خطر حرج',
        
        // Button
        viewRecommendations: 'عرض التوصيات المخصصة',
        
        // Status texts
        belowNormal: 'أقل من الطبيعي',
        highNeedsAction: 'مرتفع - يحتاج إلى علاج',
        elevated: 'مرتفع',
        slightlyHigh: 'مرتفع قليلاً',
    }
};

// Get translated text
const t = (key) => {
    return translations[currentLang.value][key] || key;
};

// Language selector component
const languages = [
    { code: 'en', name: 'English', flag: '🇬🇧', dir: 'ltr' },
    { code: 'fr', name: 'Français', flag: '🇫🇷', dir: 'ltr' },
    { code: 'ar', name: 'العربية', flag: '🇸🇦', dir: 'rtl' }
];

// Set direction based on language
const bodyDir = computed(() => {
    return languages.find(l => l.code === currentLang.value)?.dir || 'ltr';
});

// Apply direction to body
watch(currentLang, (newLang) => {
    document.body.dir = bodyDir.value;
    document.body.style.textAlign = newLang === 'ar' ? 'right' : 'left';
}, { immediate: true });

// Toggle language
const changeLanguage = (langCode) => {
    currentLang.value = langCode;
};
// SVG Icons - Clean modern SVGs (no emojis)
const svgIcons = {
    kidney: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>`,
    brain: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>`,
    chart: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>`,
    clipboard: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>`,
    arrowRight: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>`,
    arrowLeft: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>`,
    home: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>`,
    calendar: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>`,
    check: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`,
    blood: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>`,
    water: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M9 6v12m6-12v12M4 21h16a1 1 0 001-1V8a1 1 0 00-1-1H4a1 1 0 00-1 1v12a1 1 0 001 1z"/></svg>`,
    food: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5"/></svg>`,
    heart: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>`,
    medication: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zm0 4.5c0 2.278-3.694 4.125-8.25 4.125S3.75 13.153 3.75 10.875m16.5 4.5c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/></svg>`,
};

const getScoreColor = (score) => {
    if (score >= 70) return '#4f46e5';
    if (score >= 45) return '#F9A825';
    return '#E53935';
};

const getScoreStatus = (score) => {
    if (score >= 70) return { class: 'stable', text: 'Good Health' };
    if (score >= 45) return { class: 'moderate', text: 'Moderate Risk' };
    return { class: 'critical', text: 'Critical Risk' };
};

const getStageColor = (stage) => {
    const colors = {
        1: '#4f46e5',
        2: '#818cf8',
        3: '#f59e0b',
        4: '#ea580c',
        5: '#dc2626'
    };
    return colors[stage] || '#4f46e5';
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
        <Head title="CKD Health Report - AI Overview" />

        <!-- Navigation Bar -->
        <nav class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 border-b" :style="{ borderBottomColor: 'rgba(79, 70, 229, 0.2)' }" :dir="bodyDir">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <Link :href="route('patient.dashboard')" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white shadow-md" style="background: linear-gradient(135deg, #4f46e5, #4338ca)">
                            <div class="logo-icon"><img :src="'/second-app/images/logo.svg'" /></div>
                        </div>
                        <span class="font-bold text-slate-800 text-lg">NephroShield</span>
                    </Link>
                    
                    <!-- Language Switcher -->
                    <div class="flex items-center gap-2 bg-white/50 rounded-full p-1 shadow-sm">
                        <button
                            v-for="lang in languages"
                            :key="lang.code"
                            @click="changeLanguage(lang.code)"
                            class="px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200"
                            :class="currentLang === lang.code 
                                ? 'bg-indigo-600 text-white shadow-md' 
                                : 'text-slate-600 hover:bg-indigo-100'"
                        >
                            <span class="mr-1">{{ lang.flag }}</span>
                            <span class="hidden sm:inline">{{ lang.name }}</span>
                        </button>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <Link :href="route('patient.dashboard')" class="flex items-center gap-2 text-slate-600 hover:text-[#4f46e5] transition text-sm font-medium">
                            <div class="w-4 h-4" v-html="svgIcons.home"></div>
                            {{ t('dashboard') }}
                        </Link>
                        <Link :href="route('patient.health-portal')" class="flex items-center gap-2 text-slate-600 hover:text-[#4f46e5] transition text-sm font-medium pb-1" style="color: #4f46e5; border-bottom: 2px solid #4f46e5;">
                            <div class="w-4 h-4" v-html="svgIcons.chart"></div>
                            {{ t('healthReport') }}
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section with Glassmorphism -->
        <div class="relative overflow-hidden bg-gradient-to-r from-[#4f46e5] to-[#4338ca] text-white">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-white/5 rounded-full -ml-36 -mb-36"></div>
            
            <div class="max-w-7xl mx-auto px-6 py-10 relative z-10">
                <div class="flex justify-between items-start flex-wrap gap-8">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 text-sm mb-4">
                            <div class="w-4 h-4" v-html="svgIcons.kidney"></div>
                            <span>{{ t('aiAnalysis') }}</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold mb-3">{{ t('yourKidney') }}<br><span class="text-white/90">{{ t('healthReportTitle') }}</span></h1>
                        <p class="text-white/80 max-w-lg leading-relaxed">{{ data.summary || t('aiAnalysis') }}</p>
                        <div class="flex flex-wrap gap-6 mt-5 text-sm text-white/70">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4" v-html="svgIcons.calendar"></div>
                                <span>{{ t('lastUpdated') }}: {{ data.report_date }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4" v-html="svgIcons.clipboard"></div>
                                <span>{{ t('basedOn') }} {{ data.biomarkers?.length || 4 }} {{ t('biomarkers') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Score Circle -->
                    <div class="relative w-44 h-44">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="88" cy="88" r="78" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="8"/>
                            <circle cx="88" cy="88" r="78" fill="none" :stroke="getScoreColor(data.health_score)" stroke-width="8" 
                                    stroke-dasharray="490" :stroke-dashoffset="490 - (data.health_score / 100) * 490"
                                    stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-5xl font-bold">{{ data.health_score }}</span>
                            <span class="text-sm text-white/70">/100</span>
                            <span class="text-xs mt-1 px-3 py-0.5 rounded-full backdrop-blur-sm" :class="{
                                'bg-indigo-500/30 text-indigo-100': getScoreStatus(data.health_score).class === 'stable',
                                'bg-amber-500/30 text-amber-100': getScoreStatus(data.health_score).class === 'moderate',
                                'bg-red-500/30 text-red-100': getScoreStatus(data.health_score).class === 'critical'
                            }">{{
                                getScoreStatus(data.health_score).class === 'stable' ? t('goodHealth') :
                                getScoreStatus(data.health_score).class === 'moderate' ? t('moderateRisk') :
                                t('criticalRisk')
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            
            <!-- Section 1: CKD Stage -->
            <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
                <div class="p-6 border-b border-white/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" :style="{ background: `${getStageColor(data.ckd_stage)}15` }">
                            <div class="w-5 h-5" :style="{ color: getStageColor(data.ckd_stage) }" v-html="svgIcons.chart"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider" :style="{ color: getStageColor(data.ckd_stage) }">{{ t('aiDiagnosis') }}</span>
                            <h2 class="text-xl font-bold text-slate-800">{{ t('ckdStage') }} {{ data.ckd_stage }} <span class="text-slate-400 text-base">{{ t('of') }} 5</span></h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <!-- Stage Progress Bar -->
                    <div class="relative mb-8">
                        <div class="flex justify-between">
                            <div v-for="stage in 5" :key="stage" class="flex-1 text-center relative z-10">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mx-auto mb-2 transition-all shadow-md"
                                    :style="{
                                        background: stage < data.ckd_stage ? getStageColor(stage) : (stage === data.ckd_stage ? getStageColor(stage) : '#e2e8f0'),
                                        color: 'white',
                                        transform: stage === data.ckd_stage ? 'scale(1.1)' : 'scale(1)'
                                    }">
                                    <span v-if="stage < data.ckd_stage" class="text-sm">✓</span>
                                    <span v-else class="text-sm font-bold">{{ stage }}</span>
                                </div>
                                <div class="text-xs font-medium mt-1" :style="{ color: stage <= data.ckd_stage ? getStageColor(stage) : '#94a3b8' }">
                                    {{
                                        stage-1 === 0 ? t('normal') :
                                        stage-1 === 1 ? t('mild') :
                                        stage-1 === 2 ? t('moderate') :
                                        stage-1 === 3 ? t('severe') :
                                        t('failure')
                                    }}
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-5 left-0 right-0 h-0.5 bg-slate-200 -translate-y-1/2 z-0"></div>
                        <div class="absolute top-5 left-0 h-0.5 -translate-y-1/2 z-0 transition-all duration-500" 
                             :style="{ width: `${((data.ckd_stage - 1) / 4) * 100}%`, background: getStageColor(data.ckd_stage) }"></div>
                    </div>
                    
                    <div class="rounded-xl p-4 border" :style="{ background: `${getStageColor(data.ckd_stage)}08`, borderColor: `${getStageColor(data.ckd_stage)}20` }">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 flex-shrink-0" :style="{ color: getStageColor(data.ckd_stage) }" v-html="svgIcons.kidney"></div>
                            <p class="text-slate-700 text-sm leading-relaxed">{{ data.stage_explanation || t('stageExplanation') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Key Biomarkers -->
            <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
                <div class="p-6 border-b border-white/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(79, 70, 229, 0.1)">
                            <div class="w-5 h-5" style="color: #4f46e5" v-html="svgIcons.clipboard"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider" style="color: #4f46e5">{{ t('labAnalysis') }}</span>
                            <h2 class="text-xl font-bold text-slate-800">{{ t('keyBiomarkers') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <div v-for="marker in data.biomarkers" :key="marker.key" class="border rounded-xl p-5 transition-all hover:shadow-md" :style="{
                        borderColor: marker.status === 'critical' ? '#E5393530' : (marker.status === 'warning' ? '#F9A82530' : '#4f46e530'),
                        background: marker.status === 'critical' ? '#E5393505' : (marker.status === 'warning' ? '#F9A82505' : '#4f46e505')
                    }">
                        <div class="flex justify-between items-start flex-wrap gap-3 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center" :style="{
                                    background: marker.status === 'critical' ? '#E5393515' : (marker.status === 'warning' ? '#F9A82515' : '#4f46e515')
                                }">
                                    <div class="w-6 h-6" :style="{
                                        color: marker.status === 'critical' ? '#E53935' : (marker.status === 'warning' ? '#F9A825' : '#4f46e5')
                                    }" v-html="svgIcons.blood"></div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-800">{{ marker.label }}</h3>
                                    <span class="text-xs px-2 py-0.5 rounded-full" :class="{
                                        'bg-red-100 text-red-700': marker.status === 'critical',
                                        'bg-amber-100 text-amber-700': marker.status === 'warning',
                                        'bg-indigo-100 text-indigo-700': marker.status === 'normal'
                                    }">
                                        {{
                                            marker.status === 'critical' ? t('criticalRisk') :
                                            marker.status === 'warning' ? t('moderateRisk') :
                                            t('goodHealth')
                                        }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-3xl font-bold text-slate-800">{{ marker.value }}</span>
                                <span class="text-sm text-slate-500 ml-1">{{ marker.unit }}</span>
                            </div>
                        </div>
                        
                        <div class="relative h-2 bg-slate-100 rounded-full mb-2 overflow-hidden">
                            <div class="absolute inset-y-0 left-0 rounded-full transition-all duration-500" 
                                 :style="{ width: marker.bar_pct + '%', background: marker.status === 'critical' ? '#E53935' : (marker.status === 'warning' ? '#F9A825' : '#4f46e5') }"></div>
                        </div>
                        <div class="flex justify-between text-xs text-slate-400 mb-4">
                            <span>{{ marker.range_min }}</span>
                            <span>{{ t('normalRange') }}: {{ marker.normal_min }}–{{ marker.normal_max }}</span>
                            <span>{{ marker.range_max }}</span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ marker.patient_explanation }}</p>
                    </div>
                </div>
            </div>

            <!-- Section 3: Understanding Your Kidneys -->
            <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
                <div class="p-6 border-b border-white/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" :style="{ background: `${getStageColor(data.ckd_stage)}15` }">
                            <div class="w-5 h-5" :style="{ color: getStageColor(data.ckd_stage) }" v-html="svgIcons.brain"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider" :style="{ color: getStageColor(data.ckd_stage) }">{{ t('understandingYourBody') }}</span>
                            <h2 class="text-xl font-bold text-slate-800">{{ t('whatsHappeningInside') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-for="item in data.kidney_explanations" :key="item.title" class="rounded-xl p-4 transition-all hover:shadow-md" :style="{ background: `${getStageColor(data.ckd_stage)}05`, border: `1px solid ${getStageColor(data.ckd_stage)}15` }">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" :style="{ background: `${getStageColor(data.ckd_stage)}15` }">
                                <div class="w-5 h-5" :style="{ color: getStageColor(data.ckd_stage) }" v-html="item.icon === '💧' ? svgIcons.water : (item.icon === '🍽️' ? svgIcons.food : (item.icon === '❤️' ? svgIcons.heart : svgIcons.blood))"></div>
                            </div>
                            <h3 class="font-bold text-slate-800 mb-1">{{ item.title }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ item.text }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Your Action Plan -->
            <div class="backdrop-blur-lg bg-white/70 rounded-2xl shadow-xl border border-white/30 overflow-hidden">
                <div class="p-6 border-b border-white/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" :style="{ background: `${getStageColor(data.ckd_stage)}15` }">
                            <div class="w-5 h-5" :style="{ color: getStageColor(data.ckd_stage) }" v-html="svgIcons.clipboard"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider" :style="{ color: getStageColor(data.ckd_stage) }">{{ t('yourRoadmap') }}</span>
                            <h2 class="text-xl font-bold text-slate-800">{{ t('recommendedSteps') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                        <div v-for="category in data.action_categories" :key="category.title" class="rounded-xl overflow-hidden transition-all hover:shadow-lg" :style="{ background: `${category.color}10`, border: `1px solid ${category.color}20` }">
                            <div class="p-4" :style="{ background: category.color }">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 text-white" v-html="category.icon === '💊' ? svgIcons.medication : (category.icon === '🍎' ? svgIcons.food : svgIcons.water)"></div>
                                    <h3 class="font-bold text-white">{{ category.title }}</h3>
                                </div>
                            </div>
                            <div class="p-4 space-y-3">
                                <div v-for="step in category.steps" :key="step.title" class="border-b border-slate-200 last:border-0 pb-3 last:pb-0">
                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" :class="{
                                            'bg-red-100 text-red-700': step.priority === 'HIGH',
                                            'bg-amber-100 text-amber-700': step.priority === 'MED',
                                            'bg-green-100 text-green-700': step.priority === 'LOW'
                                        }">{{ step.priority }}</span>
                                        <span class="font-semibold text-sm text-slate-800">{{ step.title }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ step.text }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation to Full Report -->
            <div class="flex justify-center pt-6 pb-4">
                <Link :href="route('ckd.full-report', { patient: $page.props.auth.user.id })" 
                      class="inline-flex items-center gap-2 px-8 py-3 text-white font-semibold rounded-xl shadow-lg transition-all transform hover:scale-105 active:scale-95" 
                      :style="{ background: `linear-gradient(135deg, ${getStageColor(data.ckd_stage)}, ${getStageColor(data.ckd_stage)}dd)` }">
                    {{ t('viewRecommendations') }}
                    <div class="w-5 h-5" v-html="svgIcons.arrowRight"></div>
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* RTL Support */
/* RTL Support */
[dir="rtl"] {
    text-align: right;
}

[dir="rtl"] .flex {
    flex-direction: row-reverse;
}

[dir="rtl"] .space-x-2 > :not([hidden]) ~ :not([hidden]) {
    margin-right: 0.5rem;
    margin-left: 0;
}

[dir="rtl"] .mr-1 {
    margin-right: 0;
    margin-left: 0.25rem;
}

[dir="rtl"] .ml-1 {
    margin-left: 0;
    margin-right: 0.25rem;
}

[dir="rtl"] .text-left {
    text-align: right;
}

[dir="rtl"] .text-right {
    text-align: left;
}

/* Make sure the language switcher buttons align properly */
[dir="rtl"] .mr-1 {
    margin-right: 0;
    margin-left: 0.25rem;
}

[dir="rtl"] .flex-wrap {
    justify-content: flex-start;
}

/* Fix badge alignment in RTL */
[dir="rtl"] .rounded-full {
    display: inline-block;
}
[dir="rtl"] {
    font-family: 'Cairo', 'Tajawal', 'Almarai', sans-serif;
}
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
    background: rgba(79, 70, 229, 0.3);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(79, 70, 229, 0.5);
}
</style>