<template>
  <div class="loading-root">

    <!-- Scrolling background tiles -->
    <div class="scroll-bg">
      <div
        v-for="row in 6"
        :key="row"
        class="scroll-row"
        :class="row % 2 === 0 ? 'scroll-right' : 'scroll-left'"
      >
        <div
          v-for="n in 24"
          :key="n"
          class="tile"
          v-html="icons[(row * 12 + n) % icons.length]"
        />
      </div>
    </div>

    <!-- Gradient + decorative overlays -->
    <div class="gradient-overlay" />
    <div class="diag-bars" />

    <!-- Main content -->
    <div class="content">

      <!-- Brand -->
      <div class="brand">
        <div class="brand-icon">
          <svg width="30" height="30" viewBox="0 0 34 34" fill="none">
            <path
              d="M25.5 10.5L21 15l-1.5-1.5 4.5-4.5-1.5-1.5-2 2-1-1 2-2-1.5-1.5C18.7 6.2 16 7.5 16 10.5c0 .9.3 1.8.8 2.5L9 21l2 3 3-2 7.7-7.8c.7.5 1.6.8 2.5.8 3 0 4.3-2.7 4-4.5l-2.7 2.7-1-1 2-2-1.5-1.5-.5.5Z"
              fill="#C8102E"
            />
          </svg>
        </div>
        <div class="brand-name">Auto<span>Parts</span></div>
      </div>

      <p class="tagline">Connecting Clients &amp; Stores</p>

      <!-- Progress bar -->
      <div class="progress-wrap">
        <div class="progress-label">
          <span>Loading</span>
          <span>{{ progress }}%</span>
        </div>
        <div class="progress-track">
          <div class="progress-bar" :style="{ width: progress + '%' }" />
        </div>
      </div>

      <!-- Gear spinner -->
      <div class="gear-wrap">
        <svg class="gear-svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
          <path
            fill-rule="evenodd" clip-rule="evenodd"
            d="M21 14a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm-9.5 7a9.5 9.5 0 1 1 19 0 9.5 9.5 0 0 1-19 0Z"
            fill="rgba(255,255,255,0.6)"
          />
          <path
            d="M19.5 2h3l.5 3.5a12 12 0 0 1 3.2 1.3l3-2 2.1 2.1-2 3A12 12 0 0 1 30.5 13l3.5.5v3l-3.5.5a12 12 0 0 1-1.3 3.2l2 3-2.1 2.1-3-2a12 12 0 0 1-3.2 1.3L22.5 29h-3l-.5-3.5a12 12 0 0 1-3.2-1.3l-3 2-2.1-2.1 2-3A12 12 0 0 1 11.5 18L8 17.5v-3l3.5-.5a12 12 0 0 1 1.3-3.2l-2-3 2.1-2.1 3 2a12 12 0 0 1 3.2-1.3L19.5 2Z"
            fill="rgba(255,255,255,0.28)"
          />
          <circle cx="21" cy="21" r="3.5" fill="white" opacity="0.7" />
        </svg>
      </div>

      <p class="status-text">{{ statusText }}</p>
    </div>

    <!-- Corner badge -->
    <div class="corner-badge">v2.0</div>

    <!-- Bottom links -->
    <div class="bottom-links">
      <Link href="/">Home</Link>
      <Link href="/stores">Stores</Link>
      <Link href="/parts">Parts</Link>
      <Link href="/support">Support</Link>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'

