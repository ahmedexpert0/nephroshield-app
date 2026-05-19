<script setup>
import { Link, Head } from '@inertiajs/vue3';

const props = defineProps({
    patient: Object,
    prediction: Object,
    clinicalRecords: Array
});

const svgIcons = {
    user: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>`,
    warning: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>`,
    food: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-4.5-4.5M6.75 19.5L3 15.75m-3 3l4.5-4.5"/></svg>`,
    medication: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zm0 4.5c0 2.278-3.694 4.125-8.25 4.125S3.75 13.153 3.75 10.875m16.5 4.5c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/></svg>`,
    calendar: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>`,
    arrowLeft: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>`
};

const getRiskColor = (level) => {
    if (level >= 4) return 'bg-red-500';
    if (level >= 3) return 'bg-orange-500';
    if (level >= 2) return 'bg-amber-500';
    return 'bg-green-500';
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
        <Head title="Personalized Health Report" />

        <div class="max-w-5xl mx-auto px-6 py-8">
            <!-- Back Button -->
            <div class="mb-6">
                <Link :href="route('patient.health-portal')" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                    <div class="w-4 h-4" v-html="svgIcons.arrowLeft"></div>
                    Back to Overview
                </Link>
            </div>

            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                        <div class="w-8 h-8 text-indigo-600" v-html="svgIcons.user"></div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">{{ patient?.name || 'Patient' }}</h1>
                        <p class="text-slate-500 text-sm">Personalized Health Report · {{ new Date().toLocaleDateString() }}</p>
                    </div>
                </div>
            </div>

            <!-- Section 1: Risk Assessment -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                            <div class="w-5 h-5 text-red-600" v-html="svgIcons.warning"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-red-600 uppercase tracking-wider">Assessment</span>
                            <h2 class="text-xl font-bold text-slate-800">Risk Assessment</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    
                    
                    <!-- Risk Factors -->
                    <h3 class="font-semibold text-slate-700 mb-3">Your Risk Factors</h3>
                    <div class="space-y-3">
                        <div v-for="risk in [
                            { label: 'High Blood Pressure', level: 4, description: 'Current reading indicates elevated stress on kidney filters' },
                            { label: 'Diabetes Risk', level: 2, description: 'Monitor HbA1c regularly to prevent kidney damage' },
                            { label: 'Medication Adherence', level: 3, description: 'Consistent medication intake is crucial for kidney protection' },
                            { label: 'Dietary Sodium', level: 3, description: 'High sodium intake increases blood pressure and kidney strain' }
                        ]" :key="risk.label" class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-2 h-2 rounded-full" :class="getRiskColor(risk.level)"></div>
                            <div class="flex-1">
                                <span class="font-medium text-slate-700 text-sm">{{ risk.label }}</span>
                                <p class="text-xs text-slate-500">{{ risk.description }}</p>
                            </div>
                            <div class="flex gap-1">
                                <span v-for="n in 5" :key="n" class="w-2 h-2 rounded-full" :class="n <= risk.level ? getRiskColor(risk.level) : 'bg-slate-200'"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Nutrition Guide -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <div class="w-5 h-5 text-green-600" v-html="svgIcons.food"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-green-600 uppercase tracking-wider">Nutrition Guide</span>
                            <h2 class="text-xl font-bold text-slate-800">Kidney-Friendly Eating</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Eat More -->
                        <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                            <h3 class="font-semibold text-green-800 mb-3 flex items-center gap-2">✅ Eat More</h3>
                            <div class="space-y-3">
                                <div class="flex gap-2">
                                    <span class="text-xl">🫐</span>
                                    <div><p class="font-medium text-sm text-green-900">Berries</p><p class="text-xs text-green-700">Low in potassium, high in antioxidants</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🥬</span>
                                    <div><p class="font-medium text-sm text-green-900">Cauliflower & Cabbage</p><p class="text-xs text-green-700">Kidney-friendly vegetables</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🍎</span>
                                    <div><p class="font-medium text-sm text-green-900">Apples</p><p class="text-xs text-green-700">Low potassium, high fibre</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🐟</span>
                                    <div><p class="font-medium text-sm text-green-900">Oily Fish</p><p class="text-xs text-green-700">Omega-3 fatty acids reduce inflammation</p></div>
                                </div>
                            </div>
                        </div>
                        <!-- Limit/Avoid -->
                        <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                            <h3 class="font-semibold text-red-800 mb-3 flex items-center gap-2">❌ Limit or Avoid</h3>
                            <div class="space-y-3">
                                <div class="flex gap-2">
                                    <span class="text-xl">🧂</span>
                                    <div><p class="font-medium text-sm text-red-900">Processed Foods</p><p class="text-xs text-red-700">Hidden sodium raises blood pressure</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🍌</span>
                                    <div><p class="font-medium text-sm text-red-900">High-Potassium Foods</p><p class="text-xs text-red-700">Bananas, oranges, potatoes</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🥛</span>
                                    <div><p class="font-medium text-sm text-red-900">Excess Dairy</p><p class="text-xs text-red-700">High in phosphorus</p></div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-xl">🥤</span>
                                    <div><p class="font-medium text-sm text-red-900">Dark Sodas</p><p class="text-xs text-red-700">Contain phosphoric acid</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Warning Signs -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                            <div class="w-5 h-5 text-amber-600" v-html="svgIcons.warning"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Warning Signs</span>
                            <h2 class="text-xl font-bold text-slate-800">Symptoms to Watch</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="bg-red-50 rounded-xl p-4 border border-red-200">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xl">🚨</span>
                                <span class="font-bold text-red-800">Emergency - Go to ER Immediately</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">Chest pain</span>
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">Difficulty breathing</span>
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">BP >180/120</span>
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">Sudden confusion</span>
                            </div>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xl">⚠️</span>
                                <span class="font-bold text-amber-800">Urgent - Call Doctor Within 24 Hours</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full">Blood in urine</span>
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full">Severe swelling</span>
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full">Decreased urine output</span>
                                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full">Persistent nausea</span>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xl">👁️</span>
                                <span class="font-bold text-green-800">Monitor - Mention at Next Visit</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Persistent fatigue</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Foamy urine</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Dry itchy skin</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Muscle cramps</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Medications -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <div class="w-5 h-5 text-blue-600" v-html="svgIcons.medication"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Prescriptions</span>
                            <h2 class="text-xl font-bold text-slate-800">Your Medications</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-2xl">💊</span>
                            <div>
                                <h3 class="font-semibold text-slate-800">ACE Inhibitor / ARB</h3>
                                <p class="text-xs text-slate-500">Lisinopril, Losartan, or similar</p>
                            </div>
                        </div>
                        <p class="text-sm text-slate-700 mb-2">These medications protect your kidneys by reducing pressure inside the filtering units.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Take at same time daily</span>
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Do not stop suddenly</span>
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Avoid NSAIDs</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Follow-Up Plan -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <div class="w-5 h-5 text-indigo-600" v-html="svgIcons.calendar"></div>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Follow-Up Plan</span>
                            <h2 class="text-xl font-bold text-slate-800">Your Next Steps</h2>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0">1</div>
                            <div><p class="font-semibold text-slate-700">Schedule Follow-Up Appointment</p><p class="text-sm text-slate-500">Within 1-2 weeks for medication review</p></div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">2</div>
                            <div><p class="font-semibold text-slate-700">Complete Blood Work</p><p class="text-sm text-slate-500">Repeat eGFR, creatinine, and electrolytes in 1 month</p></div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">3</div>
                            <div><p class="font-semibold text-slate-700">Consult Nephrologist</p><p class="text-sm text-slate-500">Specialist consultation for Stage 3+ CKD management</p></div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center flex-shrink-0">4</div>
                            <div><p class="font-semibold text-slate-700">Dietitian Consultation</p><p class="text-sm text-slate-500">Personalized kidney-friendly meal planning</p></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
                <p class="text-xs text-amber-700">⚠️ This report is AI-generated for informational support only and does not replace professional medical advice. Always consult your healthcare provider before making changes to your treatment.</p>
            </div>
        </div>
    </div>
</template>