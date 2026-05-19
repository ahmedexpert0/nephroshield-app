<script setup>
import { useForm, Head, Link, usePage } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import { computed, watch, ref } from "vue";

const props = defineProps({
    errors: Object,
    flash: Object,
});

const page = usePage();

const result = computed(() => {
    return (
        props.flash?.prediction_result ||
        page.props.flash?.prediction_result ||
        null
    );
});

watch(
    () => result.value,
    (newVal) => {
        if (newVal) console.log("AI Prediction Received:", newVal);
    },
    { immediate: true },
);

const form = useForm({
    height_cm: 170,
    patientData: {
        // Demographics
        RIDAGEYR: 45,
        sex_male: 1,
        race_NH_White: 1,
        race_NH_Black: 0,
        race_Mexican_American: 0,
        race_Other_Hispanic: 0,

        // Medical History
        BPQ020: 2,
        DIQ010: 2,
        has_diabetes_med: 0,
        has_nsaid: 0,
        has_ace_arb: 0,
        total_medications: 0,

        // Vitals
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

        // Urine
        URXUCR: 100,
        URXUMA: 10,
        URXUCD: 0.15,

        // Diet
        DIET_DRXTP225: 0.1,
        DIET_DRXT_V_LEGUMES: 20,
        DIET_DRXT_G_WHOLE: 30,
        DIET_DRXT_PF_SOY: 5,
        DIET_DRXTATOA: 10,
        DIET_DRXTM221: 0.01,
        DIET_DRXTP184: 0.01,
    },
});

const submit = () => {
    form.post(route("ckd.predict"), {
        preserveScroll: true,
        onFinish: () => console.log("Post request finished"),
    });
};

// Helper for section toggle (collapsible)
const openSections = ref({
    demographics: true,
    medical: true,
    vitals: true,
    bloodLabs: true,
    urine: true,
    diet: true,
});
const toggle = (section) => {
    openSections.value[section] = !openSections.value[section];
};
</script>

