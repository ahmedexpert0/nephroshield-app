<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Link, router, Head } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const handleLogout = () => {
    router.post(route("logout"));
};

const props = defineProps({
    records: Array,
});

function destroy(id) {
    if (
        confirm(
            "Are you sure you want to delete this clinical record? This action cannot be undone.",
        )
    ) {
        router.delete(route("clinical-records.destroy", id));
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <template #header>Clinical Records</template>
        <div>
            <Head title="Clinical Records" />

            <div class="max-w-7xl mx-auto">
                <div
                    class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4"
                >
                    <div>
                        <h1
                            class="text-3xl font-bold text-gray-900 tracking-tight"
                        >
                            AI Prediction
                        </h1>
                        <p class="text-gray-500 mt-1">
                            Manage and review patient diagnostic history.
                        </p>
                    </div>

                    <Link :href="route('clinical-records.create')">
                        <PrimaryButton
                            class="bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-100 px-6 py-3 flex items-center gap-2"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            AI Prdection
                        </PrimaryButton>
                    </Link>
                </div>

                <div
                    class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-indigo-700 text-white">
                                    <th
                                        class="px-6 py-4 text-sm font-semibold uppercase tracking-wider sticky left-0 bg-indigo-700 z-10"
                                    >
                                        Patient
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        Date
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        eGFR
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        Creatinine
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        Albumin
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        BP (S/D)
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider"
                                    >
                                        A1C %
                                    </th>
                                    <th
                                        class="px-4 py-4 text-sm font-semibold uppercase tracking-wider text-right"
                                    >
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr
                                    v-for="record in records"
                                    :key="record.id"
                                    class="hover:bg-indigo-50/30 transition-colors group"
                                >
                                    <td
                                        class="px-6 py-5 sticky left-0 bg-white group-hover:bg-indigo-50/30 z-10"
                                    >
                                        <div class="flex items-center">
                                            <div
                                                class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs mr-3"
                                            >
                                                {{ record.user.name.charAt(0) }}
                                            </div>
                                            <span
                                                class="font-bold text-gray-900"
                                                >{{ record.user.name }}</span
                                            >
                                        </div>
                                    </td>
                                    <td
                                        class="px-4 py-5 text-sm text-gray-600 whitespace-nowrap"
                                    >
                                        {{
                                            new Date(
                                                record.created_at,
                                            ).toLocaleDateString()
                                        }}
                                    </td>
                                    <td class="px-4 py-5">
                                        <span
                                            :class="
                                                record.egfr < 60
                                                    ? 'text-red-600 font-bold'
                                                    : 'text-gray-700'
                                            "
                                        >
                                            {{ record.egfr }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-5 text-gray-700">
                                        {{ record.creatinine }}
                                    </td>
                                    <td class="px-4 py-5 text-gray-700">
                                        {{ record.albumin }}
                                    </td>
                                    <td
                                        class="px-4 py-5 text-gray-700 whitespace-nowrap"
                                    >
                                        {{ record.systolic_bp }}/{{
                                            record.diastolic_bp
                                        }}
                                    </td>
                                    <td class="px-4 py-5 text-gray-700">
                                        {{ record.glycohemoglobin }}%
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div
                                            class="flex justify-end items-center space-x-3"
                                        >
                                            <Link
                                                :href="
                                                    route(
                                                        'clinical-records.edit',
                                                        record.id,
                                                    )
                                                "
                                                class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-colors"
                                                title="Edit Record"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                                    />
                                                </svg>
                                            </Link>
                                            <button
                                                @click="destroy(record.id)"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Delete Record"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                    />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="records.length === 0">
                                    <td
                                        colspan="8"
                                        class="px-6 py-20 text-center text-gray-400"
                                    >
                                        <div class="flex flex-col items-center">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-12 w-12 mb-4 opacity-20"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                />
                                            </svg>
                                            <p>
                                                No records found. Start by
                                                adding a new clinical entry.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Smooth scrollbar for the table */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}
.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
