<script setup>
import { useForm, Head, Link, usePage } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    errors: Object,
    flash: Object,
});

const page = usePage();

// UI State
const showAdvanced = ref(false);
const showLabs = ref(false);
const showDietary = ref(false);
const showDemographics = ref(false);
const selectedModel = ref('early_fusion');
const showComparison = ref(false);

// Available models
const availableModels = [
    { value: 'early_fusion', label: 'Early Fusion XGBoost', description: 'Single model trained on all 44 features' },
    { value: 'stacking', label: 'Stacking Fusion', description: 'Meta-learner combining clinical, meds & chemical predictions' },
    { value: 'weighted', label: 'Weighted Fusion', description: 'Weighted logistic regression ensemble' }
];

// Result detection
const result = computed(() => {
    return props.flash?.prediction_result || page.props.flash?.prediction_result || null;
});

const comparisonResults = computed(() => {
    return props.flash?.comparison_results || page.props.flash?.comparison_results || null;
});

// Complete default patient data with all 44 features
const defaultPatientData = {
    // Demographics
    RIDAGEYR: 45,
    sex_male: 1,
    race_NH_White: 1,
    race_NH_Black: 0,
    race_Mexican_American: 0,
    race_Other_Hispanic: 0,
    
    // Clinical / Medical History
    BPQ020: 2,
    DIQ010: 2,
    has_diabetes_med: 0,
    has_nsaid: 0,
    has_ace_arb: 0,
    total_medications: 0,
    
    // Physical Measurements
    BPXSY1: 120,
    BPXDI1: 80,
    BMXBMI: 24.5,
    BMXWAIST: 88,
    
    // Blood Labs
    LBXHGB: 14.5,
    LBXTC: 190,
    LBXTR: 110,
    LBXSBU: 15,
    LBXSAL: 4.2,
    LBXSUA: 5.0,
    LBXBPB: 1.0,
    LBXBCD: 0.2,
    LBX4PA: 0.05,
    LBXBCC: 0.1,
    LBXTHG: 0.5,
    LBXGLU: 95,
    LBXGH: 5.4,
    
    // Urine Labs
    URXUCR: 100,
    URXUMA: 10,
    URXUCD: 0.15,
    
    // Dietary
    DIET_DRXTP225: 0.1,
    DIET_DRXT_V_LEGUMES: 20,
    DIET_DRXT_G_WHOLE: 30,
    DIET_DRXT_PF_SOY: 5,
    DIET_DRXTATOA: 10,
    DIET_DRXTM221: 0.01,
    DIET_DRXTP184: 0.01
};

const form = useForm({
    height_cm: 170,
    model_type: 'early_fusion',
    run_comparison: false,
    patientData: { ...defaultPatientData }
});

// Watch for model selection changes
watch(selectedModel, (newVal) => {
    form.model_type = newVal;
});

const submit = () => {
    const endpoint = form.run_comparison ? 'ckd.predict-all' : 'ckd.predict';
    form.post(route(endpoint), {
        preserveScroll: true,
        onFinish: () => console.log("Post request finished"),
    });
};

const resetToDefaults = () => {
    form.patientData = JSON.parse(JSON.stringify(defaultPatientData));
    form.height_cm = 170;
    form.model_type = 'early_fusion';
    selectedModel.value = 'early_fusion';
    form.run_comparison = false;
    showComparison.value = false;
};

// Helper for probability display
const getProbabilityColor = (prob) => {
    if (prob >= 0.7) return 'text-red-600';
    if (prob >= 0.3) return 'text-yellow-600';
    return 'text-green-600';
};

