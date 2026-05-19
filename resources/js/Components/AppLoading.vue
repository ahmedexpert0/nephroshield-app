<script setup>
/**
 * AppLoading.vue
 * ─────────────────────────────────────────────────────────────
 * Premium skeleton loading screen for NephroScan.
 * Emits `done` when the progress bar completes so the parent
 * can unmount this component and reveal the real page.
 *
 * Usage:
 *   <AppLoading v-if="loading" @done="loading = false" />
 */
import { ref, onMounted, onUnmounted } from 'vue';

const emit = defineEmits(['done']);

// ── Progress bar state ──────────────────────────────────────
const progress = ref(0);
let rafId = null;
let startTime = null;

/**
 * Simulates a realistic loading curve:
 *   0→60%  fast  (first 800 ms)
 *   60→90% slower (next 900 ms)
 *   90→100% instant on "done"
 */
function advanceProgress(timestamp) {
  if (!startTime) startTime = timestamp;
  const elapsed = timestamp - startTime;
  const DURATION = 1700; // ms to reach ~90%

  const t = Math.min(elapsed / DURATION, 1);
  // Ease-out curve
  const eased = 1 - Math.pow(1 - t, 3);
  progress.value = Math.min(90, eased * 90);

  if (progress.value < 90) {
    rafId = requestAnimationFrame(advanceProgress);
  }
}

onMounted(() => {
  // Start progress animation
  rafId = requestAnimationFrame(advanceProgress);

  // After the skeleton has shown for a natural duration, finish
  setTimeout(() => {
    cancelAnimationFrame(rafId);
    progress.value = 100;
    // Give the bar time to visually reach 100% before fading out
    setTimeout(() => emit('done'), 380);
  }, 2200);
});

onUnmounted(() => {
  cancelAnimationFrame(rafId);
});
</script>

<template>
  <!--
    Loading overlay — covers the entire viewport.
    Fades out via `v-if` + <Transition> in the parent.
  -->
  <div class="loading-root" aria-label="Loading NephroScan" role="status">

    <!-- ── Animated mesh background (GPU-only: transform) ── -->
    <div class="mesh-layer" aria-hidden="true">
      <span class="orb orb-1"></span>
      <span class="orb orb-2"></span>
      <span class="orb orb-3"></span>
    </div>

    <!-- ── Top progress bar ── -->
    <div class="progress-track" aria-hidden="true">
      <div
        class="progress-fill"
        :style="{ width: progress + '%' }"
      ></div>
    </div>

    <!-- ── Skeleton layout (mirrors real page) ── -->
    <div class="skel-wrap">

      <!-- Navbar skeleton -->
      <div class="skel-nav">
        <span class="skel skel-logo-icon"></span>
        <span class="skel skel-logo-text"></span>
        <div class="skel-nav-links">
          <span v-for="n in 4" :key="n" class="skel skel-nav-link"></span>
        </div>
        <span class="skel skel-nav-btn"></span>
      </div>

      <!-- Hero skeleton -->
      <div class="skel-hero">
        <span class="skel skel-badge"></span>
        <span class="skel skel-h1 skel-h1--wide"></span>
        <span class="skel skel-h1 skel-h1--mid"></span>
        <span class="skel skel-sub skel-sub--wide"></span>
        <span class="skel skel-sub skel-sub--mid"></span>
        <div class="skel-btns">
          <span class="skel skel-btn skel-btn--primary"></span>
          <span class="skel skel-btn skel-btn--secondary"></span>
        </div>

        <!-- Stats row -->
        <div class="skel-stats">
          <div v-for="n in 4" :key="n" class="skel-stat-card">
            <span class="skel skel-stat-num"></span>
            <span class="skel skel-stat-label"></span>
          </div>
        </div>
      </div>

      <!-- Section heading -->
      <div class="skel-section-head">
        <span class="skel skel-sec-title"></span>
        <span class="skel skel-sec-sub"></span>
      </div>

      <!-- Cards grid skeleton -->
      <div class="skel-cards">
        <div v-for="n in 3" :key="n" class="skel-card" :style="{ animationDelay: (n * 0.08) + 's' }">
          <span class="skel skel-card-icon"></span>
          <span class="skel skel-card-title"></span>
          <span class="skel skel-card-line"></span>
          <span class="skel skel-card-line skel-card-line--short"></span>
          <span class="skel skel-card-line skel-card-line--mid"></span>
        </div>
      </div>

      <!-- Blog images row -->
      <div class="skel-blogs">
        <div v-for="n in 3" :key="n" class="skel-blog-card" :style="{ animationDelay: (n * 0.1) + 's' }">
          <span class="skel skel-blog-img"></span>
          <div class="skel-blog-body">
            <span class="skel skel-blog-tag"></span>
            <span class="skel skel-blog-title"></span>
            <span class="skel skel-blog-line"></span>
            <span class="skel skel-blog-line skel-blog-line--short"></span>
          </div>
        </div>
      </div>

    </div>

    <!-- ── Logo pulse in center (optional brand moment) ── -->
    <div class="logo-pulse" aria-hidden="true">
      <div class="logo-ring logo-ring--outer"></div>
      <div class="logo-ring logo-ring--inner"></div>
      <div class="logo-core">
        <span class="logo-letter">N</span>
      </div>
    </div>

  </div>
