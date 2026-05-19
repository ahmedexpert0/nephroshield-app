<script setup>
import { useForm, Head, Link, usePage, router } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import { computed, watch, ref, onUnmounted } from "vue";

const props = defineProps({
    errors: Object,
    flash: Object,
    patient: Object,
    patients: Array,
    defaultValues: Object,
    predictionResult: Object,
});

const handleLogout = () => {
    router.post(route("logout"));
};

const page = usePage();

const currentStep = ref(1);
const totalSteps = 5;
const selectedPatientId = ref(props.patient?.id || null);
const isProcessing = ref(false);
const processingProgress = ref(0);
const processingStage = ref("Initializing AI Model...");
let progressInterval = null;
let funFactInterval = null;

// Fun facts to rotate while processing
const funFacts = [
    "🧠 Did you know? The kidneys filter about 180 liters of blood daily!",
    "📊 AI models can predict CKD up to 2 years in advance with 85% accuracy",
    "❤️ Early detection of CKD can slow progression by up to 50%",
    "🌙 Your kidneys work 24/7, even while you sleep!",
    "🔬 This AI model analyzed over 50,000 patient records",
    "💪 The kidneys have over 1 million filtering units called nephrons",
    "🚀 Machine Learning can identify 30+ risk factors for kidney disease",
    "📈 eGFR below 60 for 3+ months indicates CKD diagnosis",
    "🥗 A healthy diet can reduce kidney disease risk by 30%",
    "💊 ACE inhibitors are shown to slow CKD progression by 35%",
];

const currentFunFact = ref(funFacts[0]);

// Processing stages
const processingStages = [
    { progress: 10, text: "Initializing AI Model..." },
    { progress: 25, text: "Analyzing patient demographics..." },
    { progress: 40, text: "Processing kidney function markers..." },
    { progress: 55, text: "Evaluating blood biomarkers..." },
    { progress: 70, text: "Cross-referencing risk factors..." },
    { progress: 85, text: "Running neural network prediction..." },
    { progress: 95, text: "Generating clinical report..." },
];

const startProcessingAnimation = () => {
    isProcessing.value = true;
    processingProgress.value = 0;
    let stageIndex = 0;

    // Rotate fun facts every 3 seconds
    let factIndex = 0;
    funFactInterval = setInterval(() => {
        factIndex = (factIndex + 1) % funFacts.length;
        currentFunFact.value = funFacts[factIndex];
    }, 3000);

    // Animate progress bar
    progressInterval = setInterval(() => {
        if (
            stageIndex < processingStages.length &&
            processingProgress.value >= processingStages[stageIndex].progress
        ) {
            processingStage.value = processingStages[stageIndex].text;
            stageIndex++;
        }

        if (processingProgress.value < 99) {
            processingProgress.value += Math.random() * 8 + 2;
            if (processingProgress.value > 99) processingProgress.value = 99;
        }
    }, 400);
};

const stopProcessingAnimation = () => {
    if (progressInterval) clearInterval(progressInterval);
    if (funFactInterval) clearInterval(funFactInterval);
    processingProgress.value = 100;
    processingStage.value = "Complete! Finalizing results...";

    setTimeout(() => {
        isProcessing.value = false;
        processingProgress.value = 0;
    }, 1000);
};

const svgIcons = {
    back: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>`,
    next: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>`,
    check: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`,
    warning: `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`,
    info: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
    report: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>`,
    ai: `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>`,
    user: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>`,
    kidney: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>`,
    loading: `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>`,
};

const result = computed(() => {
    // Check all possible sources
    if (props.predictionResult) {
        console.log(
            "✅ Found in props.predictionResult:",
            props.predictionResult,
        );
        return props.predictionResult;
    }
    if (props.flash?.prediction_result) {
        console.log("✅ Found in props.flash:", props.flash.prediction_result);
        return props.flash.prediction_result;
    }
    if (page.props.flash?.prediction_result) {
        console.log(
            "✅ Found in page.props.flash:",
            page.props.flash.prediction_result,
        );
        return page.props.flash.prediction_result;
    }
    if (page.props.predictionResult) {
        console.log(
            "✅ Found in page.props.predictionResult:",
            page.props.predictionResult,
        );
        return page.props.predictionResult;
    }
    console.log("❌ No result found");
    return null;
});

const selectedPatient = computed(() => {
    if (!selectedPatientId.value) return null;
    return props.patients?.find((p) => p.id == selectedPatientId.value);
});

