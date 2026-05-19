<script setup>
import { Link, Head, router } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { computed } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    patients: Array,
});

// SVG Icons
const svgIcons = {
    add: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>`,
    empty: `<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>`,
    edit: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>`,
    critical: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`,
    severe: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`,
    high: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`,
    moderate: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`,
    mild: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.746 3.746 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>`,
    low: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.746 3.746 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>`,
    pending: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
    view: `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`,
};

// Get the latest clinical record for a patient
const getLatestClinicalRecord = (patient) => {
    if (!patient.clinical_records || patient.clinical_records.length === 0) {
        return null;
    }
    return patient.clinical_records.sort(
        (a, b) => new Date(b.recorded_at) - new Date(a.recorded_at),
    )[0];
};

// Calculate CKD stage based on eGFR
const getCKDStage = (egfr) => {
    if (!egfr)
        return {
            stage: "No Data",
            order: 99,
            color: "gray",
            risk: "Unknown",
            egfr: null,
        };
    if (egfr >= 90)
        return {
            stage: "Stage 1",
            order: 1,
            color: "green",
            risk: "Low",
            egfr: egfr,
        };
    if (egfr >= 60)
        return {
            stage: "Stage 2",
            order: 2,
            color: "emerald",
            risk: "Mild",
            egfr: egfr,
        };
    if (egfr >= 45)
        return {
            stage: "Stage 3a",
            order: 3,
            color: "yellow",
            risk: "Moderate",
            egfr: egfr,
        };
    if (egfr >= 30)
        return {
            stage: "Stage 3b",
            order: 4,
            color: "orange",
            risk: "High",
            egfr: egfr,
        };
    if (egfr >= 15)
        return {
            stage: "Stage 4",
            order: 5,
            color: "red",
            risk: "Severe",
            egfr: egfr,
        };
    return {
        stage: "Stage 5",
        order: 6,
        color: "darkred",
        risk: "Critical",
        egfr: egfr,
    };
};

// Process and group patients by CKD stage
const groupedPatients = computed(() => {
    const patientsWithStage = props.patients.map((patient) => {
        const latestRecord = getLatestClinicalRecord(patient);
        const egfr = latestRecord?.egfr;
        const stageInfo = getCKDStage(egfr);

        return {
            ...patient,
            latestEgfr: egfr,
            stageInfo: stageInfo,
            latestRecordDate: latestRecord?.recorded_at,
            hasData: !!egfr,
        };
    });

    // Sort by stage order (worst first: Stage 5 → Stage 1, then No Data at bottom)
    const sorted = patientsWithStage.sort((a, b) => {
        if (!a.hasData && !b.hasData) return 0;
        if (!a.hasData) return 1;
        if (!b.hasData) return -1;
        return b.stageInfo.order - a.stageInfo.order;
    });

    // Group by stage
    const groups = {
        critical: [],
        severe: [],
        high: [],
        moderate: [],
        mild: [],
        low: [],
        noData: [],
    };

    sorted.forEach((patient) => {
        if (!patient.hasData) {
            groups.noData.push(patient);
        } else if (patient.stageInfo.order === 6) {
            groups.critical.push(patient);
        } else if (patient.stageInfo.order === 5) {
            groups.severe.push(patient);
        } else if (patient.stageInfo.order === 4) {
            groups.high.push(patient);
        } else if (patient.stageInfo.order === 3) {
            groups.moderate.push(patient);
        } else if (patient.stageInfo.order === 2) {
            groups.mild.push(patient);
        } else if (patient.stageInfo.order === 1) {
            groups.low.push(patient);
        }
    });

    return groups;
});

// Format date
const formatDate = (date) => {
    if (!date) return "No records";
    return new Date(date).toLocaleDateString("en-GB", {
        year: "numeric",
        month: "short",
        day: "numeric",
    });
};
const handleLogout = () => {
    router.post(route("logout"));
};
// Get stage icon
const getStageIcon = (stage) => {
    const icons = {
        critical: svgIcons.critical,
        severe: svgIcons.severe,
        high: svgIcons.high,
        moderate: svgIcons.moderate,
        mild: svgIcons.mild,
        low: svgIcons.low,
        noData: svgIcons.pending,
    };
    return icons[stage] || svgIcons.pending;
};
</script>

