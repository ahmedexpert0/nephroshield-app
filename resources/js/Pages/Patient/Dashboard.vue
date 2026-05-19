<script setup>
import { Link, router, useForm, usePage } from "@inertiajs/vue3";
import { ref, computed } from "vue";

const page = usePage();

const props = defineProps({
    latest:         Object,
    previous:       Object,
    ckdStage:       { type: String,  default: "Not staged" },
    comorbidities:  { type: Array,   default: () => [] },
    medicationsCount: { type: Number, default: 0 },
    timeline:       { type: Array,   default: () => [] },
    ckdExplainer:   { type: Object,  default: null },
    doctor:         { type: Object,  default: null }, // { name, specialty, city }
});

/* ─── Symptom form (same backend, new UI) ─────────────────────── */
const symptomForm = useForm({
    fatigue:             false,
    swelling:            false,
    nausea:              false,
    low_urine:           false,
    shortness_of_breath: false,
    severity:            5,
    notes:               "",
});

const selectedMood = ref(null);
const showSuccess  = ref(false);
const sidebarOpen  = ref(false);

/* Mood → severity mapping */
const moods = [
    { key: "great", label: "Great", severity: 1 },
    { key: "good",  label: "Good",  severity: 3 },
    { key: "okay",  label: "Okay",  severity: 5 },
    { key: "poor",  label: "Poor",  severity: 7 },
    { key: "bad",   label: "Bad",   severity: 9 },
];

const selectMood = (mood) => {
    selectedMood.value = mood.key;
    symptomForm.severity = mood.severity;
    symptomForm.fatigue  = mood.key === "poor" || mood.key === "bad";
};

const submitSymptoms = () => {
    symptomForm.post(route("symptoms.store"), {
        preserveScroll: true,
        onSuccess: () => {
            symptomForm.reset();
            selectedMood.value = null;
            showSuccess.value  = true;
            setTimeout(() => (showSuccess.value = false), 3000);
        },
    });
};

const logout = () => router.post(route("logout"));

const patientName    = computed(() => page.props.auth?.user?.name ?? "Patient");
const patientInitial = computed(() => patientName.value.charAt(0).toUpperCase());

const formatDate = (d) => {
    if (!d) return "Not yet recorded";
    return new Date(d).toLocaleDateString("en-GB", {
        day: "numeric", month: "short", year: "numeric",
    });
};

/* ─── Stage theming ───────────────────────────────────────────── */
const stageTheme = computed(() => {
    const map = {
        "Stage 1":  { color: "#10b981", light: "#ECFDF5", riskIdx: 0 },
        "Stage 2":  { color: "#84cc16", light: "#F7FEE7", riskIdx: 0 },
        "Stage 3a": { color: "#f59e0b", light: "#FFFBEB", riskIdx: 1 },
        "Stage 3b": { color: "#f59e0b", light: "#FFFBEB", riskIdx: 1 },
        "Stage 4":  { color: "#ef4444", light: "#FEF2F2", riskIdx: 2 },
        "Stage 5":  { color: "#dc2626", light: "#FEF2F2", riskIdx: 3 },
    };
    return map[props.ckdStage] ?? { color: "#0D9488", light: "#F0FDFA", riskIdx: -1 };
});

const stageNumber = computed(() => {
    const m = { "Stage 1": 1, "Stage 2": 2, "Stage 3a": 3, "Stage 3b": 3, "Stage 4": 4, "Stage 5": 5 };
    return m[props.ckdStage] ?? 0;
});

const stageDesc = computed(() => {
    const d = {
        "Stage 1":  "Your kidneys are working well. Keep up with regular check-ups.",
        "Stage 2":  "Minor kidney damage. Follow your doctor's advice.",
        "Stage 3a": "Your kidneys need attention. Reduce salt and monitor blood pressure.",
        "Stage 3b": "Moderate damage. Close monitoring is important.",
        "Stage 4":  "Severe damage. Strict treatment is required.",
        "Stage 5":  "Kidney failure stage. Consult your doctor immediately.",
    };
    return d[props.ckdStage] ?? "Your doctor will complete your assessment soon.";
});

const riskLevels = [
    { label: "Low",      color: "#10b981" },
    { label: "Moderate", color: "#f59e0b" },
    { label: "High",     color: "#ef4444" },
    { label: "Critical", color: "#dc2626" },
];

