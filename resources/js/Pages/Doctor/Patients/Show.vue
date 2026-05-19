<script setup>
defineProps({
    patient: Object,
});
</script>

<template>
    <div>
        <h1>Patient Details</h1>

        <p>Name: {{ patient.name }}</p>
        <p>Email: {{ patient.email }}</p>
    </div>
</template>