<template>
    <AuthenticatedLayout>
        <template #header>My Patients</template>
        <Head title="Patients - Clinical Dashboard" />

        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div
                class="flex flex-col sm:flex-row justify-between items-end sm:items-center mb-10 gap-4"
            >
                <div>
                    <h1
                        class="text-4xl font-black text-slate-900 tracking-tight"
                    >
                        Patients Dashboard
                    </h1>
                    <p class="text-slate-500 mt-2 font-medium">
                        Prioritized by CKD stage severity
                    </p>
                </div>

                <Link :href="route('doctor.patients.create')">
                    <PrimaryButton
                        class="bg-indigo-600 hover:bg-indigo-700 shadow-xl shadow-indigo-100 px-6 py-3.5 flex items-center gap-2 rounded-2xl"
                    >
                        <div class="w-5 h-5" v-html="svgIcons.add"></div>
                        Add Patient
                    </PrimaryButton>
                </Link>
            </div>

            <!-- Statistics Summary -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div
                    class="bg-white rounded-xl p-4 shadow-sm border border-slate-200"
                >
                    <p class="text-xs text-slate-500 uppercase font-bold">
                        Total Patients
                    </p>
                    <p class="text-3xl font-black text-slate-800">
                        {{ patients.length }}
                    </p>
                </div>
                <div
                    class="bg-white rounded-xl p-4 shadow-sm border border-slate-200"
                >
                    <p class="text-xs text-slate-500 uppercase font-bold">
                        Critical (Stage 4-5)
                    </p>
                    <p class="text-3xl font-black text-red-600">
                        {{
                            groupedPatients.critical.length +
                            groupedPatients.severe.length
                        }}
                    </p>
                </div>
                <div
                    class="bg-white rounded-xl p-4 shadow-sm border border-slate-200"
                >
                    <p class="text-xs text-slate-500 uppercase font-bold">
                        Moderate (Stage 3)
                    </p>
                    <p class="text-3xl font-black text-orange-600">
                        {{
                            groupedPatients.high.length +
                            groupedPatients.moderate.length
                        }}
                    </p>
                </div>
                <div
                    class="bg-white rounded-xl p-4 shadow-sm border border-slate-200"
                >
                    <p class="text-xs text-slate-500 uppercase font-bold">
                        Need Assessment
                    </p>
                    <p class="text-3xl font-black text-slate-400">
                        {{ groupedPatients.noData.length }}
                    </p>
                </div>
            </div>

            <!-- No Patients State -->
            <div v-if="patients.length === 0" class="py-20 text-center">
                <div
                    class="inline-flex items-center justify-center w-24 h-24 bg-indigo-50 rounded-full mb-6"
                >
                    <div
                        class="w-10 h-10 text-indigo-200"
                        v-html="svgIcons.empty"
                    ></div>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">
                    Patient list is empty
                </h2>
                <p class="text-slate-500 mt-2">
                    Start by creating a new patient record.
                </p>
            </div>

            <!-- Patient Groups -->
            <div v-else class="space-y-8">
                <!-- Critical - Stage 5 -->
                <div
                    v-if="groupedPatients.critical.length > 0"
                    class="space-y-3"
                >
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-red-700 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-red-800"
                            v-html="getStageIcon('critical')"
                        ></div>
                        <h2 class="text-lg font-bold text-red-800">
                            Critical - Stage 5 (Kidney Failure)
                        </h2>
                        <span
                            class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full"
                            >{{
                                groupedPatients.critical.length
                            }}
                            patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.critical"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-md border-l-8 border-red-700 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-red-100 text-red-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('critical')"
                                        ></div>
                                        Critical Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Severe - Stage 4 -->
                <div v-if="groupedPatients.severe.length > 0" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-red-500 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-red-700"
                            v-html="getStageIcon('severe')"
                        ></div>
                        <h2 class="text-lg font-bold text-red-700">
                            Severe - Stage 4
                        </h2>
                        <span
                            class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full"
                            >{{ groupedPatients.severe.length }} patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.severe"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-md border-l-8 border-red-500 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-red-100 text-red-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('severe')"
                                        ></div>
                                        Severe Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- High Risk - Stage 3b -->
                <div v-if="groupedPatients.high.length > 0" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-orange-500 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-orange-700"
                            v-html="getStageIcon('high')"
                        ></div>
                        <h2 class="text-lg font-bold text-orange-700">
                            High Risk - Stage 3b
                        </h2>
                        <span
                            class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full"
                            >{{ groupedPatients.high.length }} patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.high"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-md border-l-8 border-orange-500 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-orange-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('high')"
                                        ></div>
                                        High Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Moderate Risk - Stage 3a -->
                <div
                    v-if="groupedPatients.moderate.length > 0"
                    class="space-y-3"
                >
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-yellow-500 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-yellow-700"
                            v-html="getStageIcon('moderate')"
                        ></div>
                        <h2 class="text-lg font-bold text-yellow-700">
                            Moderate Risk - Stage 3a
                        </h2>
                        <span
                            class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full"
                            >{{
                                groupedPatients.moderate.length
                            }}
                            patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.moderate"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-sm border-l-8 border-yellow-500 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-yellow-100 text-yellow-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-yellow-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('moderate')"
                                        ></div>
                                        Moderate Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mild Risk - Stage 2 -->
                <div v-if="groupedPatients.mild.length > 0" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-emerald-500 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-emerald-700"
                            v-html="getStageIcon('mild')"
                        ></div>
                        <h2 class="text-lg font-bold text-emerald-700">
                            Mild Risk - Stage 2
                        </h2>
                        <span
                            class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded-full"
                            >{{ groupedPatients.mild.length }} patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.mild"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-sm border-l-8 border-emerald-500 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('mild')"
                                        ></div>
                                        Mild Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Risk - Stage 1 -->
                <div v-if="groupedPatients.low.length > 0" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-green-500 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-green-700"
                            v-html="getStageIcon('low')"
                        ></div>
                        <h2 class="text-lg font-bold text-green-700">
                            Low Risk - Stage 1
                        </h2>
                        <span
                            class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full"
                            >{{ groupedPatients.low.length }} patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.low"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-sm border-l-8 border-green-500 hover:shadow-lg transition-all duration-300"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full"
                                            >
                                                eGFR:
                                                {{ patient.latestEgfr }} mL/min
                                            </span>
                                            <span class="text-xs text-slate-500"
                                                >Last check:
                                                {{
                                                    formatDate(
                                                        patient.latestRecordDate,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-green-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('low')"
                                        ></div>
                                        Low Risk
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        View Profile
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- No Data - Need Assessment (Bottom) -->
                <div v-if="groupedPatients.noData.length > 0" class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-6 bg-slate-400 rounded-full"></div>
                        <div
                            class="w-5 h-5 text-slate-600"
                            v-html="getStageIcon('noData')"
                        ></div>
                        <h2 class="text-lg font-bold text-slate-600">
                            Need Assessment - No eGFR Data
                        </h2>
                        <span
                            class="bg-slate-100 text-slate-700 text-xs px-2 py-1 rounded-full"
                            >{{ groupedPatients.noData.length }} patients</span
                        >
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="patient in groupedPatients.noData"
                            :key="patient.id"
                            class="bg-white rounded-2xl p-5 shadow-sm border-l-8 border-slate-400 hover:shadow-lg transition-all duration-300 opacity-75"
                        >
                            <div
                                class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                            >
                                <div class="flex items-center gap-4 flex-1">
                                    <div
                                        class="h-14 w-14 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-xl font-black"
                                    >
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div class="flex-1">
                                        <h3
                                            class="text-lg font-bold text-slate-900"
                                        >
                                            {{ patient.name }}
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center gap-2 mt-1"
                                        >
                                            <span
                                                class="text-xs font-mono text-slate-400"
                                                >ID: #{{ patient.id }}</span
                                            >
                                            <span
                                                class="w-1 h-1 bg-slate-300 rounded-full"
                                            ></span>
                                            <span
                                                class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full"
                                            >
                                                No eGFR recorded
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 w-full lg:w-auto"
                                >
                                    <div
                                        class="bg-slate-400 text-white px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1"
                                    >
                                        <div
                                            class="w-3 h-3"
                                            v-html="getStageIcon('noData')"
                                        ></div>
                                        Pending Assessment
                                    </div>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patient.profile1',
                                                patient.id,
                                            )
                                        "
                                        class="flex-1 lg:flex-none text-center px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors flex items-center gap-2"
                                    >
                                        <div
                                            class="w-4 h-4"
                                            v-html="svgIcons.view"
                                        ></div>
                                        Add Records
                                    </Link>
                                    <Link
                                        :href="
                                            route(
                                                'doctor.patients.edit',
                                                patient.id,
                                            )
                                        "
                                        class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 hover:text-indigo-600 transition-all"
                                    >
                                        <div
                                            class="w-5 h-5"
                                            v-html="svgIcons.edit"
                                        ></div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}
</style>
