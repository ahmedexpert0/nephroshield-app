<!-- resources/js/Pages/Doctor/PatientsList.vue -->
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    patients: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl font-bold">My Patients</h2>
                            <Link :href="route('doctor.patients.create')" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                + Add New Patient
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="patient in patients.data" :key="patient.id">
                                        <td class="px-6 py-4 whitespace-nowrap">{{ patient.name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ patient.email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ patient.patient_profile?.age || 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ patient.patient_profile?.gender || 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <Link :href="`/doctor/patients/${patient.id}`" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                                View
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4" v-if="patients.links">
                            <div class="flex justify-between items-center">
                                <Link v-for="link in patients.links" :key="link.label" :href="link.url || '#'" 
                                      v-html="link.label"
                                      class="px-3 py-1 mx-1 rounded"
                                      :class="link.active ? 'bg-indigo-600 text-white' : 'bg-gray-200'"
                                      preserve-scroll>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>