// Form with all fields
const form = useForm({
    height_cm: "170",
    recorded_at: new Date().toISOString().slice(0, 10),
    patientData: {
        // Demographics
        RIDAGEYR: "45",
        sex_male: "1",
        race_NH_White: "1",
        race_NH_Black: "0",
        race_Mexican_American: "0",
        race_Other_Hispanic: "0",

        // Medical History
        BPQ020: "2",
        DIQ010: "2",
        has_diabetes_med: "0",
        has_nsaid: "0",
        has_ace_arb: "0",
        total_medications: "0",

        // Kidney Function
        eGFR: "90",
        creatinine: "0.9",

        // Vitals
        BPXSY1: "120",
        BPXDI1: "80",
        BMXBMI: props.defaultValues?.BMXBMI || "",
        BMXWAIST: "88",

        // Blood Labs
        LBXHGB: "14.5",
        LBXTC: "190",
        LBXTR: "110",
        LBXSBU: "15",
        LBXSAL: "4.2",
        LBXSUA: "5.0",
        LBXBPB: "1.0",
        LBXBCD: "0.2",
        LBX4PA: "0.05",
        LBXBCC: "0.1",
        LBXTHG: "0.5",
        LBXGLU: "95",
        LBXGH: "5.4",

        // Urine
        URXUCR: "100",
        URXUMA: "10",
        URXUCD: "0.15",

        // Diet
        DIET_DRXTP225: "0.1",
        DIET_DRXT_V_LEGUMES: "20",
        DIET_DRXT_G_WHOLE: "30",
        DIET_DRXT_PF_SOY: "5",
        DIET_DRXTATOA: "10",
        DIET_DRXTM221: "0.01",
        DIET_DRXTP184: "0.01",
    },
});

// Watch for patient selection
watch(
    () => result.value,
    (newVal) => {
        if (newVal) {
            console.log("✅ AI Prediction Received:", newVal);
        } else {
            console.log("❌ No prediction result yet");
        }
    },
    { immediate: true },
);

const nextStep = () => {
    if (currentStep.value < totalSteps) {
        currentStep.value++;
        window.scrollTo({ top: 0, behavior: "smooth" });
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
        window.scrollTo({ top: 0, behavior: "smooth" });
    }
};

const submit = () => {
    if (!selectedPatientId.value) {
        alert("Please select a patient first");
        return;
    }

    startProcessingAnimation();

    const submissionData = {
        height_cm: parseFloat(form.height_cm),
        recorded_at: form.recorded_at,
        patientData: {},
    };

    for (const [key, value] of Object.entries(form.patientData)) {
        submissionData.patientData[key] = isNaN(parseFloat(value))
            ? 0
            : parseFloat(value);
    }

    form.post(route("ckd.predict", { patient: selectedPatientId.value }), {
        preserveScroll: true,
        data: submissionData,
        onSuccess: () => {
            stopProcessingAnimation();
        },
        onError: (errors) => {
            stopProcessingAnimation();
            console.error("Submission errors:", errors);
        },
    });
};

const riskColor = computed(() => {
    if (!result.value)
        return { color: "#6B7280", text: "Pending", bg: "bg-gray-100" };
    const prob = result.value.ckd_probability * 100;
    if (prob >= 70)
        return {
            color: "#DC2626",
            text: "High Risk",
            bg: "bg-red-50",
            textColor: "text-red-700",
        };
    if (prob >= 40)
        return {
            color: "#F59E0B",
            text: "Moderate Risk",
            bg: "bg-yellow-50",
            textColor: "text-yellow-700",
        };
    return {
        color: "#10B981",
        text: "Low Risk",
        bg: "bg-green-50",
        textColor: "text-green-700",
    };
});

const getRecommendation = () => {
    if (!result.value) return "";
    const prob = result.value.ckd_probability * 100;
    if (prob >= 70) {
        return "Immediate nephrology consultation recommended. Start renal protective medications and strict blood pressure control.";
    }
    if (prob >= 40) {
        return "Monitor kidney function every 3 months. Optimize blood pressure and glucose control. Consider dietary modifications.";
    }
    return "Continue regular monitoring. Maintain healthy lifestyle and follow prescribed medications.";
};

onUnmounted(() => {
    if (progressInterval) clearInterval(progressInterval);
    if (funFactInterval) clearInterval(funFactInterval);
});
</script>