/* ─── Sidebar nav ─────────────────────────────────────────────── */
const navLinks = [
    {
        label: "My Health", routeName: "patient.dashboard",
        svg: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`,
    },
    {
        label: "Reports", routeName: "patient.health-portal",
        svg: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19v-6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2zm0 0V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v10m-6 0a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2m0 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z"/></svg>`,
    },
    {
        label: "Daily Log", routeName: "patient.meds.daily",
        svg: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="13" y2="15"/></svg>`,
    },
];
</script>

<template>
    <div class="pd-shell">

        <!-- ══════════════════════════════════════════════
             MOBILE OVERLAY
        ══════════════════════════════════════════════ -->
        <div
            v-if="sidebarOpen"
            class="pd-overlay"
            @click="sidebarOpen = false"
        ></div>

        <!-- ══════════════════════════════════════════════
             SIDEBAR
        ══════════════════════════════════════════════ -->
        <aside class="pd-sidebar" :class="{ 'pd-sidebar--open': sidebarOpen }">

            <!-- Logo -->
            <div class="pd-sb-logo">
                <img src="/images/logo_silver.png" alt="NephroShield" class="pd-sb-logo-img" />
<span class="pd-sb-logo-name">NephroShield</span>

            </div>

            <!-- Nav links -->
            <nav class="pd-sb-nav">
                <Link
                    v-for="link in navLinks"
                    :key="link.routeName"
                    :href="route(link.routeName)"
                    class="pd-sb-link"
                    :class="{ 'pd-sb-link--active': route().current(link.routeName) }"
                    @click="sidebarOpen = false"
                >
                    <span class="pd-sb-link-icon" v-html="link.svg"></span>
                    {{ link.label }}
                </Link>

                <!-- Symptoms scroll anchor -->
                <a
                    href="#symptoms"
                    class="pd-sb-link"
                    @click.prevent="document.getElementById('symptoms')?.scrollIntoView({ behavior: 'smooth' }); sidebarOpen = false"
                >
                    <span class="pd-sb-link-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                    </span>
                    Symptoms
                </a>
            </nav>

            <!-- Bottom user section -->
            <div class="pd-sb-bottom">
                <div class="pd-sb-user">
                    <div class="pd-sb-avatar" :style="{ background: stageTheme.color }">
                        {{ patientInitial }}
                    </div>
                    <div class="pd-sb-user-info">
                        <span class="pd-sb-user-name">{{ patientName }}</span>
                        <span class="pd-sb-user-role">Patient</span>
                    </div>
                </div>
                <button class="pd-sb-logout" @click="logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- ══════════════════════════════════════════════
             MAIN CONTENT
        ══════════════════════════════════════════════ -->
        <main class="pd-main">

            <!-- Mobile topbar -->
            <div class="pd-topbar">
                <button class="pd-hamburger" @click="sidebarOpen = !sidebarOpen">
                    <span></span><span></span><span></span>
                </button>
                <span class="pd-topbar-title">NephroShield</span>
                <div class="pd-topbar-avatar" :style="{ background: stageTheme.color }">
                    {{ patientInitial }}
                </div>
            </div>

            <!-- Welcome -->
            <div class="pd-welcome">
                <div>
                    <h1 class="pd-welcome-title">Welcome back, {{ patientName.split(" ")[0] }}</h1>
                    <p class="pd-welcome-sub">Here is your kidney health summary today</p>
                </div>
                <span class="pd-welcome-date">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    Last check: {{ formatDate(latest?.recorded_at) }}
                </span>
            </div>

            <!-- ── My Status card ────────────────────────────── -->
            <div class="pd-card">
                <div class="pd-card-head">
                    <div class="pd-card-head-icon" :style="{ background: stageTheme.light, color: stageTheme.color }">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="pd-section-label">MY STATUS</p>
                        <h2 class="pd-card-title">{{ props.ckdStage || "Not staged" }}</h2>
                    </div>
                    <span class="pd-risk-badge" :style="{ background: stageTheme.light, color: stageTheme.color }">
                        {{ riskLevels[stageTheme.riskIdx]?.label ?? "Unknown" }} Risk
                    </span>
                </div>

                <p class="pd-status-desc">{{ stageDesc }}</p>

                <!-- Risk level bar -->
                <div class="pd-risk-bar-wrap">
                    <p class="pd-bar-label">RISK LEVEL</p>
                    <div class="pd-risk-bar">
                        <div
                            v-for="(r, i) in riskLevels"
                            :key="r.label"
                            class="pd-risk-seg"
                            :style="{
                                background: i === stageTheme.riskIdx ? r.color : '#e2e8f0',
                                flex: i === stageTheme.riskIdx ? '1.4' : '1',
                            }"
                        >
                            <span class="pd-risk-seg-label" :style="{ color: i === stageTheme.riskIdx ? r.color : '#94a3b8' }">
                                {{ r.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stage progression dots -->
                <div class="pd-stage-dots-wrap">
                    <p class="pd-bar-label">DISEASE PROGRESSION</p>
                    <div class="pd-stage-track">
                        <div class="pd-stage-line">
                            <div
                                class="pd-stage-line-fill"
                                :style="{
                                    width: stageNumber > 0 ? `${((stageNumber - 1) / 4) * 100}%` : '0%',
                                    background: stageTheme.color
                                }"
                            ></div>
                        </div>
                        <div
                            v-for="n in 5"
                            :key="n"
                            class="pd-stage-dot"
                            :style="{
                                background: n <= stageNumber ? stageTheme.color : '#e2e8f0',
                                border: n === stageNumber ? `3px solid ${stageTheme.color}` : '3px solid #e2e8f0',
                                boxShadow: n === stageNumber ? `0 0 0 4px ${stageTheme.color}22` : 'none',
                            }"
                        >
                        </div>
                        <span class="pd-stage-label-right">{{ stageNumber > 0 ? `Stage ${stageNumber} of 5` : 'Not staged' }}</span>
                    </div>
                </div>
            </div>

            <!-- ── Doctor + Medications row ──────────────────── -->
            <div class="pd-two-col">

                <!-- My Doctor -->
                <div class="pd-card">
                    <div class="pd-card-head">
                        <div class="pd-card-head-icon" :style="{ background: '#EFF6FF', color: '#3b82f6' }">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <p class="pd-section-label">MY DOCTOR</p>
                    </div>

                    <div v-if="doctor" class="pd-doctor-info">
                        <p class="pd-doctor-name">Dr. {{ doctor.name }}</p>
                        <p v-if="doctor.specialty" class="pd-doctor-meta">{{ doctor.specialty }}</p>
                        <p v-if="doctor.city" class="pd-doctor-meta">{{ doctor.city }}</p>
                    </div>
                    <p v-else class="pd-empty-msg">Your doctor will appear here once assigned.</p>
                </div>

                <!-- My Medications Today -->
                <div class="pd-card">
                    <div class="pd-card-head">
                        <div class="pd-card-head-icon" :style="{ background: stageTheme.light, color: stageTheme.color }">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zm0 4.5c0 2.278-3.694 4.125-8.25 4.125S3.75 13.153 3.75 10.875m16.5 4.5c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/>
                            </svg>
                        </div>
                        <p class="pd-section-label">MY MEDICATIONS TODAY</p>
                    </div>

                    <div v-if="medicationsCount > 0" class="pd-meds-info">
                        <p class="pd-meds-count" :style="{ color: stageTheme.color }">{{ medicationsCount }}</p>
                        <p class="pd-meds-label">medication{{ medicationsCount !== 1 ? 's' : '' }} assigned</p>
                        <Link :href="route('patient.meds.daily')" class="pd-meds-link" :style="{ color: stageTheme.color }">
                            View & log today's doses →
                        </Link>
                    </div>
                    <p v-else class="pd-empty-msg">Your doctor hasn't added any medications yet.</p>
                </div>
            </div>

            <!-- ── Log My Symptoms ───────────────────────────── -->
            <div class="pd-card" id="symptoms">
                <div class="pd-card-head">
                    <div class="pd-card-head-icon" :style="{ background: stageTheme.light, color: stageTheme.color }">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2a7 7 0 0 1 0 14M12 16v6M8 21h8"/>
                        </svg>
                    </div>
                    <div>
                        <p class="pd-section-label">DAILY CHECK-IN</p>
                        <h2 class="pd-card-title">Log My Symptoms</h2>
                    </div>
                </div>

                <!-- Success toast -->
                <div v-if="showSuccess" class="pd-toast">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    Symptoms sent to your doctor successfully.
                </div>

                <div class="pd-form">

                    <!-- Mood selector -->
                    <div>
                        <p class="pd-form-label">How do you feel today?</p>
                        <div class="pd-moods">
                            <button
                                v-for="mood in moods"
                                :key="mood.key"
                                type="button"
                                class="pd-mood"
                                :class="{ 'pd-mood--active': selectedMood === mood.key }"
                                :style="selectedMood === mood.key
                                    ? { borderColor: stageTheme.color, background: stageTheme.light }
                                    : {}"
                                @click="selectMood(mood)"
                            >
                                <!-- Face SVG -->
                                <svg class="pd-mood-face" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <circle cx="9" cy="9.5" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="15" cy="9.5" r="1" fill="currentColor" stroke="none"/>
                                    <!-- Mouth changes per mood -->
                                    <path v-if="mood.key === 'great'" d="M7.5 13.5 Q12 18 16.5 13.5"/>
                                    <path v-else-if="mood.key === 'good'" d="M8.5 14 Q12 17 15.5 14"/>
                                    <line v-else-if="mood.key === 'okay'" x1="8.5" y1="15" x2="15.5" y2="15"/>
                                    <path v-else-if="mood.key === 'poor'" d="M8.5 15.5 Q12 12.5 15.5 15.5"/>
                                    <path v-else-if="mood.key === 'bad'"  d="M7.5 16.5 Q12 13 16.5 16.5"/>
                                </svg>
                                <span class="pd-mood-label"
                                      :style="selectedMood === mood.key ? { color: stageTheme.color, fontWeight: '700' } : {}">
                                    {{ mood.label }}
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Symptom toggles -->
                    <div>
                        <p class="pd-form-label">Any of these today?</p>
                        <div class="pd-toggles">

                            <label class="pd-toggle-row">
                                <div class="pd-toggle-info">
                                    <span class="pd-toggle-name">Swelling</span>
                                    <span class="pd-toggle-desc">Hands, feet, or face</span>
                                </div>
                                <div class="pd-toggle-wrap">
                                    <input type="checkbox" v-model="symptomForm.swelling" class="pd-toggle-input"/>
                                    <div class="pd-toggle-slider" :style="symptomForm.swelling ? { background: stageTheme.color } : {}"></div>
                                </div>
                            </label>

                            <label class="pd-toggle-row">
                                <div class="pd-toggle-info">
                                    <span class="pd-toggle-name">Shortness of Breath</span>
                                    <span class="pd-toggle-desc">Difficulty breathing</span>
                                </div>
                                <div class="pd-toggle-wrap">
                                    <input type="checkbox" v-model="symptomForm.shortness_of_breath" class="pd-toggle-input"/>
                                    <div class="pd-toggle-slider" :style="symptomForm.shortness_of_breath ? { background: stageTheme.color } : {}"></div>
                                </div>
                            </label>

                            <label class="pd-toggle-row">
                                <div class="pd-toggle-info">
                                    <span class="pd-toggle-name">Nausea</span>
                                    <span class="pd-toggle-desc">Feeling sick or dizzy</span>
                                </div>
                                <div class="pd-toggle-wrap">
                                    <input type="checkbox" v-model="symptomForm.nausea" class="pd-toggle-input"/>
                                    <div class="pd-toggle-slider" :style="symptomForm.nausea ? { background: stageTheme.color } : {}"></div>
                                </div>
                            </label>

                            <label class="pd-toggle-row">
                                <div class="pd-toggle-info">
                                    <span class="pd-toggle-name">Less Urine</span>
                                    <span class="pd-toggle-desc">Noticeably less than usual</span>
                                </div>
                                <div class="pd-toggle-wrap">
                                    <input type="checkbox" v-model="symptomForm.low_urine" class="pd-toggle-input"/>
                                    <div class="pd-toggle-slider" :style="symptomForm.low_urine ? { background: stageTheme.color } : {}"></div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="pd-form-label">Anything else to tell your doctor? <span class="pd-optional">(optional)</span></label>
                        <textarea
                            v-model="symptomForm.notes"
                            rows="3"
                            class="pd-textarea"
                            placeholder="Describe how you've been feeling..."
                            :style="{ '--fc': stageTheme.color }"
                        ></textarea>
                    </div>

                    <!-- Submit -->
                    <button
                        type="button"
                        :disabled="symptomForm.processing"
                        class="pd-submit"
                        :style="{ background: stageTheme.color }"
                        @click="submitSymptoms"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        {{ symptomForm.processing ? "Sending..." : "Send to my doctor" }}
                    </button>

                </div>
            </div>

            <!-- ── Footer CTA ─────────────────────────────────── -->
            <div class="pd-footer-cta">
                <Link :href="route('patient.health-portal')" class="pd-cta-btn" :style="{ background: stageTheme.color }">
                    View My Full Health Report
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </Link>
            </div>

        </main>
    </div>
</template>

<style scoped>
/* ── Base shell ───────────────────────────────────────────── */
.pd-shell {
    display: flex;
    min-height: 100vh;
    width: 100%;
    background: #f8fafc;
    font-family: "Plus Jakarta Sans", system-ui, sans-serif;
    color: #0f172a;
    position: relative;
}

/* ── Sidebar ──────────────────────────────────────────────── */
.pd-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    height: 100vh;
    width: 240px;
    background: #0f172a;
    display: flex;
    flex-direction: column;
    z-index: 60;
    overflow-y: auto;
    transition: transform 0.3s ease;
}

@media (max-width: 768px) {
    .pd-sidebar { transform: translateX(-100%); }
    .pd-sidebar--open { transform: translateX(0); }
}

.pd-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.45);
    z-index: 59;
    display: none;
}
@media (max-width: 768px) { .pd-overlay { display: block; } }

/* Sidebar logo */
.pd-sb-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 1.5rem 1.25rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,.07);
}
.pd-sb-logo-icon {
    width: 32px; height: 32px;
    background: #0d9488;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.pd-sb-logo-icon svg { width: 16px; height: 16px; }
.pd-sb-logo-name {
    font-size: .9rem;
    font-weight: 800;
    color: white;
    letter-spacing: -.02em;
}

/* Nav links */
.pd-sb-nav {
    flex: 1;
    padding: 1rem .75rem;
    display: flex;
    flex-direction: column;
    gap: .25rem;
}
.pd-sb-link {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .65rem .875rem;
    border-radius: 8px;
    color: #94a3b8;
    font-size: .85rem;
    font-weight: 500;
    text-decoration: none;
    transition: background .15s, color .15s;
    cursor: pointer;
}
.pd-sb-link:hover { background: rgba(255,255,255,.06); color: white; }
.pd-sb-link--active { background: #0d9488 !important; color: white !important; font-weight: 700; }
.pd-sb-link-icon { display: flex; align-items: center; flex-shrink: 0; }

/* Bottom user */
.pd-sb-bottom {
    padding: 1rem .75rem;
    border-top: 1px solid rgba(255,255,255,.07);
    display: flex;
    flex-direction: column;
    gap: .75rem;
}
.pd-sb-user {
    display: flex;
    align-items: center;
    gap: .75rem;
}
.pd-sb-avatar {
    width: 36px; height: 36px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 700; color: white;
    flex-shrink: 0;
}
.pd-sb-user-info { display: flex; flex-direction: column; overflow: hidden; }
.pd-sb-user-name {
    font-size: .82rem; font-weight: 600; color: white;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.pd-sb-user-role { font-size: .7rem; color: #64748b; }
.pd-sb-logout {
    display: flex; align-items: center; gap: .5rem;
    background: none; border: 1px solid rgba(255,255,255,.1);
    color: #94a3b8; font-size: .78rem; font-weight: 500;
    padding: .45rem .75rem; border-radius: 7px;
    cursor: pointer; font-family: inherit; width: 100%;
    transition: all .15s;
}
.pd-sb-logout:hover { color: #ef4444; border-color: #ef444440; background: #ef444410; }

/* ── Mobile topbar ────────────────────────────────────────── */
.pd-topbar {
    display: none;
    align-items: center;
    justify-content: space-between;
    padding: .875rem 1.25rem;
    background: white;
    border-bottom: 1px solid #e2e8f0;
    position: sticky; top: 0; z-index: 40;
}
@media (max-width: 768px) { .pd-topbar { display: flex; } }
.pd-hamburger {
    display: flex; flex-direction: column; gap: 5px;
    background: none; border: none; cursor: pointer; padding: .25rem;
}
.pd-hamburger span { display: block; width: 20px; height: 2px; background: #0f172a; border-radius: 2px; }
.pd-topbar-title { font-size: .95rem; font-weight: 800; color: #0f172a; }
.pd-topbar-avatar {
    width: 30px; height: 30px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: .72rem; font-weight: 700;
}

/* ── Main content ─────────────────────────────────────────── */
.pd-main {
    margin-left: 240px;
    width: calc(100% - 240px);
    min-height: 100vh;
    padding: 2rem 2rem 3rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    overflow-x: hidden;
    box-sizing: border-box;
}
@media (max-width: 768px) {
    .pd-main {
        margin-left: 0;
        width: 100%;
        padding: 0 1rem 2rem;
    }
}

/* Welcome */
.pd-welcome {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: .75rem;
    padding: .5rem 0;
}
.pd-welcome-title {
    font-size: 1.5rem; font-weight: 800;
    color: #0f172a; letter-spacing: -.03em;
}
.pd-welcome-sub { font-size: .875rem; color: #64748b; margin-top: .2rem; }
.pd-welcome-date {
    display: flex; align-items: center; gap: .4rem;
    font-size: .78rem; color: #94a3b8;
    background: white; border: 1px solid #e2e8f0;
    padding: .4rem .75rem; border-radius: 999px;
    white-space: nowrap;
}

/* Card base */
.pd-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(15,23,42,.06);
}

.pd-card-head {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}
.pd-card-head-icon {
    width: 38px; height: 38px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.pd-section-label {
    font-size: .65rem; font-weight: 700;
    letter-spacing: .1em; color: #94a3b8;
    text-transform: uppercase;
}
.pd-card-title {
    font-size: 1.05rem; font-weight: 700; color: #0f172a;
    margin-top: .1rem;
}

/* Status card */
.pd-risk-badge {
    margin-left: auto;
    font-size: .72rem; font-weight: 700;
    padding: .25rem .7rem; border-radius: 999px;
}
.pd-status-desc {
    font-size: .875rem; color: #475569; line-height: 1.6;
    margin-bottom: 1.25rem;
}

/* Risk bar */
.pd-risk-bar-wrap { margin-bottom: 1.25rem; }
.pd-bar-label {
    font-size: .62rem; font-weight: 700;
    letter-spacing: .1em; color: #94a3b8;
    margin-bottom: .5rem;
}
.pd-risk-bar {
    display: flex; gap: 4px; align-items: center; height: 8px;
}
.pd-risk-seg {
    height: 8px; border-radius: 999px;
    position: relative;
    transition: flex .3s, background .3s;
}
.pd-risk-seg-label {
    position: absolute; bottom: -20px; left: 50%;
    transform: translateX(-50%);
    font-size: .65rem; font-weight: 600;
    white-space: nowrap;
}

/* Stage dots */
.pd-stage-dots-wrap { margin-top: 2rem; }
.pd-stage-track {
    position: relative;
    display: flex; align-items: center;
    gap: 0;
    margin-top: .5rem;
    padding-bottom: .5rem;
}
.pd-stage-line {
    position: absolute; left: 8px; right: 8px;
    height: 3px; background: #e2e8f0; border-radius: 2px;
    z-index: 0;
}
.pd-stage-line-fill {
    height: 100%; border-radius: 2px;
    transition: width .5s ease;
}
.pd-stage-dot {
    width: 18px; height: 18px;
    border-radius: 50%;
    position: relative; z-index: 1;
    flex-shrink: 0;
    transition: all .3s;
    flex: 1;
    margin: 0 auto;
    max-width: 18px;
}
.pd-stage-label-right {
    margin-left: auto;
    font-size: .72rem; font-weight: 600; color: #64748b;
    white-space: nowrap;
    padding-left: .75rem;
}

/* Two-col grid */
.pd-two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}
@media (max-width: 640px) { .pd-two-col { grid-template-columns: 1fr; } }

/* Doctor card */
.pd-doctor-name {
    font-size: 1.1rem; font-weight: 700; color: #0f172a;
    margin-top: .25rem;
}
.pd-doctor-meta { font-size: .8rem; color: #64748b; margin-top: .2rem; text-transform: capitalize; }

/* Meds card */
.pd-meds-info { text-align: left; }
.pd-meds-count { font-size: 2rem; font-weight: 800; letter-spacing: -.04em; line-height: 1; }
.pd-meds-label { font-size: .8rem; color: #64748b; margin-top: .25rem; }
.pd-meds-link {
    display: inline-block; margin-top: .75rem;
    font-size: .8rem; font-weight: 600; text-decoration: none;
}
.pd-meds-link:hover { text-decoration: underline; }

.pd-empty-msg { font-size: .85rem; color: #94a3b8; margin-top: .25rem; }

/* Symptom form */
.pd-form {
    display: flex; flex-direction: column; gap: 1.5rem;
    margin-top: .25rem;
}
.pd-form-label {
    font-size: .8rem; font-weight: 600; color: #334155;
    display: block; margin-bottom: .625rem;
}
.pd-optional { font-weight: 400; color: #94a3b8; }

/* Mood selector */
.pd-moods {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: .5rem;
}
@media (max-width: 500px) { .pd-moods { grid-template-columns: repeat(5, 1fr); gap: .3rem; } }

.pd-mood {
    display: flex; flex-direction: column; align-items: center; gap: .4rem;
    padding: .75rem .25rem;
    border: 1.5px solid #e2e8f0; border-radius: 10px;
    background: white; cursor: pointer;
    transition: all .15s; font-family: inherit;
}
.pd-mood:hover { border-color: #0d9488; background: #F0FDFA; }
.pd-mood--active { border-width: 2px; }
.pd-mood-face { width: 36px; height: 36px; color: #64748b; }
.pd-mood--active .pd-mood-face { color: inherit; }
.pd-mood-label { font-size: .7rem; font-weight: 600; color: #64748b; }

/* Toggles */
.pd-toggles { display: flex; flex-direction: column; gap: 0; }
.pd-toggle-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: .875rem 0;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    gap: 1rem;
}
.pd-toggle-row:last-child { border-bottom: none; }
.pd-toggle-info { display: flex; flex-direction: column; }
.pd-toggle-name { font-size: .875rem; font-weight: 600; color: #0f172a; }
.pd-toggle-desc { font-size: .75rem; color: #94a3b8; margin-top: .1rem; }

.pd-toggle-wrap { position: relative; flex-shrink: 0; }
.pd-toggle-input {
    position: absolute; opacity: 0; width: 0; height: 0;
}
.pd-toggle-slider {
    display: block;
    width: 44px; height: 24px;
    background: #e2e8f0; border-radius: 24px;
    position: relative; cursor: pointer;
    transition: background .25s;
}
.pd-toggle-slider::after {
    content: '';
    position: absolute;
    width: 18px; height: 18px;
    left: 3px; top: 3px;
    background: white; border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,.2);
    transition: transform .25s;
}
.pd-toggle-input:checked ~ .pd-toggle-slider::after { transform: translateX(20px); }

/* Textarea */
.pd-textarea {
    width: 100%; border-radius: 10px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    padding: .75rem 1rem;
    font-size: .875rem; font-family: inherit; color: #0f172a;
    outline: none; resize: vertical; min-height: 80px;
    transition: border-color .2s, box-shadow .2s;
    box-sizing: border-box;
}
.pd-textarea:focus {
    border-color: var(--fc, #0d9488);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--fc, #0d9488) 15%, transparent);
    background: white;
}
.pd-textarea::placeholder { color: #cbd5e1; }

/* Submit */
.pd-submit {
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    width: 100%; padding: .875rem;
    color: white; font-size: .9rem; font-weight: 700;
    border: none; border-radius: 10px; cursor: pointer;
    font-family: inherit;
    box-shadow: 0 4px 16px rgba(0,0,0,.15);
    transition: opacity .2s, transform .2s;
}
.pd-submit:hover:not(:disabled) { opacity: .9; transform: translateY(-1px); }
.pd-submit:disabled { opacity: .5; cursor: not-allowed; }

/* Toast */
.pd-toast {
    display: flex; align-items: center; gap: .5rem;
    background: #ecfdf5; border: 1px solid #a7f3d0;
    color: #065f46; font-size: .875rem; font-weight: 600;
    padding: .75rem 1rem; border-radius: 9px;
    margin-bottom: .5rem;
}

/* Footer CTA */
.pd-footer-cta { display: flex; justify-content: center; padding: .5rem 0 1rem; }
.pd-cta-btn {
    display: inline-flex; align-items: center; gap: .625rem;
    color: white; font-size: .9rem; font-weight: 700;
    padding: .875rem 2rem; border-radius: 12px;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(0,0,0,.15);
    transition: opacity .2s, transform .2s;
}
.pd-cta-btn:hover { opacity: .92; transform: translateY(-2px); }


.pd-sb-logo-img {
    width: 32px;
    height: 32px;
    object-fit: contain;
    flex-shrink: 0;
}

</style>