// ── Part icon SVGs ──────────────────────────────────────────────
const icons = [
  `<svg viewBox="0 0 64 64" fill="white"><rect x="8" y="20" width="48" height="24" rx="3" fill="none" stroke="white" stroke-width="2"/><rect x="16" y="28" width="10" height="8" rx="1" fill="white" opacity=".4"/><rect x="30" y="28" width="10" height="8" rx="1" fill="white" opacity=".4"/><rect x="20" y="14" width="6" height="8" rx="1" fill="white" opacity=".6"/><rect x="38" y="14" width="6" height="8" rx="1" fill="white" opacity=".6"/><rect x="4" y="26" width="6" height="12" rx="2" fill="white" opacity=".5"/><rect x="54" y="26" width="6" height="12" rx="2" fill="white" opacity=".5"/></svg>`,
  `<svg viewBox="0 0 64 64" fill="white"><circle cx="32" cy="32" r="24" fill="none" stroke="white" stroke-width="3"/><circle cx="32" cy="32" r="14" fill="none" stroke="white" stroke-width="2" opacity=".4"/><circle cx="32" cy="32" r="6" fill="white" opacity=".6"/></svg>`,
  `<svg viewBox="0 0 64 64" fill="white"><circle cx="32" cy="32" r="22" fill="none" stroke="white" stroke-width="2.5"/><circle cx="32" cy="32" r="10" fill="none" stroke="white" stroke-width="2" opacity=".5"/><rect x="28" y="10" width="8" height="18" rx="3" fill="white" opacity=".6"/><rect x="28" y="36" width="8" height="18" rx="3" fill="white" opacity=".6"/><rect x="10" y="28" width="18" height="8" rx="3" fill="white" opacity=".6"/><rect x="36" y="28" width="18" height="8" rx="3" fill="white" opacity=".6"/></svg>`,
  `<svg viewBox="0 0 64 64" fill="white"><path d="M48 10c-4 0-7 3-7 7 0 1 .2 2 .5 3L16 45c-1-.3-2-.5-3-.5C9 44.5 6 47.5 6 51.5S9 58.5 13 58.5c3.5 0 6.3-2.3 7-5.5h.1l26-26c1 .3 2 .5 3 .5 4 0 7-3 7-7s-3-7-7-7Z" fill="white" opacity=".7"/></svg>`,
  `<svg viewBox="0 0 64 64" fill="white"><rect x="26" y="6" width="12" height="28" rx="4" fill="white" opacity=".6"/><polygon points="32,34 20,52 30,44 26,58 44,36 34,44" fill="white" opacity=".8"/></svg>`,
  `<svg viewBox="0 0 64 64" fill="white"><rect x="10" y="10" width="44" height="8" rx="2" fill="white" opacity=".7"/><rect x="16" y="22" width="32" height="6" rx="2" fill="white" opacity=".5"/><rect x="22" y="32" width="20" height="6" rx="2" fill="white" opacity=".4"/><rect x="28" y="42" width="8" height="12" rx="2" fill="white" opacity=".6"/></svg>`,
]

// ── Reactive state ──────────────────────────────────────────────
const progress   = ref(0)
const statusText = ref('Initializing system…')
const timers     = []

const steps = [
  { to: 18,  label: 'Connecting to database…', ms: 300  },
  { to: 38,  label: 'Loading store catalogue…', ms: 900  },
  { to: 60,  label: 'Fetching part inventory…', ms: 1600 },
  { to: 78,  label: 'Verifying user session…',  ms: 2300 },
  { to: 92,  label: 'Preparing dashboard…',     ms: 3000 },
  { to: 100, label: 'Ready!',                   ms: 3700 },
]

onMounted(() => {
  steps.forEach(({ to, label, ms }) => {
    timers.push(setTimeout(() => {
      progress.value   = to
      statusText.value = label
    }, ms))
  })

  // Redirect after loading — change '/home' to your actual route
  timers.push(setTimeout(() => {
    router.visit('/home')
  }, 4400))
})