</template>

<style scoped>
/* ────────────────────────────────────────────────
   Design tokens
──────────────────────────────────────────────── */
:root {
  --brand:       #1ca5d6;
  --brand-deep:  #0d8bc6;
  --accent:      #0ff0c8;
  --bg:          #090f1a;
}

/* ────────────────────────────────────────────────
   Root overlay
──────────────────────────────────────────────── */
.loading-root {
  position: fixed;
  inset: 0;
  z-index: 9000;
  background: #090f1a;
  overflow: hidden;
  font-family: 'DM Sans', sans-serif;
}

/* ────────────────────────────────────────────────
   Animated mesh background
   Pure CSS, GPU-only (transform)
──────────────────────────────────────────────── */
.mesh-layer {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(90px);
  will-change: transform;
}

.orb-1 {
  width: 500px; height: 500px;
  top: -160px; left: -120px;
  background: radial-gradient(circle, #1ca5d640, transparent 70%);
  animation: orbFloat1 14s ease-in-out infinite;
  opacity: 0.7;
}

.orb-2 {
  width: 420px; height: 420px;
  bottom: -80px; right: -80px;
  background: radial-gradient(circle, #0d948840, transparent 70%);
  animation: orbFloat2 17s ease-in-out infinite;
  opacity: 0.6;
}

.orb-3 {
  width: 260px; height: 260px;
  top: 45%; left: 55%;
  background: radial-gradient(circle, #0ff0c820, transparent 70%);
  animation: orbFloat3 10s ease-in-out infinite;
  opacity: 0.5;
}

@keyframes orbFloat1 {
  0%,100% { transform: translate(0, 0) scale(1); }
  50%      { transform: translate(55px, 70px) scale(1.08); }
}
@keyframes orbFloat2 {
  0%,100% { transform: translate(0, 0) scale(1); }
  50%      { transform: translate(-60px, -50px) scale(1.06); }
}
@keyframes orbFloat3 {
  0%,100% { transform: translate(0, 0); }
  50%      { transform: translate(-30px, 40px); }
}

/* Disable on mobile for performance */
@media (max-width: 640px) {
  .orb { display: none; }
}

/* ────────────────────────────────────────────────
   Progress bar
──────────────────────────────────────────────── */
.progress-track {
  position: absolute;
  top: 0; left: 0;
  width: 100%;
  height: 3px;
  z-index: 9999;
  background: rgba(255,255,255,0.04);
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #1ca5d6, #0ff0c8, #1ca5d6);
  background-size: 200% 100%;
  animation: shimmerBar 1.6s linear infinite;
  box-shadow: 0 0 12px #0ff0c880, 0 0 5px #1ca5d6;
  /* Width driven by JS via :style binding — smooth via CSS transition */
  transition: width 0.35s cubic-bezier(0.45, 0.05, 0.25, 1);
  will-change: width;
}

@keyframes shimmerBar {
  0%   { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* ────────────────────────────────────────────────
   Shimmer base — applied to all .skel elements
   GPU: animates background-position only
──────────────────────────────────────────────── */
.skel {
  display: block;
  border-radius: 6px;
  background: linear-gradient(
    90deg,
    rgba(255,255,255,0.04) 25%,
    rgba(255,255,255,0.10) 50%,
    rgba(255,255,255,0.04) 75%
  );
  background-size: 700px 100%;
  animation: shimmer 1.8s ease-in-out infinite;
  will-change: background-position;
}

@keyframes shimmer {
  0%   { background-position: -700px 0; }
  100% { background-position: 700px 0; }
}

/* Stagger shimmer so every card is offset */
.skel-card:nth-child(2) .skel,
.skel-blog-card:nth-child(2) .skel { animation-delay: 0.15s; }
.skel-card:nth-child(3) .skel,
.skel-blog-card:nth-child(3) .skel { animation-delay: 0.30s; }
.skel-stat-card:nth-child(2) .skel { animation-delay: 0.10s; }
.skel-stat-card:nth-child(3) .skel { animation-delay: 0.20s; }
.skel-stat-card:nth-child(4) .skel { animation-delay: 0.30s; }

/* ────────────────────────────────────────────────
   Skeleton wrapper / scroll
──────────────────────────────────────────────── */
.skel-wrap {
  position: relative;
  z-index: 1;
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 24px 80px;
  /* Fade in gently on mount */
  animation: skeletonFadeIn 0.5s ease forwards;
}

@keyframes skeletonFadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ────────────────────────────────────────────────
   Nav skeleton
──────────────────────────────────────────────── */
.skel-nav {
  height: 64px;
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 0 8px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
  margin-bottom: 52px;
}

.skel-logo-icon  { width: 40px; height: 40px; border-radius: 10px; flex-shrink: 0; }
.skel-logo-text  { width: 110px; height: 18px; }
.skel-nav-links  { display: flex; gap: 20px; margin-left: auto; }
.skel-nav-link   { width: 56px; height: 13px; border-radius: 4px; }
.skel-nav-btn    { width: 88px; height: 34px; border-radius: 10px; flex-shrink: 0; }

/* ────────────────────────────────────────────────
   Hero skeleton
──────────────────────────────────────────────── */
.skel-hero {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  margin-bottom: 56px;
}

.skel-badge       { width: 130px; height: 28px; border-radius: 100px; }
.skel-h1          { height: 48px; border-radius: 10px; }
.skel-h1--wide    { width: 68%; }
.skel-h1--mid     { width: 50%; }
.skel-sub         { height: 18px; border-radius: 5px; }
.skel-sub--wide   { width: 52%; }
.skel-sub--mid    { width: 38%; }

.skel-btns {
  display: flex;
  gap: 12px;
  margin-top: 10px;
}

.skel-btn         { height: 46px; border-radius: 12px; }
.skel-btn--primary   { width: 155px; }
.skel-btn--secondary { width: 125px; }

/* Stats */
.skel-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  width: 100%;
  max-width: 720px;
  margin-top: 14px;
}

.skel-stat-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.06);
  border-radius: 18px;
  padding: 22px 14px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

.skel-stat-num   { width: 60px; height: 30px; border-radius: 6px; }
.skel-stat-label { width: 72px; height: 13px; border-radius: 4px; }

/* ────────────────────────────────────────────────
   Section heading
──────────────────────────────────────────────── */
.skel-section-head {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  margin-bottom: 28px;
}

.skel-sec-title { width: 200px; height: 32px; border-radius: 8px; }
.skel-sec-sub   { width: 340px; height: 15px; border-radius: 4px; }

/* ────────────────────────────────────────────────
   Feature cards skeleton
──────────────────────────────────────────────── */
.skel-cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 48px;
}

.skel-card {
  background: rgba(255,255,255,0.025);
  border: 1px solid rgba(255,255,255,0.06);
  border-radius: 18px;
  padding: 28px 22px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.skel-card-icon  { width: 52px; height: 52px; border-radius: 12px; }
.skel-card-title { width: 75%; height: 20px; border-radius: 5px; }
.skel-card-line  { height: 13px; border-radius: 4px; width: 100%; }
.skel-card-line--short { width: 60%; }
.skel-card-line--mid   { width: 80%; }

/* ────────────────────────────────────────────────
   Blog cards skeleton
──────────────────────────────────────────────── */
.skel-blogs {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.skel-blog-card {
  background: rgba(255,255,255,0.025);
  border: 1px solid rgba(255,255,255,0.06);
  border-radius: 18px;
  overflow: hidden;
}

.skel-blog-img   { width: 100%; height: 160px; border-radius: 0; display: block; }
.skel-blog-body  { padding: 18px; display: flex; flex-direction: column; gap: 10px; }
.skel-blog-tag   { width: 70px; height: 13px; border-radius: 4px; }
.skel-blog-title { width: 90%; height: 20px; border-radius: 5px; }
.skel-blog-line  { height: 13px; border-radius: 4px; width: 100%; }
.skel-blog-line--short { width: 65%; }

/* ────────────────────────────────────────────────
   Logo pulse (center brand moment)
──────────────────────────────────────────────── */
.logo-pulse {
  position: absolute;
  bottom: 36px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10;
}

.logo-ring {
  position: absolute;
  border-radius: 50%;
  border: 2px solid #1ca5d6;
  animation: ringPulse 2s ease-in-out infinite;
}

.logo-ring--outer {
  width: 60px; height: 60px;
  opacity: 0.2;
  animation-delay: 0s;
}

.logo-ring--inner {
  width: 44px; height: 44px;
  opacity: 0.4;
  animation-delay: 0.3s;
}

.logo-core {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: linear-gradient(135deg, #1ca5d6, #0d8bc6);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 18px #1ca5d660;
  animation: coreGlow 2s ease-in-out infinite;
}

.logo-letter {
  font-family: 'Syne', sans-serif;
  font-weight: 800;
  font-size: 15px;
  color: white;
  letter-spacing: -0.5px;
}

@keyframes ringPulse {
  0%, 100% { transform: scale(1);    opacity: 0.2; }
  50%       { transform: scale(1.2); opacity: 0.05; }
}

@keyframes coreGlow {
  0%, 100% { box-shadow: 0 0 18px #1ca5d660; }
  50%       { box-shadow: 0 0 32px #1ca5d6aa, 0 0 50px #0ff0c830; }
}

/* ────────────────────────────────────────────────
   Responsive
──────────────────────────────────────────────── */
@media (max-width: 900px) {
  .skel-cards, .skel-blogs {
    grid-template-columns: repeat(2, 1fr);
  }
  .skel-stats {
    grid-template-columns: repeat(2, 1fr);
  }
  .skel-cards > *:last-child,
  .skel-blogs > *:last-child {
    display: none;
  }
}

@media (max-width: 560px) {
  .skel-cards, .skel-blogs {
    grid-template-columns: 1fr;
  }
  .skel-cards > *:not(:first-child),
  .skel-blogs > *:not(:first-child) {
    display: none;
  }
  .skel-stats {
    grid-template-columns: repeat(2, 1fr);
  }
  .skel-nav-links { display: none; }
  .skel-h1--wide  { width: 88%; }
  .skel-h1--mid   { width: 72%; }
  .skel-sub--wide { width: 80%; }
  .skel-sub--mid  { width: 60%; }
  .skel-sec-sub   { width: 90%; }
}

/* Respect reduced motion preference */
@media (prefers-reduced-motion: reduce) {
  .skel, .progress-fill, .orb, .logo-ring, .logo-core {
    animation: none !important;
  }
  .skel { background: rgba(255,255,255,0.06); }
}
</style>