<template>
    <AuthenticatedLayout>
        <template #header>CKD Assessment</template>
        <div>
            <Head title="CKD AI Prediction" />

            <link
                href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap"
                rel="stylesheet"
            />

            <div class="max-w-5xl mx-auto">
                <!-- Header -->
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <Link
                            :href="route('clinical-records.index')"
                            class="text-indigo-500 hover:text-indigo-700 text-sm font-medium inline-flex items-center gap-1"
                        >
                            <span>&#8592;</span> Back to Records
                        </Link>
                        <h1 class="text-3xl font-bold text-gray-900 mt-1">
                            CKD Risk Assessment
                        </h1>
                        <p class="text-gray-500 text-sm mt-1">
                            Fill in patient data below, then run the AI model
                            prediction.
                        </p>
                    </div>
                </div>

                <!-- Result Banner -->
                <transition name="fade">
                    <div
                        v-if="result"
                        class="mb-8 rounded-2xl p-6 text-white shadow-lg flex items-center justify-between"
                        style="
                            background: linear-gradient(
                                135deg,
                                #4f46e5,
                                #7c3aed
                            );
                        "
                    >
                        <div>
                            <p
                                class="uppercase tracking-widest text-xs font-bold opacity-80"
                            >
                                AI Diagnosis
                            </p>
                            <h2 class="text-4xl font-black mt-1">
                                {{ result.prediction }}
                            </h2>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold uppercase opacity-80">
                                Risk of CKD
                            </p>
                            <p class="text-4xl font-mono font-bold">
                                {{ (result.ckd_probability * 100).toFixed(2) }}%
                            </p>
                        </div>
                    </div>
                </transition>

                <!-- Error -->
                <div
                    v-if="page.props.errors?.api"
                    class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-200 text-sm"
                >
                    <p class="font-bold">Model Connection Error:</p>
                    <p>{{ page.props.errors.api }}</p>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- ─── DEMOGRAPHICS ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('demographics')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                👤 Demographics
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.demographics ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.demographics"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-4 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="Age (years)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.RIDAGEYR"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Height (cm)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.height_cm"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Sex (1=Male, 0=Female)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.sex_male"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                >
                                    <option :value="1">Male</option>
                                    <option :value="0">Female</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Race: NH White"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.race_NH_White"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Race: NH Black"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.race_NH_Black"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Race: Mexican American"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="
                                        form.patientData.race_Mexican_American
                                    "
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Race: Other Hispanic"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="
                                        form.patientData.race_Other_Hispanic
                                    "
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- ─── MEDICAL HISTORY ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('medical')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                🏥 Medical History & Medications
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.medical ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.medical"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-3 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="Hypertension (BPQ020)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.BPQ020"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes (1)</option>
                                    <option :value="2">No (2)</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Diabetes (DIQ010)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.DIQ010"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes (1)</option>
                                    <option :value="2">No (2)</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Diabetes Medication"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.has_diabetes_med"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="NSAID Use"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.has_nsaid"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="ACE/ARB Use"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <select
                                    v-model="form.patientData.has_ace_arb"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                >
                                    <option :value="1">Yes</option>
                                    <option :value="0">No</option>
                                </select>
                            </div>
                            <div>
                                <InputLabel
                                    value="Total Medications"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.total_medications"
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- ─── VITALS ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('vitals')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                💓 Vital Signs & Body Measurements
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.vitals ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.vitals"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-4 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="Systolic BP (mmHg)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.BPXSY1"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Diastolic BP (mmHg)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.BPXDI1"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="BMI (kg/m²)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.BMXBMI"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Waist Circumference (cm)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.BMXWAIST"
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- ─── BLOOD LABS ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('bloodLabs')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                🩸 Blood Laboratory Results
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.bloodLabs ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.bloodLabs"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-4 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="Hemoglobin (g/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.LBXHGB"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Total Cholesterol (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.LBXTC"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Triglycerides (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.LBXTR"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="BUN — LBXSBU (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.LBXSBU"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Serum Albumin (g/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.LBXSAL"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Uric Acid (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.LBXSUA"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Blood Lead — LBXBPB (µg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.LBXBPB"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Blood Cadmium — LBXBCD (µg/L)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.LBXBCD"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="LBX4PA"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.001"
                                    v-model="form.patientData.LBX4PA"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="LBXBCC"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.LBXBCC"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Blood Mercury — LBXTHG (µg/L)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.LBXTHG"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Fasting Glucose (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.LBXGLU"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="HbA1c (%) — LBXGH"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.LBXGH"
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- ─── URINE ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('urine')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                🧪 Urine Tests
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.urine ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.urine"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-3 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="Urinary Creatinine (mg/dL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    v-model="form.patientData.URXUCR"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Urinary Albumin (µg/mL)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.URXUMA"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Urinary Cadmium — URXUCD (µg/L)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.URXUCD"
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- ─── DIET ─── -->
                    <div
                        class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    >
                        <button
                            type="button"
                            @click="toggle('diet')"
                            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition"
                        >
                            <h3 class="text-base font-semibold text-gray-800">
                                🥗 Dietary Intake
                            </h3>
                            <span class="text-gray-400 text-lg">{{
                                openSections.diet ? "−" : "+"
                            }}</span>
                        </button>
                        <div
                            v-show="openSections.diet"
                            class="px-6 pb-6 grid grid-cols-2 md:grid-cols-4 gap-4"
                        >
                            <div>
                                <InputLabel
                                    value="DRXTP225 (g)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    v-model="form.patientData.DIET_DRXTP225"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Legumes (g)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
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
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.DIET_DRXT_G_WHOLE"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Soy Protein (g)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.DIET_DRXT_PF_SOY"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="Total Tocopherol Alpha (mg)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.patientData.DIET_DRXTATOA"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="DRXTM221 (g)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.001"
                                    v-model="form.patientData.DIET_DRXTM221"
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    value="DRXTP184 (g)"
                                    class="text-xs text-gray-500 mb-1"
                                />
                                <TextInput
                                    type="number"
                                    step="0.001"
                                    v-model="form.patientData.DIET_DRXTP184"
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-center pt-2 pb-8">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-10 py-3 rounded-xl text-white font-semibold text-base shadow transition-all"
                            :class="
                                form.processing
                                    ? 'opacity-50 cursor-not-allowed bg-indigo-400'
                                    : 'bg-indigo-600 hover:bg-indigo-700 hover:shadow-lg'
                            "
                        >
                            <span v-if="form.processing"
                                >⏳ AI is Processing...</span
                            >
                            <span v-else>🚀 Run AI Model Prediction</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition:
        opacity 0.4s ease,
        transform 0.4s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-8px);
}
</style>