onUnmounted(() => {
  timers.forEach(clearTimeout)
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600;700&display=swap');

.loading-root {
  position: fixed;
  inset: 0;
  background: #0a0a0a;
  overflow: hidden;
  font-family: 'Barlow', sans-serif;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* ── Scrolling background ── */
.scroll-bg {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  opacity: 0.18;
  pointer-events: none;
}

.scroll-row {
  display: flex;
  flex-shrink: 0;
  width: max-content;
}

.scroll-left  { animation: scrollLeft  28s linear infinite; }
.scroll-right { animation: scrollRight 32s linear infinite; }

@keyframes scrollLeft  { from { transform: translateX(0);    } to { transform: translateX(-50%); } }
@keyframes scrollRight { from { transform: translateX(-50%); } to { transform: translateX(0);    } }

.tile {
  width: 200px;
  height: 120px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #111;
  border: 1px solid #1a1a1a;
}

.tile :deep(svg) {
  width: 64px;
  height: 64px;
  opacity: 0.5;
}

/* ── Gradient overlay ── */
.gradient-overlay {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 50% 50%,
      rgba(200, 16, 46, 0.88) 0%,
      rgba(233, 30, 140, 0.62) 45%,
      rgba(255, 110, 180, 0.22) 75%,
      transparent 100%),
    linear-gradient(135deg,
      rgba(139, 0, 0, 0.92) 0%,
      rgba(200, 16, 46, 0.72) 30%,
      rgba(233, 30, 140, 0.72) 70%,
      rgba(255, 110, 180, 0.5) 100%);
}

/* ── Diagonal accent bars ── */
.diag-bars {
  position: absolute;
  inset: 0;
  overflow: hidden;
  pointer-events: none;
}
.diag-bars::before,
.diag-bars::after {
  content: '';
  position: absolute;
  width: 3px;
  height: 200%;
  top: -50%;
  background: rgba(255, 255, 255, 0.07);
  transform: rotate(25deg);
}
.diag-bars::before { left: 20%; }
.diag-bars::after  { left: 75%; }

/* ── Main content ── */
.content {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  z-index: 10;
}

/* Brand */
.brand {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 8px;
  animation: fadeDown 0.8s ease both;
}

.brand-icon {
  width: 50px;
  height: 50px;
  background: white;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.brand-name {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(3rem, 8vw, 5rem);
  letter-spacing: 0.06em;
  color: #fff;
  line-height: 1;
  text-shadow: 0 4px 24px rgba(0, 0, 0, 0.4);
}

.brand-name span {
  color: rgba(255, 255, 255, 0.45);
}

/* Tagline */
.tagline {
  font-size: clamp(0.7rem, 2vw, 0.9rem);
  letter-spacing: 0.3em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.55);
  margin-bottom: 48px;
  animation: fadeDown 0.8s 0.2s ease both;
}

/* Progress */
.progress-wrap {
  width: min(400px, 80vw);
  animation: fadeUp 0.8s 0.4s ease both;
}

.progress-label {
  display: flex;
  justify-content: space-between;
  font-size: 0.72rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.45);
  margin-bottom: 8px;
}

.progress-track {
  width: 100%;
  height: 3px;
  background: rgba(255, 255, 255, 0.14);
  border-radius: 2px;
  overflow: hidden;
}

.progress-bar {
  height: 100%;
  background: linear-gradient(90deg, #fff 0%, rgba(255, 200, 220, 0.9) 100%);
  border-radius: 2px;
  transition: width 0.5s ease;
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.55);
}

/* Gear */
.gear-wrap {
  margin-top: 40px;
  animation: fadeUp 0.8s 0.6s ease both;
}

.gear-svg {
  animation: spin 3s linear infinite;
}

@keyframes spin { to { transform: rotate(360deg); } }

/* Status */
.status-text {
  margin-top: 16px;
  font-size: 0.78rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.38);
  animation: fadeUp 0.8s 0.8s ease both;
  min-height: 1.2em;
}

/* Corner badge */
.corner-badge {
  position: absolute;
  top: 24px;
  right: 28px;
  font-size: 0.68rem;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.28);
  z-index: 10;
}

/* Bottom links */
.bottom-links {
  position: absolute;
  bottom: 24px;
  display: flex;
  gap: 28px;
  z-index: 10;
}

.bottom-links a {
  font-size: 0.7rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.28);
  text-decoration: none;
  transition: color 0.2s;
}

.bottom-links a:hover {
  color: rgba(255, 255, 255, 0.7);
}

/* Animations */
@keyframes fadeDown {
  from { opacity: 0; transform: translateY(-16px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}
</style>