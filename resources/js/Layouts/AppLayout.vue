<template>
    <div>

        <!-- Loader -->
        <Loader ref="loaderRef" v-show="loading" />

        <!-- Page -->
        <div :class="['page-content', { 'loaded': !loading }]">
            <slot />
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import Loader from '@/Components/Loader.vue';
import { usePageLoader } from '@/composables/usePageLoader';

const loaderRef = ref(null);
const { progress, loading, start, finish } = usePageLoader();

onMounted(() => {

    router.on('start', () => {
        start();
        loaderRef.value.progress = progress.value;
    });

    router.on('progress', (event) => {
        if (event.detail.progress) {
            progress.value = event.detail.progress.percentage;
        }
    });

    router.on('finish', () => {
        finish();
    });

});
</script>

<style>
.page-content {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}

.page-content.loaded {
    opacity: 1;
    transform: translateY(0);
}
</style>