<template>
    <AuthenticatedLayout>
        <template #header>CKD Assessment</template>
        <div>
            <Head title="CKD Risk Assessment" />

            <div class="max-w-5xl mx-auto">
                <!-- Loading Overlay -->
                <div
                    v-if="isProcessing"
                    class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center"
                >
                    <div
                        class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl animate-scale-up"
                    >
                        <div class="text-center">
                            <!-- Animated Brain Icon -->
                            <!-- Animated Brain Icon - Centered -->
                            <div class="relative w-32 h-32 mx-auto mb-6">
                                <div
                                    class="absolute inset-0 bg-indigo-100 rounded-full animate-ping opacity-75"
                                ></div>
                                <div
                                    class="relative w-32 h-32 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg"
                                >
                                    <svg
                                        class="w-14 h-14 text-white animate-spin-slow"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <h3 class="text-xl font-bold text-slate-800 mb-2">
                                AI Analysis in Progress
                            </h3>
                            <p class="text-sm text-slate-500 mb-4">
                                {{ processingStage }}
                            </p>

                            <!-- Progress Bar -->
                            <div
                                class="w-full bg-slate-200 rounded-full h-3 mb-4 overflow-hidden"
                            >
                                <div
                                    class="bg-gradient-to-r from-indigo-500 to-purple-600 h-3 rounded-full transition-all duration-300 ease-out"
                                    :style="{ width: processingProgress + '%' }"
                                ></div>
                            </div>
                            <p
                                class="text-xs text-indigo-600 font-semibold mb-4"
                            >
                                {{ Math.round(processingProgress) }}% Complete
                            </p>

                            <!-- Fun Fact Rotator -->
                            <div
                                class="bg-indigo-50 rounded-xl p-4 mt-4 animate-pulse-slow"
                            >
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-lg">💡</span>
                                    <span
                                        class="text-xs font-semibold text-indigo-600 uppercase tracking-wider"
                                        >Did you know?</span
                                    >
                                </div>
                                <p class="text-sm text-indigo-800">
                                    {{ currentFunFact }}
                                </p>
                            </div>

                            <!-- Loading Dots Animation -->
                            <div class="flex justify-center gap-1 mt-4">
                                <div
                                    class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce"
                                    style="animation-delay: 0s"
                                ></div>
                                <div
                                    class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce"
                                    style="animation-delay: 0.2s"
                                ></div>
                                <div
                                    class="w-2 h-2 bg-indigo-600 rounded-full animate-bounce"
                                    style="animation-delay: 0.4s"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <Link
                        :href="route('doctor.patients.index')"
                        class="text-indigo-600 hover:text-indigo-800 text-sm font-medium inline-flex items-center gap-1 mb-2"
                    >
                        <span v-html="svgIcons.back"></span> Back to Patients
                    </Link>
                    <h1 class="text-3xl font-bold text-slate-900">
                        CKD Risk Assessment
                    </h1>
                    <p class="text-slate-500 text-sm mt-1">
                        Select a patient and complete the multi-step assessment
                    </p>
                </div>

                <!-- Patient Selection -->
                <div
                    class="mb-6 bg-white rounded-xl p-5 shadow-sm border border-slate-200"
                >
                    <div class="flex items-center gap-2 mb-3">
                        <div
                            class="w-5 h-5 text-indigo-600"
                            v-html="svgIcons.user"
                        ></div>
                        <label class="font-semibold text-slate-700"
                            >Select Patient</label
                        >
                    </div>
                    <select
                        v-model="selectedPatientId"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option :value="null">-- Select a patient --</option>
                        <option
                            v-for="patient in patients"
                            :key="patient.id"
                            :value="patient.id"
                        >
                            {{ patient.name }} - {{ patient.email }}
                        </option>
                    </select>
                </div>

                <!-- Results -->
                <transition name="fade">
                    <div
                        v-if="result"
                        class="mb-8 bg-white rounded-2xl shadow-lg border overflow-hidden animate-slide-up"
                    >
                        <div
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4"
                        >
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 text-white"
                                    v-html="svgIcons.ai"
                                ></div>
                                <h2 class="text-xl font-bold text-white">
                                    AI Prediction Results
                                </h2>
                            </div>
                        </div>
                        <div class="p-6">
                            <div
                                class="flex flex-col lg:flex-row gap-8 items-center justify-between"
                            >
                                <div class="relative">
                                    <svg class="w-48 h-48 transform -rotate-90">
                                        <circle
                                            cx="96"
                                            cy="96"
                                            r="88"
                                            fill="none"
                                            stroke="#E5E7EB"
                                            stroke-width="12"
                                        />
                                        <circle
                                            cx="96"
                                            cy="96"
                                            r="88"
                                            fill="none"
                                            :stroke="riskColor.color"
                                            stroke-width="12"
                                            stroke-dasharray="553"
                                            :stroke-dashoffset="
                                                553 -
                                                553 * result.ckd_probability
                                            "
                                            stroke-linecap="round"
                                        />
                                    </svg>
                                    <div
                                        class="absolute inset-0 flex flex-col items-center justify-center"
                                    >
                                        <span
                                            class="text-4xl font-black"
                                            :class="riskColor.textColor"
                                            >{{
                                                (
                                                    result.ckd_probability * 100
                                                ).toFixed(2)
                                            }}<span class="text-xl"
                                                >%</span
                                            ></span
                                        >
                                        <span class="text-sm text-slate-500"
                                            >Risk Score</span
                                        >
                                    </div>
                                </div>
                                <div class="flex-1 text-center lg:text-left">
                                    <div
                                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold mb-3"
                                        :class="
                                            riskColor.bg +
                                            ' ' +
                                            riskColor.textColor
                                        "
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.warning"
                                        ></div>
                                        {{ riskColor.text }}
                                    </div>
                                    <p
                                        class="text-2xl font-bold text-slate-800 mb-2"
                                    >
                                        {{ result.prediction }}
                                    </p>
                                </div>
                                <div
                                    class="bg-slate-50 rounded-xl p-4 max-w-sm"
                                >
                                    <div class="flex items-center gap-2 mb-2">
                                        <div
                                            class="w-5 h-5 text-indigo-600"
                                            v-html="svgIcons.info"
                                        ></div>
                                        <p class="font-semibold text-slate-700">
                                            Recommendation
                                        </p>
                                    </div>
                                    <p class="text-sm text-slate-600">
                                        {{ getRecommendation() }}
                                    </p>
                                    <Link
                                        :href="
                                            route('ckd.full-report', {
                                                patient: selectedPatientId,
                                            })
                                        "
                                        class="mt-3 inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.report"
                                        ></div>
                                        View Full Report →
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </transition>

                <div
                    v-if="page.props.errors?.api"
                    class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-200 text-sm"
                >
                    <p class="font-bold">Error:</p>
                    <p>{{ page.props.errors.api }}</p>
                </div>

                <div
                    v-if="!selectedPatientId"
                    class="bg-yellow-50 rounded-xl p-8 text-center border border-yellow-200"
                >
                    <div
                        class="w-16 h-16 mx-auto text-yellow-600 mb-3"
                        v-html="svgIcons.warning"
                    ></div>
                    <h3 class="text-lg font-semibold text-yellow-800">
                        No Patient Selected
                    </h3>
                    <p class="text-yellow-600 mt-1">
                        Please select a patient from the dropdown above
                    </p>
                </div>

                <div v-else>
                    <!-- Step Progress -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between">
                            <div
                                v-for="step in totalSteps"
                                :key="step"
                                class="flex-1 relative"
                            >
                                <div class="flex flex-col items-center">
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all"
                                        :class="
                                            currentStep >= step
                                                ? 'bg-indigo-600 text-white shadow-lg'
                                                : 'bg-slate-200 text-slate-500'
                                        "
                                    >
                                        {{ step }}
                                    </div>
                                    <span
                                        class="text-xs mt-2 text-slate-500 hidden sm:block"
                                    >
                                        {{
                                            step === 1
                                                ? "Vitals"
                                                : step === 2
                                                  ? "Kidney & Labs"
                                                  : step === 3
                                                    ? "Urine"
                                                    : step === 4
                                                      ? "Diet"
                                                      : "Review"
                                        }}
                                    </span>
                                </div>
                                <div
                                    v-if="step < totalSteps"
                                    class="absolute top-5 left-1/2 w-full h-0.5 -translate-y-1/2"
                                    :class="
                                        currentStep > step
                                            ? 'bg-indigo-600'
                                            : 'bg-slate-200'
                                    "
                                ></div>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="submit">
                        <!-- Step 1: Vital Signs -->
                        <div
                            v-show="currentStep === 1"
                            class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden"
                        >
                            <div
                                class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4"
                            >
                                <h2 class="text-xl font-bold text-white">
                                    Step 1: Vital Signs
                                </h2>
                            </div>
                            <div
                                class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5"
                            >
                                <div>
                                    <InputLabel
                                        value="Systolic BP (mmHg)"
                                    /><TextInput
                                        type="number"
                                        v-model="form.patientData.BPXSY1"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Diastolic BP (mmHg)"
                                    /><TextInput
                                        type="number"
                                        v-model="form.patientData.BPXDI1"
                                        class="w-full"
                                    />
                                </div>

                                <div>
                                    <InputLabel value="Waist (cm)" /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="form.patientData.BMXWAIST"
                                        class="w-full"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Kidney Function & Blood Labs -->
                        <div
                            v-show="currentStep === 2"
                            class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden"
                        >
                            <div
                                class="bg-gradient-to-r from-red-600 to-rose-600 px-6 py-4"
                            >
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-5 h-5 text-white"
                                        v-html="svgIcons.kidney"
                                    ></div>
                                    <h2 class="text-xl font-bold text-white">
                                        Step 2: Kidney Function & Blood Labs
                                    </h2>
                                </div>
                                <p class="text-red-100 text-sm mt-1">
                                    Enter kidney function markers and blood test
                                    results
                                </p>
                            </div>
                            <div class="p-6">
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6"
                                >
                                    <h3
                                        class="text-lg font-semibold text-slate-800 col-span-full mb-2"
                                    >
                                        Kidney Function
                                    </h3>
                                    <div>
                                        <InputLabel
                                            value="eGFR (mL/min/1.73m²)"
                                        />
                                        <TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.eGFR"
                                            class="w-full mt-1"
                                        />
                                        <p class="text-xs text-slate-400 mt-1">
                                            Normal: ≥60 | CKD: &lt;60
                                        </p>
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Creatinine (mg/dL)"
                                        />
                                        <TextInput
                                            type="number"
                                            step="0.01"
                                            v-model="
                                                form.patientData.creatinine
                                            "
                                            class="w-full mt-1"
                                        />
                                        <p class="text-xs text-slate-400 mt-1">
                                            Normal: 0.7-1.3 mg/dL
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-5"
                                >
                                    <h3
                                        class="text-lg font-semibold text-slate-800 col-span-full mb-2"
                                    >
                                        Blood Laboratory
                                    </h3>
                                    <div>
                                        <InputLabel
                                            value="Hemoglobin (g/dL)"
                                        /><TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.LBXHGB"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Cholesterol (mg/dL)"
                                        /><TextInput
                                            type="number"
                                            v-model="form.patientData.LBXTC"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Triglycerides (mg/dL)"
                                        /><TextInput
                                            type="number"
                                            v-model="form.patientData.LBXTR"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="BUN (mg/dL)"
                                        /><TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.LBXSBU"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Albumin (g/dL)"
                                        /><TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.LBXSAL"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Uric Acid (mg/dL)"
                                        /><TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.LBXSUA"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="Glucose (mg/dL)"
                                        /><TextInput
                                            type="number"
                                            v-model="form.patientData.LBXGLU"
                                            class="w-full"
                                        />
                                    </div>
                                    <div>
                                        <InputLabel
                                            value="HbA1c (%)"
                                        /><TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.patientData.LBXGH"
                                            class="w-full"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Urine Analysis -->
                        <div
                            v-show="currentStep === 3"
                            class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden"
                        >
                            <div
                                class="bg-gradient-to-r from-amber-600 to-orange-600 px-6 py-4"
                            >
                                <h2 class="text-xl font-bold text-white">
                                    Step 3: Urine Analysis
                                </h2>
                            </div>
                            <div
                                class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5"
                            >
                                <div>
                                    <InputLabel
                                        value="Urinary Creatinine (mg/dL)"
                                    /><TextInput
                                        type="number"
                                        v-model="form.patientData.URXUCR"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Urinary Albumin (µg/mL)"
                                    /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="form.patientData.URXUMA"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Urinary Cadmium (µg/L)"
                                    /><TextInput
                                        type="number"
                                        step="0.01"
                                        v-model="form.patientData.URXUCD"
                                        class="w-full"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Dietary Intake -->
                        <div
                            v-show="currentStep === 4"
                            class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden"
                        >
                            <div
                                class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4"
                            >
                                <h2 class="text-xl font-bold text-white">
                                    Step 4: Dietary Intake (Optional)
                                </h2>
                            </div>
                            <div
                                class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5"
                            >
                                <div>
                                    <InputLabel
                                        value="Total Protein (g)"
                                    /><TextInput
                                        type="number"
                                        step="0.01"
                                        v-model="form.patientData.DIET_DRXTP225"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel value="Legumes (g)" /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="
                                            form.patientData.DIET_DRXT_V_LEGUMES
                                        "
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Whole Grains (g)"
                                    /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="
                                            form.patientData.DIET_DRXT_G_WHOLE
                                        "
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Soy Protein (g)"
                                    /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="
                                            form.patientData.DIET_DRXT_PF_SOY
                                        "
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Vitamin E (mg)"
                                    /><TextInput
                                        type="number"
                                        step="0.1"
                                        v-model="form.patientData.DIET_DRXTATOA"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel value="Omega-3 (g)" /><TextInput
                                        type="number"
                                        step="0.001"
                                        v-model="form.patientData.DIET_DRXTM221"
                                        class="w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel value="Omega-6 (g)" /><TextInput
                                        type="number"
                                        step="0.001"
                                        v-model="form.patientData.DIET_DRXTP184"
                                        class="w-full"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Step 5: Review -->
                        <div
                            v-show="currentStep === 5"
                            class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden"
                        >
                            <div
                                class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4"
                            >
                                <h2 class="text-xl font-bold text-white">
                                    Step 5: Review & Submit
                                </h2>
                            </div>
                            <div class="p-6">
                                <div
                                    class="bg-amber-50 rounded-xl p-4 border border-amber-200 mb-4"
                                >
                                    <p class="text-sm text-amber-800">
                                        ⚠️ Verify all data before submitting
                                    </p>
                                </div>
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                >
                                    <div class="bg-slate-50 rounded-lg p-3">
                                        <p class="font-semibold text-slate-700">
                                            Kidney Function
                                        </p>
                                        <p class="text-sm">
                                            eGFR:
                                            {{ form.patientData.eGFR }} mL/min
                                        </p>
                                        <p class="text-sm">
                                            Creatinine:
                                            {{
                                                form.patientData.creatinine
                                            }}
                                            mg/dL
                                        </p>
                                    </div>
                                    <div class="bg-slate-50 rounded-lg p-3">
                                        <p class="font-semibold text-slate-700">
                                            Vitals
                                        </p>
                                        <p class="text-sm">
                                            BP: {{ form.patientData.BPXSY1 }}/{{
                                                form.patientData.BPXDI1
                                            }}
                                            mmHg
                                        </p>
                                    </div>
                                    <div class="bg-slate-50 rounded-lg p-3">
                                        <p class="font-semibold text-slate-700">
                                            Blood Markers
                                        </p>
                                        <p class="text-sm">
                                            Hemoglobin:
                                            {{ form.patientData.LBXHGB }} g/dL
                                        </p>
                                        <p class="text-sm">
                                            Glucose:
                                            {{ form.patientData.LBXGLU }} mg/dL
                                        </p>
                                        <p class="text-sm">
                                            HbA1c: {{ form.patientData.LBXGH }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation -->
                        <div class="flex justify-between mt-6">
                            <button
                                v-if="currentStep > 1"
                                type="button"
                                @click="prevStep"
                                class="px-6 py-2.5 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 flex items-center gap-2"
                            >
                                <span v-html="svgIcons.back"></span> Previous
                            </button>
                            <div v-else class="w-24"></div>

                            <button
                                v-if="currentStep < totalSteps"
                                type="button"
                                @click="nextStep"
                                class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 flex items-center gap-2"
                            >
                                Next <span v-html="svgIcons.next"></span>
                            </button>

                            <button
                                v-else
                                type="submit"
                                :disabled="form.processing"
                                class="px-8 py-2.5 bg-green-600 text-white rounded-xl hover:bg-green-700 flex items-center gap-2"
                            >
                                <div class="w-5 h-5" v-html="svgIcons.ai"></div>
                                Run AI Prediction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.5s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.animate-scale-up {
    animation: scaleUp 0.3s ease-out;
}

.animate-slide-up {
    animation: slideUp 0.5s ease-out;
}

.animate-pulse-slow {
    animation: pulseSlow 2s ease-in-out infinite;
}

@keyframes scaleUp {
    from {
        transform: scale(0.9);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes pulseSlow {
    0%,
    100% {
        opacity: 1;
    }
    50% {
        opacity: 0.85;
    }
}
@keyframes spinSlow {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.animate-spin-slow {
    animation: spinSlow 2s linear infinite;
}
</style>
