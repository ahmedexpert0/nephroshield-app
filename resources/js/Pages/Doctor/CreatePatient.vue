<!-- resources/js/Pages/Doctor/CreatePatient.vue -->
<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { useForm } from "@inertiajs/vue3";
import { Link, router } from "@inertiajs/vue3";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    gender: "",
    birth_year: "",
    height_cm: "", // New field
    weight_kg: "", // New field
    bpq020: "",
    diq010: "",
    has_diabetes_med: false,
    has_nsaid: false,
    has_ace_arb: false,
    total_medications: 0,
});

const currentYear = new Date().getFullYear();
const years = Array.from({ length: 100 }, (_, i) => currentYear - i);

const handleLogout = () => {
    router.post(route("logout"));
};
// Calculate BMI helper
const calculateBMI = () => {
    if (form.height_cm && form.weight_kg) {
        const heightM = form.height_cm / 100;
        const bmi = (form.weight_kg / (heightM * heightM)).toFixed(1);
        return bmi;
    }
    return null;
};

const submit = () => {
    form.post(route("doctor.patients.store"));
};
</script>

<template>
    <AuthenticatedLayout>
        <!-- Navigation Bar -->

        <div class="py-12">
            <div
                class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden"
            >
                <div
                    class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4"
                >
                    <h2 class="text-2xl font-bold text-white">
                        Create New Patient
                    </h2>
                    <p class="text-green-100">
                        Fill in permanent patient information (only needed once)
                    </p>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-8">
                    <!-- Account Credentials -->
                    <div>
                        <h3
                            class="text-lg font-semibold mb-4 pb-2 border-b text-slate-800"
                        >
                            Login Credentials
                        </h3>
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
                                <InputLabel value="Email" required />
                                <TextInput
                                    type="email"
                                    v-model="form.email"
                                    class="w-full"
                                    required
                                />
                                <InputError :message="form.errors.email" />
                            </div>
                            <div>
                                <InputLabel value="Password" required />
                                <TextInput
                                    type="password"
                                    v-model="form.password"
                                    class="w-full"
                                    required
                                />
                                <InputError :message="form.errors.password" />
                            </div>
                            <div>
                                <InputLabel value="Confirm Password" required />
                                <TextInput
                                    type="password"
                                    v-model="form.password_confirmation"
                                    class="w-full"
                                    required
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Demographics -->
                    <div>
                        <h3
                            class="text-lg font-semibold mb-4 pb-2 border-b text-slate-800"
                        >
                            Demographics
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <InputLabel value="Gender" required />
                                <select
                                    v-model="form.gender"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                    required
                                >
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                                <InputError :message="form.errors.gender" />
                            </div>
                            <div>
                                <InputLabel value="Birth Year" required />
                                <select
                                    v-model="form.birth_year"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                    required
                                >
                                    <option value="">Select Year</option>
                                    <option
                                        v-for="year in years"
                                        :key="year"
                                        :value="year"
                                    >
                                        {{ year }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.birth_year" />
                            </div>
                        </div>
                    </div>

                    <!-- Anthropometric Measurements (NEW SECTION) -->
                    <div>
                        <h3
                            class="text-lg font-semibold mb-4 pb-2 border-b text-slate-800"
                        >
                            Anthropometric Measurements
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <InputLabel value="Height (cm)" required />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.height_cm"
                                    class="w-full"
                                    placeholder="e.g., 170"
                                    required
                                />
                                <p class="text-xs text-gray-500 mt-1">
                                    Reference range: 140-200 cm
                                </p>
                                <InputError :message="form.errors.height_cm" />
                            </div>
                            <div>
                                <InputLabel value="Weight (kg)" required />
                                <TextInput
                                    type="number"
                                    step="0.1"
                                    v-model="form.weight_kg"
                                    class="w-full"
                                    placeholder="e.g., 70"
                                    required
                                />
                                <p class="text-xs text-gray-500 mt-1">
                                    Reference range: 40-150 kg
                                </p>
                                <InputError :message="form.errors.weight_kg" />
                            </div>
                        </div>

                        <!-- BMI Display -->
                        <div
                            v-if="calculateBMI()"
                            class="mt-3 p-3 bg-blue-50 rounded-lg border border-blue-200"
                        >
                            <div class="flex items-center gap-2">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-600"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span class="text-sm font-medium text-blue-800"
                                    >Calculated BMI:
                                    <strong
                                        >{{ calculateBMI() }} kg/m²</strong
                                    ></span
                                >
                                <span class="text-xs text-blue-600 ml-2">
                                    ({{
                                        calculateBMI() < 18.5
                                            ? "Underweight"
                                            : calculateBMI() < 25
                                              ? "Normal"
                                              : calculateBMI() < 30
                                                ? "Overweight"
                                                : "Obese"
                                    }})
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Medical History -->
                    <div>
                        <h3
                            class="text-lg font-semibold mb-4 pb-2 border-b text-slate-800"
                        >
                            Medical History
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <InputLabel value="Hypertension" required />
                                <select
                                    v-model="form.bpq020"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                    required
                                >
                                    <option value="">Select</option>
                                    <option :value="1">
                                        Yes - Diagnosed with hypertension
                                    </option>
                                    <option :value="2">
                                        No - No history of hypertension
                                    </option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">
                                    Has the patient been told they have
                                    hypertension?
                                </p>
                                <InputError :message="form.errors.bpq020" />
                            </div>
                            <div>
                                <InputLabel value="Diabetes" required />
                                <select
                                    v-model="form.diq010"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                    required
                                >
                                    <option value="">Select</option>
                                    <option :value="1">
                                        Yes - Diagnosed with diabetes
                                    </option>
                                    <option :value="2">
                                        No - No history of diabetes
                                    </option>
                                    <option :value="3">
                                        Borderline - Pre-diabetic
                                    </option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">
                                    Has the patient been told they have
                                    diabetes?
                                </p>
                                <InputError :message="form.errors.diq010" />
                            </div>
                        </div>
                    </div>

                    <!-- Current Medications -->
                    <div>
                        <h3
                            class="text-lg font-semibold mb-4 pb-2 border-b text-slate-800"
                        >
                            Current Medications
                        </h3>
                        <div class="space-y-4">
                            <div class="flex flex-wrap gap-6">
                                <label class="flex items-center space-x-2">
                                    <input
                                        type="checkbox"
                                        v-model="form.has_diabetes_med"
                                        class="rounded border-gray-300 text-indigo-600"
                                    />
                                    <span class="text-sm"
                                        >Diabetes Medication (Insulin,
                                        Metformin, etc.)</span
                                    >
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input
                                        type="checkbox"
                                        v-model="form.has_nsaid"
                                        class="rounded border-gray-300 text-indigo-600"
                                    />
                                    <span class="text-sm"
                                        >NSAIDs (Ibuprofen, Naproxen,
                                        etc.)</span
                                    >
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input
                                        type="checkbox"
                                        v-model="form.has_ace_arb"
                                        class="rounded border-gray-300 text-indigo-600"
                                    />
                                    <span class="text-sm"
                                        >ACE/ARB Inhibitors (Lisinopril,
                                        Losartan, etc.)</span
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
                                    class="w-32"
                                />
                                <p class="text-xs text-gray-500 mt-1">
                                    Count all prescribed medications the patient
                                    is currently taking
                                </p>
                                <InputError
                                    :message="form.errors.total_medications"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Info Note -->
                    <div
                        class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg"
                    >
                        <div class="flex items-start gap-2">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mt-0.5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">
                                    Important Note
                                </p>
                                <p class="text-sm text-blue-700">
                                    These fields are permanent patient
                                    information. Dynamic data (weight changes,
                                    blood pressure, laboratory results) will be
                                    added during clinical visits and tracked
                                    over time.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end pt-4">
                        <PrimaryButton
                            :disabled="form.processing"
                            class="bg-green-600 hover:bg-green-700 px-6"
                        >
                            {{
                                form.processing
                                    ? "Creating Patient..."
                                    : "Create Patient Account"
                            }}
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