const getRiskBadgeClass = (risk) => {
    if (risk === 'High') return 'bg-red-100 text-red-800';
    if (risk === 'Moderate') return 'bg-yellow-100 text-yellow-800';
    return 'bg-green-100 text-green-800';
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-indigo-50/30 py-12 px-4">
        <Head title="CKD AI Prediction" />
        
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <Link :href="route('clinical-records.index')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
                    <- Back to Records
                </Link>
                <div class="flex items-center justify-between mt-2 flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">CKD Risk Assessment</h1>
                        <p class="text-gray-600 mt-1">Multi-modal AI prediction using clinical, medication & chemical data</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs rounded-full font-medium">Early Fusion</span>
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-medium">Stacking</span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-medium">Weighted</span>
                    </div>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Model Selection Card -->
                <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-gray-100 shadow-lg">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Model Selection</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div 
                            v-for="model in availableModels" 
                            :key="model.value"
                            @click="selectedModel = model.value"
                            class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200"
                            :class="selectedModel === model.value ? 'border-indigo-500 bg-indigo-50 shadow-md' : 'border-gray-200 hover:border-indigo-300 hover:bg-gray-50'"
                        >
                            <div class="flex items-start gap-3">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-800">{{ model.label }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ model.description }}</div>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 flex-shrink-0 mt-0.5" 
                                     :class="selectedModel === model.value ? 'border-indigo-500 bg-indigo-500' : 'border-gray-300'">
                                    <div v-if="selectedModel === model.value" class="w-full h-full rounded-full bg-white scale-50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Comparison Toggle -->
                    <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" v-model="form.run_comparison" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="ml-2 text-sm text-gray-700">Run all 3 models and compare results</span>
                        </label>
                        <div class="text-xs text-gray-500 bg-gray-100 px-3 py-1.5 rounded-full">
                            Models: Early Fusion -> Stacking -> Weighted
                        </div>
                    </div>
                </div>

                <!-- Single Model Result -->
                <div v-if="result && !form.run_comparison && !result.error" 
                     class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl transform transition-all">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <p class="text-indigo-100 uppercase tracking-wider text-xs font-bold">Model: {{ result.model_used || selectedModel }}</p>
                            </div>
                            <h2 class="text-4xl md:text-5xl font-black mt-1">{{ result.prediction }}</h2>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-2 py-1 rounded-full text-xs font-medium" :class="getRiskBadgeClass(result.risk_level)">
                                    {{ result.risk_level }} Risk
                                </span>
                                <span class="text-indigo-100 text-sm">Chronic Kidney Disease Assessment</span>
                            </div>
                        </div>
                        <div class="text-center md:text-right">
                            <p class="text-indigo-100 text-xs font-bold uppercase tracking-wide">CKD Probability</p>
                            <p class="text-6xl md:text-7xl font-mono font-bold tracking-tight">{{ (result.ckd_probability * 100).toFixed(1) }}<span class="text-3xl">%</span></p>
                            <div class="w-full bg-indigo-500/30 rounded-full h-2 mt-3">
                                <div class="bg-white rounded-full h-2 transition-all duration-500" 
                                     :style="{ width: (result.ckd_probability * 100) + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Model Comparison Results -->
                <div v-if="comparisonResults && form.run_comparison && !comparisonResults.error" 
                     class="bg-white rounded-2xl p-6 border border-gray-200 shadow-lg">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Model Comparison Results</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div v-for="(resultItem, modelName) in comparisonResults" :key="modelName" 
                             class="p-4 rounded-xl transition-all" 
                             :class="modelName === 'consensus' ? 'bg-indigo-100 border-2 border-indigo-300' : 'bg-gray-50 border border-gray-100'">
                            <div class="flex items-center justify-between">
                                <div class="font-semibold text-sm capitalize">
                                    {{ modelName }}
                                </div>
                                <div v-if="modelName === 'consensus'" class="text-xs bg-indigo-200 text-indigo-800 px-2 py-0.5 rounded-full">Ensemble</div>
                            </div>
                            <div class="text-2xl font-bold mt-2" :class="resultItem.prediction === 'CKD' ? 'text-red-600' : 'text-green-600'">
                                {{ resultItem.prediction || 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1" v-if="resultItem.ckd_probability !== undefined">
                                <span :class="getProbabilityColor(resultItem.ckd_probability)">
                                    {{ (resultItem.ckd_probability * 100).toFixed(1) }}%
                                </span>
                                <span class="text-gray-400 text-xs ml-1">probability</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-2" v-if="resultItem.risk_level">
                                Risk: {{ resultItem.risk_level }}
                            </div>
                            <div class="text-xs text-red-500 mt-2" v-if="resultItem.error">{{ resultItem.error }}</div>
                        </div>
                    </div>
                </div>

                <!-- Error Display -->
                <div v-if="page.props.errors.api || (result && result.error)" 
                     class="p-5 bg-red-50 text-red-700 rounded-2xl border border-red-200">
                    <div class="flex items-center gap-2">
                        <div>
                            <p class="font-bold">Prediction Error</p>
                            <p class="text-sm">{{ page.props.errors.api || (result && result.error) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Input Sections - Collapsible Cards -->
                <div class="space-y-4">
                    <!-- Quick Inputs Card -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-5 bg-gradient-to-r from-indigo-50 to-white border-b">
                            <h3 class="text-lg font-bold text-gray-800">Quick Inputs</h3>
                            <p class="text-sm text-gray-500 mt-1">Essential measurements for CKD risk assessment</p>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
                                <div>
                                    <InputLabel value="Age (years)" class="text-xs" />
                                    <TextInput type="number" v-model="form.patientData.RIDAGEYR" class="w-full mt-1" min="0" max="120" />
                                </div>
                                <div>
                                    <InputLabel value="Height (cm)" class="text-xs" />
                                    <TextInput type="number" step="0.1" v-model="form.height_cm" class="w-full mt-1" min="50" max="250" />
                                </div>
                                <div>
                                    <InputLabel value="BMI" class="text-xs" />
                                    <TextInput type="number" step="0.1" v-model="form.patientData.BMXBMI" class="w-full mt-1" min="10" max="60" />
                                </div>
                                <div>
                                    <InputLabel value="Waist (cm)" class="text-xs" />
                                    <TextInput type="number" step="0.1" v-model="form.patientData.BMXWAIST" class="w-full mt-1" min="50" max="200" />
                                </div>
                                <div>
                                    <InputLabel value="Systolic BP" class="text-xs" />
                                    <TextInput type="number" v-model="form.patientData.BPXSY1" class="w-full mt-1" min="60" max="250" />
                                </div>
                                <div>
                                    <InputLabel value="Diastolic BP" class="text-xs" />
                                    <TextInput type="number" v-model="form.patientData.BPXDI1" class="w-full mt-1" min="40" max="150" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Toggle Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="showDemographics = !showDemographics" 
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-all"
                                :class="showDemographics ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                            Demographics {{ showDemographics ? '▼' : '▶' }}
                        </button>
                        <button type="button" @click="showLabs = !showLabs" 
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-all"
                                :class="showLabs ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                            Labs {{ showLabs ? '▼' : '▶' }}
                        </button>
                        <button type="button" @click="showDietary = !showDietary" 
                                class="px-4 py-2 rounded-xl text-sm font-medium transition-all"
                                :class="showDietary ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                            Dietary {{ showDietary ? '▼' : '▶' }}
                        </button>
                    </div>

                    <!-- Demographics Section -->
                    <div v-show="showDemographics" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <h4 class="font-semibold text-gray-700 mb-4">Demographics & Medical History</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.sex_male" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">Male</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.race_NH_White" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">NH White</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.race_NH_Black" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">NH Black</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.race_Mexican_American" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">Mexican American</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.race_Other_Hispanic" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">Other Hispanic</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.has_diabetes_med" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">Diabetes Meds</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.has_nsaid" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">NSAID Use</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50">
                                <input type="checkbox" v-model="form.patientData.has_ace_arb" :true-value="1" :false-value="0" class="rounded">
                                <span class="text-sm">ACE/ARB Use</span>
                            </label>
                            <div>
                                <InputLabel value="Total Medications" class="text-xs" />
                                <TextInput type="number" v-model="form.patientData.total_medications" class="w-full mt-1" min="0" />
                            </div>
                            <div>
                                <InputLabel value="BPQ020 (BP Medication)" class="text-xs" />
                                <select v-model="form.patientData.BPQ020" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                    <option :value="1">1 - Yes</option>
                                    <option :value="2">2 - No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel value="DIQ010 (Diabetes)" class="text-xs" />
                                <select v-model="form.patientData.DIQ010" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                    <option :value="1">1 - Yes</option>
                                    <option :value="2">2 - No</option>
                                    <option :value="3">3 - Borderline</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Labs Section -->
                    <div v-show="showLabs" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <h4 class="font-semibold text-gray-700 mb-4">Blood & Urine Labs</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div><InputLabel value="Hemoglobin (g/dL)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXHGB" class="w-full mt-1" /></div>
                            <div><InputLabel value="Total Cholesterol (mg/dL)" class="text-xs" /><TextInput type="number" v-model="form.patientData.LBXTC" class="w-full mt-1" /></div>
                            <div><InputLabel value="Triglycerides (mg/dL)" class="text-xs" /><TextInput type="number" v-model="form.patientData.LBXTR" class="w-full mt-1" /></div>
                            <div><InputLabel value="BUN (mg/dL)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXSBU" class="w-full mt-1" /></div>
                            <div><InputLabel value="Albumin (g/dL)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXSAL" class="w-full mt-1" /></div>
                            <div><InputLabel value="Uric Acid (mg/dL)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXSUA" class="w-full mt-1" /></div>
                            <div><InputLabel value="Glucose (mg/dL)" class="text-xs" /><TextInput type="number" v-model="form.patientData.LBXGLU" class="w-full mt-1" /></div>
                            <div><InputLabel value="HbA1c (%)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXGH" class="w-full mt-1" /></div>
                            <div><InputLabel value="Urine Creatinine (mg/dL)" class="text-xs" /><TextInput type="number" v-model="form.patientData.URXUCR" class="w-full mt-1" /></div>
                            <div><InputLabel value="Urine Microalbumin" class="text-xs" /><TextInput type="number" v-model="form.patientData.URXUMA" class="w-full mt-1" /></div>
                            <div><InputLabel value="Urine Cadmium" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.URXUCD" class="w-full mt-1" /></div>
                            <div><InputLabel value="Barium (LBXBPB)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.LBXBPB" class="w-full mt-1" /></div>
                            <div><InputLabel value="Boron (LBXBCC)" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.LBXBCC" class="w-full mt-1" /></div>
                            <div><InputLabel value="Cadmium (LBXBCD)" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.LBXBCD" class="w-full mt-1" /></div>
                        </div>
                    </div>

                    <!-- Dietary Section -->
                    <div v-show="showDietary" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <h4 class="font-semibold text-gray-700 mb-4">Dietary Intake</h4>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div><InputLabel value="Legumes (g/day)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.DIET_DRXT_V_LEGUMES" class="w-full mt-1" /></div>
                            <div><InputLabel value="Whole Grains (g/day)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.DIET_DRXT_G_WHOLE" class="w-full mt-1" /></div>
                            <div><InputLabel value="Soy (g/day)" class="text-xs" /><TextInput type="number" step="0.1" v-model="form.patientData.DIET_DRXT_PF_SOY" class="w-full mt-1" /></div>
                            <div><InputLabel value="Total Fat (g/day)" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.DIET_DRXTP225" class="w-full mt-1" /></div>
                            <div><InputLabel value="Total Amino Acids" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.DIET_DRXTATOA" class="w-full mt-1" /></div>
                            <div><InputLabel value="Vitamin E (mg/day)" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.DIET_DRXTM221" class="w-full mt-1" /></div>
                            <div><InputLabel value="Lycopene" class="text-xs" /><TextInput type="number" step="0.01" v-model="form.patientData.DIET_DRXTP184" class="w-full mt-1" /></div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-center gap-4 pt-6 pb-10">
                    <button type="button" @click="resetToDefaults" 
                            class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-all font-medium">
                        Reset to Defaults
                    </button>
                    <PrimaryButton 
                        :disabled="form.processing" 
                        class="px-10 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-lg rounded-xl shadow-lg transition-all font-semibold"
                        :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                    >
                        <span v-if="form.processing" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                        <span v-else>{{ form.run_comparison ? 'Compare All Models' : 'Run Prediction' }}</span>
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>