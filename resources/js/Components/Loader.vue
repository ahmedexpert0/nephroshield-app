<template>
    <div class="loader-wrapper" v-show="visible">

        <!-- Progress bar -->
        <div class="progress-bar" :style="{ width: progress + '%' }"></div>

        <!-- Skeleton UI -->
        <div class="skeleton-container">

            <!-- Navbar -->
            <div class="skeleton navbar">
                <div class="logo shimmer"></div>
                <div class="links">
                    <div class="line shimmer"></div>
                    <div class="line shimmer"></div>
                    <div class="line shimmer"></div>
                </div>
            </div>

            <!-- Hero -->
            <div class="hero">
                <div class="title shimmer"></div>
                <div class="text shimmer"></div>
                <div class="button shimmer"></div>
            </div>

            <!-- Cards -->
            <div class="cards">
                <div class="card shimmer" v-for="i in 3" :key="i"></div>
            </div>

        </div>

        <!-- Logo animation -->
        <div class="loader-logo">N</div>

    </div>
</template>

<script setup>
import { ref } from 'vue';

const visible = ref(true);
const progress = ref(0);

defineExpose({ visible, progress });
</script>

<style scoped>
.loader-wrapper {
    position: fixed;
    inset: 0;
    background: #0f172a;
    z-index: 9999;
    display: flex;
    flex-direction: column;
}

/* Progress */
.progress-bar {
    height: 3px;
    background: linear-gradient(90deg, #1ca5d6, #0d9488);
    transition: width 0.3s ease;
}

/* Skeleton */
.skeleton-container {
    padding: 2rem;
}

.shimmer {
    background: linear-gradient(90deg,#1f2937 25%,#374151 50%,#1f2937 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
    border-radius: 8px;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.navbar {
    display: flex;
    justify-content: space-between;
}

.logo { width: 120px; height: 30px; }
.line { width: 60px; height: 10px; }

.hero .title { width: 60%; height: 40px; margin-top: 20px; }
.hero .text { width: 40%; height: 16px; margin-top: 10px; }
.hero .button { width: 140px; height: 40px; margin-top: 20px; }

.cards {
    display: flex;
    gap: 1rem;
    margin-top: 30px;
}

.card {
    flex: 1;
    height: 120px;
}

/* Logo animation */
.loader-logo {
    position: absolute;
    bottom: 30px;
    right: 30px;
    font-size: 24px;
    color: white;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%,100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}
</style>