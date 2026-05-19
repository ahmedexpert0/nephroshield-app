<!-- resources/js/Pages/Doctor/EditPatient.vue -->
<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { useForm } from "@inertiajs/vue3";
import { Link, router } from "@inertiajs/vue3";

import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import Multiselect from "@vueform/multiselect";
import "@vueform/multiselect/themes/default.css";
import { computed } from "vue";

const props = defineProps({
    patient: {
        type: Object,
        required: true,
    },
});
const handleLogout = () => {
    router.post(route("logout"));
};

// SVG Icons
const svgIcons = {
    user: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>`,
    email: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>`,
    height: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 12h18M3 18h18M8 3v18m8-18v18" /></svg>`,
    weight: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" /></svg>`,
    medical: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>`,
    medication: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>`,
    calculator: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>`,
    info: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
};

const form = useForm({
    // Account information
    name: props.patient.name,
    email: props.patient.email,

    // Static patient fields
    gender: props.patient.patient_profile?.gender || "",
    birth_year: props.patient.patient_profile?.birth_year || "",
    height_cm: props.patient.patient_profile?.height_cm || "",
    weight_kg: props.patient.patient_profile?.weight_kg || "",
    bpq020: props.patient.patient_profile?.bpq020 || "",
    diq010: props.patient.patient_profile?.diq010 || "",
    has_diabetes_med: props.patient.patient_profile?.has_diabetes_med || false,
    has_nsaid: props.patient.patient_profile?.has_nsaid || false,
    has_ace_arb: props.patient.patient_profile?.has_ace_arb || false,
    total_medications: props.patient.patient_profile?.total_medications || 0,
});

// Calculate BMI
const calculatedBMI = computed(() => {
    if (form.height_cm && form.weight_kg) {
        const heightM = form.height_cm / 100;
        const bmi = (form.weight_kg / (heightM * heightM)).toFixed(1);
        return bmi;
    }
    return null;
});

// BMI Category
const bmiCategory = computed(() => {
    const bmi = calculatedBMI.value;
    if (!bmi) return null;
    if (bmi < 18.5)
        return {
            label: "Underweight",
            color: "text-blue-600",
            bg: "bg-blue-50",
        };
    if (bmi < 25)
        return { label: "Normal", color: "text-green-600", bg: "bg-green-50" };
    if (bmi < 30)
        return {
            label: "Overweight",
            color: "text-yellow-600",
            bg: "bg-yellow-50",
        };
    return { label: "Obese", color: "text-red-600", bg: "bg-red-50" };
});

const genderOptions = [
    { value: "male", label: "Male" },
    { value: "female", label: "Female" },
];

const bpq020Options = [
    { value: 1, label: "Yes - Diagnosed with hypertension" },
    { value: 2, label: "No - No history of hypertension" },
];

const diq010Options = [
    { value: 1, label: "Yes - Diagnosed with diabetes" },
    { value: 2, label: "No - No history of diabetes" },
    { value: 3, label: "Borderline - Pre-diabetic" },
];

const currentYear = new Date().getFullYear();
const years = Array.from({ length: 100 }, (_, i) => {
    const year = currentYear - i;
    return { value: year, label: year.toString() };
});

const update = () => {
    form.put(route("doctor.patients.update", props.patient.id));
};
</script>

<template>
    <AuthenticatedLayout>
        <template #header>Edit Profile</template>
        <div>
            <div class="max-w-4xl mx-auto">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-slate-900">
                        Edit Patient Profile
                    </h1>
                    <p class="text-slate-500 mt-1">
                        Update patient information and medical history
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-6 h-6 text-white"
                                v-html="svgIcons.user"
                            ></div>
                            <h2 class="text-2xl font-bold text-white">
                                Edit Patient
                            </h2>
                        </div>
                        <p class="text-blue-100 mt-1">
                            Patient ID: #{{ patient.id }}
                        </p>
                    </div>

                    <form @submit.prevent="update" class="p-6 space-y-8">
                        <!-- Account Credentials -->
                        <div>
                            <div
                                class="flex items-center gap-2 mb-4 pb-2 border-b"
                            >
                                <div
                                    class="w-5 h-5 text-slate-600"
                                    v-html="svgIcons.user"
                                ></div>
                                <h3
                                    class="text-lg font-semibold text-slate-800"
                                >
                                    Account Information
                                </h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <InputLabel value="Full Name" required />
                                    <TextInput
                                        v-model="form.name"
                                        class="w-full"
                                        required
                                    />
                                    <InputError :message="form.errors.name" />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Email Address"
                                        required
                                    />
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                                        >
                                            <div
                                                class="w-4 h-4 text-slate-400"
                                                v-html="svgIcons.email"
                                            ></div>
                                        </div>
                                        <TextInput
                                            type="email"
                                            v-model="form.email"
                                            class="w-full pl-10"
                                            required
                                        />
                                    </div>
                                    <InputError :message="form.errors.email" />
                                </div>
                            </div>
                        </div>

                        <!-- Demographics -->
                        <div>
                            <div
                                class="flex items-center gap-2 mb-4 pb-2 border-b"
                            >
                                <div
                                    class="w-5 h-5 text-slate-600"
                                    v-html="svgIcons.user"
                                ></div>
                                <h3
                                    class="text-lg font-semibold text-slate-800"
                                >
                                    Demographics
                                </h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <InputLabel value="Gender" required />
                                    <Multiselect
                                        v-model="form.gender"
                                        :options="genderOptions"
                                        label="label"
                                        valueProp="value"
                                        placeholder="Select gender"
                                        :searchable="false"
                                        :canClear="false"
                                        :required="true"
                                    />
                                    <InputError :message="form.errors.gender" />
                                </div>
                                <div>
                                    <InputLabel value="Birth Year" required />
                                    <Multiselect
                                        v-model="form.birth_year"
                                        :options="years"
                                        label="label"
                                        valueProp="value"
                                        placeholder="Select birth year"
                                        :searchable="true"
                                        :canClear="false"
                                        :required="true"
                                    />
                                    <InputError
                                        :message="form.errors.birth_year"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Anthropometric Measurements -->
                        <div>
                            <div
                                class="flex items-center gap-2 mb-4 pb-2 border-b"
                            >
                                <div
                                    class="w-5 h-5 text-slate-600"
                                    v-html="svgIcons.height"
                                ></div>
                                <h3
                                    class="text-lg font-semibold text-slate-800"
                                >
                                    Anthropometric Measurements
                                </h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <InputLabel value="Height (cm)" required />
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                                        >
                                            <div
                                                class="w-4 h-4 text-slate-400"
                                                v-html="svgIcons.height"
                                            ></div>
                                        </div>
                                        <TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.height_cm"
                                            class="w-full pl-10"
                                            placeholder="e.g., 170"
                                            required
                                        />
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Reference range: 140-200 cm
                                    </p>
                                    <InputError
                                        :message="form.errors.height_cm"
                                    />
                                </div>
                                <div>
                                    <InputLabel value="Weight (kg)" required />
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                                        >
                                            <div
                                                class="w-4 h-4 text-slate-400"
                                                v-html="svgIcons.weight"
                                            ></div>
                                        </div>
                                        <TextInput
                                            type="number"
                                            step="0.1"
                                            v-model="form.weight_kg"
                                            class="w-full pl-10"
                                            placeholder="e.g., 70"
                                            required
                                        />
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Reference range: 40-150 kg
                                    </p>
                                    <InputError
                                        :message="form.errors.weight_kg"
                                    />
                                </div>
                            </div>

                            <!-- BMI Display Card -->
                            <div
                                v-if="calculatedBMI"
                                class="mt-4 p-4 rounded-lg"
                                :class="bmiCategory?.bg || 'bg-slate-50'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-5 h-5"
                                            :class="
                                                bmiCategory?.color ||
                                                'text-slate-600'
                                            "
                                            v-html="svgIcons.calculator"
                                        ></div>
                                        <span
                                            class="text-sm font-medium"
                                            :class="
                                                bmiCategory?.color ||
                                                'text-slate-700'
                                            "
                                        >
                                            Body Mass Index (BMI)
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="text-2xl font-bold"
                                            :class="
                                                bmiCategory?.color ||
                                                'text-slate-800'
                                            "
                                        >
                                            {{ calculatedBMI }}
                                        </span>
                                        <span
                                            class="text-sm text-slate-500 ml-1"
                                            >kg/m²</span
                                        >
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span
                                        class="text-xs font-medium px-2 py-1 rounded-full"
                                        :class="
                                            bmiCategory?.color +
                                            ' ' +
                                            bmiCategory?.bg
                                        "
                                    >
                                        {{ bmiCategory?.label }}
                                    </span>
                                </div>
                                <div
                                    class="mt-3 h-2 bg-slate-200 rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full rounded-full transition-all"
                                        :class="{
                                            'bg-blue-500':
                                                bmiCategory?.label ===
                                                'Underweight',
                                            'bg-green-500':
                                                bmiCategory?.label === 'Normal',
                                            'bg-yellow-500':
                                                bmiCategory?.label ===
                                                'Overweight',
                                            'bg-red-500':
                                                bmiCategory?.label === 'Obese',
                                        }"
                                        :style="{
                                            width: `${Math.min((calculatedBMI / 40) * 100, 100)}%`,
                                        }"
                                    ></div>
                                </div>
                                <div
                                    class="flex justify-between text-xs text-slate-400 mt-1"
                                >
                                    <span>Underweight</span>
                                    <span>Normal</span>
                                    <span>Overweight</span>
                                    <span>Obese</span>
                                </div>
                            </div>
                        </div>

                        <!-- Medical History -->
                        <div>
                            <div
                                class="flex items-center gap-2 mb-4 pb-2 border-b"
                            >
                                <div
                                    class="w-5 h-5 text-slate-600"
                                    v-html="svgIcons.medical"
                                ></div>
                                <h3
                                    class="text-lg font-semibold text-slate-800"
                                >
                                    Medical History
                                </h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <InputLabel
                                        value="Hypertension Status"
                                        required
                                    />
                                    <Multiselect
                                        v-model="form.bpq020"
                                        :options="bpq020Options"
                                        label="label"
                                        valueProp="value"
                                        placeholder="Select hypertension status"
                                        :searchable="false"
                                        :canClear="false"
                                        :required="true"
                                    />
                                    <p class="text-xs text-slate-500 mt-1">
                                        Has the patient been diagnosed with
                                        hypertension?
                                    </p>
                                    <InputError :message="form.errors.bpq020" />
                                </div>
                                <div>
                                    <InputLabel
                                        value="Diabetes Status"
                                        required
                                    />
                                    <Multiselect
                                        v-model="form.diq010"
                                        :options="diq010Options"
                                        label="label"
                                        valueProp="value"
                                        placeholder="Select diabetes status"
                                        :searchable="false"
                                        :canClear="false"
                                        :required="true"
                                    />
                                    <p class="text-xs text-slate-500 mt-1">
                                        Has the patient been diagnosed with
                                        diabetes?
                                    </p>
                                    <InputError :message="form.errors.diq010" />
                                </div>
                            </div>
                        </div>

                        <!-- Current Medications -->
                        <div>
                            <div
                                class="flex items-center gap-2 mb-4 pb-2 border-b"
                            >
                                <div
                                    class="w-5 h-5 text-slate-600"
                                    v-html="svgIcons.medication"
                                ></div>
                                <h3
                                    class="text-lg font-semibold text-slate-800"
                                >
                                    Current Medications
                                </h3>
                            </div>
                            <div class="space-y-4">
                                <div
                                    class="grid grid-cols-1 md:grid-cols-3 gap-3"
                                >
                                    <label
                                        class="flex items-center space-x-2 p-3 bg-slate-50 rounded-lg cursor-pointer hover:bg-slate-100 transition border border-slate-200"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="form.has_diabetes_med"
                                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                        />
                                        <span class="text-sm text-slate-700"
                                            >Diabetes Medication</span
                                        >
                                    </label>
                                    <label
                                        class="flex items-center space-x-2 p-3 bg-slate-50 rounded-lg cursor-pointer hover:bg-slate-100 transition border border-slate-200"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="form.has_nsaid"
                                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                        />
                                        <span class="text-sm text-slate-700"
                                            >NSAIDs (Ibuprofen, Naproxen)</span
                                        >
                                    </label>
                                    <label
                                        class="flex items-center space-x-2 p-3 bg-slate-50 rounded-lg cursor-pointer hover:bg-slate-100 transition border border-slate-200"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="form.has_ace_arb"
                                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                        />
                                        <span class="text-sm text-slate-700"
                                            >ACE/ARB Inhibitors</span
                                        >
                                    </label>
                                </div>
                                <div>
                                    <InputLabel
                                        value="Total Number of Medications"
                                    />
                                    <TextInput
                                        type="number"
                                        v-model="form.total_medications"
                                        min="0"
                                        class="w-40"
                                        placeholder="0"
                                    />
                                    <p class="text-xs text-slate-500 mt-1">
                                        Count all prescribed medications the
                                        patient is currently taking
                                    </p>
                                    <InputError
                                        :message="form.errors.total_medications"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div
                            class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg"
                        >
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-5 h-5 text-blue-600 mt-0.5"
                                    v-html="svgIcons.info"
                                ></div>
                                <div>
                                    <p
                                        class="text-sm font-semibold text-blue-800"
                                    >
                                        Important Note
                                    </p>
                                    <p class="text-sm text-blue-700">
                                        These fields represent permanent patient
                                        information. Changes to medical history
                                        or medications should be documented in
                                        the patient's clinical records. Weight
                                        and BMI will be tracked over time during
                                        clinical visits.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-4 border-t">
                            <button
                                type="button"
                                @click="
                                    $inertia.visit(
                                        route('doctor.patients.index'),
                                    )
                                "
                                class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition font-medium"
                            >
                                Cancel
                            </button>
                            <PrimaryButton
                                :disabled="form.processing"
                                class="bg-blue-600 hover:bg-blue-700 px-6"
                            >
                                {{
                                    form.processing
                                        ? "Updating..."
                                        : "Save Changes"
                                }}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Custom Multiselect styling */
:deep(.multiselect) {
    --ms-border-color: #d1d5db;
    --ms-ring-color: #3b82f6;
    --ms-option-bg-pointed: #eff6ff;
    --ms-bg: #ffffff;
    --ms-py: 0.5rem;
    --ms-px: 0.75rem;
}

:deep(.multiselect.is-required) {
    --ms-ring-color: #ef4444;
}

:deep(.multiselect__tag) {
    background: #eff6ff;
    color: #1e40af;
}

:deep(.multiselect__option--selected) {
    background: #3b82f6;
    color: white;
}
</style>
