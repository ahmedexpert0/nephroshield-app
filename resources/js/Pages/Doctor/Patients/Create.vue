<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
});
</script>

<template>
    <div>
        <h1>Create Patient</h1>

        <form @submit.prevent="form.post(route('doctor.patients.store'))">
            <input v-model="form.name" placeholder="Name" />
            <input v-model="form.email" placeholder="Email" />

            <button type="submit">Save</button>
        </form>
    </div>
</template>