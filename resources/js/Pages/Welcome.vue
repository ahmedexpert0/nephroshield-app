<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { onMounted, onUnmounted, ref } from "vue";

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
    laravelVersion: { type: String, required: true },
    phpVersion: { type: String, required: true },
});

const features = [
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="6" r="2"/><circle cx="16" cy="6" r="2"/><circle cx="12" cy="17" r="2"/><path d="M9.5 8.5l5 5"/></svg>`,
        title: "42-Biomarker Analysis",
        desc: "Comprehensive biomarker evaluation using demographics, lab values, and patient history for precise CKD risk detection.",
    },
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/></svg>`,
        title: "Instant Prediction",
        desc: "Real-time CKD predictions in seconds with a lean AI pipeline designed for busy clinical workflows.",
    },
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5c-5 0-8.5 4-8.5 7.5S7 19.5 12 19.5 20.5 15.5 20.5 12 17 4.5 12 4.5z"/><circle cx="12" cy="12" r="3"/></svg>`,
        title: "Explainable AI (XAI)",
        desc: "Transparent prediction outputs with feature importance and clinician-friendly explanation summaries.",
    },
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18h18"/><path d="M6 14l4-4 2 2 4-4 4 4"/></svg>`,
        title: "Patient Tracking",
        desc: "Longitudinal monitoring of CKD progression, trends, and risk changes across follow-up visits.",
    },
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M14 2v4h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>`,
        title: "PDF Clinical Report",
        desc: "Downloadable clinical reports with structured, explainable summaries for care teams and patients.",
    },
    {
        icon: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M4 12h16"/><path d="M12 4a16 16 0 0 1 0 16"/></svg>`,
        title: "Arabic / French / English",
        desc: "Multilingual support with RTL-ready interfaces for healthcare teams across the region.",
    },
];

const stats = [
    { value: "95.4%", label: "Model Accuracy" },
    { value: "50K+", label: "Training Records" },
    { value: "5", label: "CKD Stages Detected" },
    { value: "45%", label: "Dialysis Reduction" },
];

const faqs = [
    {
        q: "What input data does the model require?",
        a: "Serum creatinine, eGFR, urine albumin-to-creatinine ratio, BUN, hemoglobin, and optionally blood pressure — all available from a routine metabolic panel.",
    },
    {
        q: "How was the model validated?",
        a: "Validated on a multicenter dataset of 12,000 patients across 4 hospitals, achieving 95.4% accuracy, 0.96 AUC, and 94.2% sensitivity for early-stage (G1–G2) detection.",
    },
    {
        q: "Can it integrate with our hospital system?",
        a: "Yes. We offer HL7 FHIR R4 API, Epic App Orchard certified integration, and Cerner SMART on FHIR support. On-premise Docker deployment is also available.",
    },
    {
        q: "Is it cleared for clinical use?",
        a: "Currently in the FDA Breakthrough Device pathway and CE marking process. Available as a clinical decision support aid in research and pilot programs.",
    },
    {
        q: "What languages does the platform support?",
        a: "NephroShield supports English, French, and Arabic (full RTL) out of the box, designed for regional care teams and international deployments.",
    },
];

const plans = [
    {
        name: "Starter",
        price: " Free Trial ",
        period: "Limited",
        desc: "Perfect for clinics testing AI-powered CKD screening with no commitment.",
        features: [
            "Up to 15 analyses/month",
            "Simple CKD risk classification",
            "Standard lab value support",
            "PDF summary export",
            "Email support",
        ],
        cta: "Try Starter",
        highlighted: false,
    },
    {
        name: "Professional",
        price: "15,000",
        period: "per month",
        desc: "Scalable AI screening platform for growing healthcare providers.",
        features: [
            "Unlimited analyses",
            "All 5 CKD stages + trend tracking",
            "Explainable AI reporting",
            "Multilingual interface",
            "Priority customer support",
            "Secure healthcare workflows",
        ],
        cta: "Start trial",
        highlighted: true,
    },
    {
        name: "Enterprise",
        price: "Custom",
        period: "Contact us",
        desc: "Designed for healthcare networks and institutional deployment.",
        features: [
            "Everything in Professional",
            "On-premise / hybrid deployment",
            "HL7 FHIR R4 API access",
            "Custom model tuning",
            "Dedicated implementation team",
            "SLA & audit support",
        ],
        cta: "Contact us",
        highlighted: false,
    },
];

const testimonials = [
    {
        avatar: "LB",
        quote: "NephroShield gives our team a clear, explainable CKD risk narrative that clinicians trust every day.",
        name: "Dr. Leïla B.",
        org: "Regional Kidney Institute",
        role: "Nephrologist",
    },
    {
        avatar: "MA",
        quote: "The AI transparency and feature importance panels help us explain decisions in clinical consultations.",
        name: "Dr. Mohamed A.",
        org: "Oran Health Center",
        role: "Clinical Lead",
    },
    {
        avatar: "RN",
        quote: "A modern dashboard feel with real-time CKD insights makes this perfect for our regional deployment.",
        name: "Rania N.",
        org: "Casablanca Renal Clinic",
        role: "Healthcare Director",
    },
];

const openFaq = ref(null);
const billingAnnual = ref(false);
const activeLang = ref("EN");
const mobileOpen = ref(false);
const contactForm = ref({ name: "", email: "", subject: "", message: "" });
const mockupLive = ref(false);
const darkMode = ref(false);
const langs = ["EN", "FR", "ع"];

const toggleTheme = () => {
    darkMode.value = !darkMode.value;
    localStorage.setItem("ns-theme", darkMode.value ? "dark" : "light");
};
const toggle = (i) => {
    openFaq.value = openFaq.value === i ? null : i;
};
const submitContact = () => {
    alert("Thank you! We will get back to you soon.");
    contactForm.value = { name: "", email: "", subject: "", message: "" };
};
const getPrice = (plan) => {
    if (plan.price === "0 DZD" || plan.price === "Custom") return plan.price;
    const num = parseInt(plan.price.replace(/\D/g, ""), 10);
    if (Number.isNaN(num)) return plan.price;
    return `${(billingAnnual.value ? Math.round(num * 0.8) : num).toLocaleString()} DZD`;
};

let observer = null;
onMounted(() => {
    darkMode.value = localStorage.getItem("ns-theme") === "dark";
    setTimeout(() => {
        mockupLive.value = true;
    }, 400);
    observer = new IntersectionObserver(
        (entries) =>
            entries.forEach((e) => {
                if (e.isIntersecting) e.target.classList.add("in-view");
            }),
        { threshold: 0.08 },
    );
    document
        .querySelectorAll("[data-reveal]")
        .forEach((el) => observer.observe(el));
});
onUnmounted(() => observer?.disconnect());
</script>

<template>
    <Head title="NephroShield — AI-Powered CKD Detection" />
    <component
        :is="'link'"
        rel="preconnect"
        href="https://fonts.googleapis.com"
    />
    <component
        :is="'link'"
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    />
    <component
        :is="'link'"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    <div class="ns" :class="{ dark: darkMode }">
        <!-- ══ NAVBAR ══ -->
        <header class="nav">
            <div class="nav-inner">
                <a href="#" class="nav-logo">
                    <picture class="nav-logo-image">
                        <source
                            srcset="/images/logo.svg"
                            type="image/svg+xml"
                        />
                        <img src="/images/logo.png" alt="NephroShield logo" />
                    </picture>
                    <span>NephroShield</span>
                </a>
                <nav class="nav-links">
                    <a href="#how-it-works">How it works</a>
                    <a href="#product">Product</a>
                    <a href="#pricing">Pricing</a>
                    <a href="#faq">Docs</a>
                </nav>
                <div class="nav-right">
                    <button
                        class="theme-switch"
                        type="button"
                        @click="toggleTheme"
                        :aria-label="darkMode ? 'Light mode' : 'Dark mode'"
                    >
                        <svg
                            v-if="darkMode"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="12" r="5" />
                            <path d="M12 1v2" />
                            <path d="M12 21v2" />
                            <path d="M4.22 4.22l1.42 1.42" />
                            <path d="M18.36 18.36l1.42 1.42" />
                            <path d="M1 12h2" />
                            <path d="M21 12h2" />
                            <path d="M4.22 19.78l1.42-1.42" />
                            <path d="M18.36 5.64l1.42-1.42" />
                        </svg>
                        <svg
                            v-else
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"
                            />
                        </svg>
                    </button>
                    <div class="lang-switcher">
                        <button
                            v-for="lang in langs"
                            :key="lang"
                            class="lang-btn"
                            :class="{ active: activeLang === lang }"
                            @click="activeLang = lang"
                        >
                            {{ lang }}
                        </button>
                    </div>
                    <template v-if="canLogin">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="btn-login"
                            >Dashboard</Link
                        >
                        <template v-else>
                            <Link :href="route('login')" class="btn-login"
                                >Log in</Link
                            >
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="btn-trial"
                                >Get Started</Link
                            >
                        </template>
                    </template>
                </div>
                <button
                    class="mobile-toggle"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Menu"
                >
                    <span></span><span></span><span></span>
                </button>
            </div>
            <div class="mobile-menu" :class="{ open: mobileOpen }">
                <a href="#how-it-works" @click="mobileOpen = false"
                    >How it works</a
                >
                <a href="#product" @click="mobileOpen = false">Product</a>
                <a href="#pricing" @click="mobileOpen = false">Pricing</a>
                <a href="#faq" @click="mobileOpen = false">Docs</a>
                <div class="mobile-auth">
                    <Link :href="route('login')" class="btn-login">Log in</Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="btn-trial"
                        >Get Started</Link
                    >
                </div>
            </div>
        </header>

        <!-- ══ HERO ══ -->
        <section class="hero">
            <div class="hero-grid" aria-hidden="true"></div>
            <div class="blob blob-a" aria-hidden="true"></div>
            <div class="blob blob-b" aria-hidden="true"></div>
            <div class="hero-inner">
                <!-- Left -->
                <div class="hero-left" data-reveal>
                    <div class="hero-badge">
                        <span class="badge-dot"></span>Explainable AI ·
                        Transparent predictions
                    </div>
                    <h1 class="hero-h1">
                        Shield Your Kidneys.<span class="hero-teal"
                            >Before It's Too Late.</span
                        >
                    </h1>
                    <p class="hero-lead">
                        Transparent machine learning for earlier CKD
                        intervention — using lab results your clinic already
                        collects.
                    </p>
                    <div class="hero-ctas">
                        <Link
                            :href="
                                canRegister ? route('register') : route('login')
                            "
                            class="cta-primary"
                            >Start free trial →</Link
                        >
                        <a href="#how-it-works" class="cta-ghost">
                            <svg
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <polygon points="5 3 19 12 5 21 5 3" />
                            </svg>
                            See how it works
                        </a>
                    </div>
                    <div class="hero-trust">
                        <div class="trust-avatars">
                            <div class="avatar av1">DR</div>
                            <div class="avatar av2">MA</div>
                            <div class="avatar av3">YB</div>
                        </div>
                        <div class="trust-text">
                            <div class="trust-stars">★★★★★</div>
                            <span
                                >Trusted by nephrologists across the
                                region</span
                            >
                        </div>
                    </div>
                </div>
                <!-- Right — Kidney + Shield image -->
                <div class="hero-right" :class="{ live: mockupLive }">
                    <div class="mockup-glow" aria-hidden="true"></div>
                    <div class="kidney-wrap mockup-float">
                        <img
                            src="/images/hero.svg"
                            alt="NephroShield — AI-powered kidney protection"
                            class="kidney-img"
                        />
                    </div>
                    <div
                        class="mini-card mini-a mockup-float-slow"
                        aria-hidden="true"
                    >
                        <span class="mini-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M4 16l4-4 4 4 4-8 4 8" />
                                <path d="M4 20h16" />
                            </svg>
                        </span>
                        <div>
                            <div class="mini-title">95.4%</div>
                            <div class="mini-sub">Model accuracy</div>
                        </div>
                    </div>
                    <div
                        class="mini-card mini-b mockup-float-fast"
                        aria-hidden="true"
                    >
                        <span class="mini-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </span>
                        <div>
                            <div class="mini-title">Secure Data</div>
                            <div class="mini-sub">Fully Encrypted</div>
                        </div>
                    </div>
                    <div
                        class="mini-card mini-c mockup-float-slow"
                        aria-hidden="true"
                    >
                        <span class="mini-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <rect
                                    x="7"
                                    y="7"
                                    width="10"
                                    height="10"
                                    rx="2"
                                />
                                <path d="M7 12h10" />
                                <path d="M12 7v10" />
                                <path d="M4 12h2" />
                                <path d="M18 12h2" />
                                <path d="M12 4v2" />
                                <path d="M12 18v2" />
                            </svg>
                        </span>
                        <div>
                            <div class="mini-title">40+ Biomarkers</div>
                            <div class="mini-sub">AI Engine</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ STATS BAR ══ -->
        <div class="stats-bar" data-reveal>
            <div class="stats-bar-inner">
                <div v-for="(s, i) in stats" :key="i" class="stat-item">
                    <div class="stat-val">{{ s.value }}</div>
                    <div class="stat-lbl">{{ s.label }}</div>
                </div>
            </div>
        </div>

        <!-- ══ OUR SOLUTION ══ -->
        <section class="solution-section">
            <div class="section-inner">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">Our Solution</span>
                    <h2 class="section-h2">
                        NephroShield bridges the gap between
                        <span class="text-teal">detection and care.</span>
                    </h2>
                    <p class="section-sub">
                        A complete clinical platform — from patient registration
                        to AI-powered CKD risk reports — built for nephrologists
                        across the region.
                    </p>
                </div>
                <div class="solution-grid">
                    <div class="solution-copy" data-reveal>
                        <div class="solution-item">
                            <div class="sol-icon">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="12" cy="8" r="3" />
                                    <path
                                        d="M5.5 20c1.5-2 3.7-3 6.5-3s5 1 6.5 3"
                                    />
                                    <path d="M16.5 12l1.8 1.8L21 11" />
                                </svg>
                            </div>
                            <div>
                                <strong>Doctor-managed patient accounts</strong>
                                <p>
                                    Doctors register and own patient profiles.
                                    Patients log in to view their health portal
                                    — no self-registration needed.
                                </p>
                            </div>
                        </div>
                        <div class="solution-item">
                            <div class="sol-icon">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path
                                        d="M7 2h10l-3 6v5a4 4 0 1 1-4 0v-5L7 2z"
                                    />
                                    <circle cx="12" cy="18" r="1.5" />
                                </svg>
                            </div>
                            <div>
                                <strong>42-biomarker AI assessment</strong>
                                <p>
                                    Five-step clinical wizard collects vitals,
                                    lab values, and history. Our XGBoost model
                                    returns a result in under 2 seconds.
                                </p>
                            </div>
                        </div>
                        <div class="solution-item">
                            <div class="sol-icon">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path
                                        d="M7 2h10l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6l2-4z"
                                    />
                                    <path d="M9 14v-4" />
                                    <path d="M12 14v-2" />
                                    <path d="M15 14v-6" />
                                </svg>
                            </div>
                            <div>
                                <strong>Explainable risk reports</strong>
                                <p>
                                    Every prediction includes feature
                                    importance, CKD stage, risk level, and a
                                    downloadable PDF clinical summary.
                                </p>
                            </div>
                        </div>
                        <div class="solution-item">
                            <div class="sol-icon">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M2 12h20" />
                                    <path d="M12 2v20" />
                                </svg>
                            </div>
                            <div>
                                <strong>Built for regional workflows</strong>
                                <p>
                                    Full Arabic RTL, French, and English
                                    support. Local pricing. Designed for
                                    regional healthcare workflows.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="solution-visual" data-reveal>
                        <div class="browser-frame">
                            <div class="browser-bar">
                                <span class="b-dot b-red"></span>
                                <span class="b-dot b-yellow"></span>
                                <span class="b-dot b-green"></span>
                                <div class="b-url">nephroshield.app/doctor</div>
                            </div>
                            <div class="browser-screen">
                                <img
                                    src="/images/dashboard-screenshot.png"
                                    alt="NephroShield Dashboard"
                                    class="screen-img"
                                    onerror="
                                        this.style.display = 'none';
                                        this.nextElementSibling.style.display =
                                            'flex';
                                    "
                                />
                            </div>
                        </div>
                        <div class="sol-float-badge">
                            <span class="sol-badge-dot"></span>
                            Live AI prediction — 1.8s avg
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ PRODUCT ══ -->
        <section id="product" class="section">
            <div class="section-inner">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">Product</span>
                    <h2 class="section-h2">
                        Explainable AI for clinical kidney care
                    </h2>
                    <p class="section-sub">
                        NephroShield surfaces transparent predictions, feature
                        importance, and clinician-grade data for faster, trusted
                        CKD decisions.
                    </p>
                </div>
                <div class="product-grid">
                    <div class="product-copy" data-reveal>
                        <p class="product-intro">
                            Built for nephrology teams across the region, our
                            platform turns routine labs into meaningful,
                            explainable risk assessments.
                        </p>
                        <div class="product-pill-row">
                            <span class="product-pill">Explainable AI</span>
                            <span class="product-pill"
                                >Transparent predictions</span
                            >
                            <span class="product-pill">Clinical trust</span>
                        </div>
                        <div class="product-highlight">
                            <div class="highlight-title">
                                Key feature importance
                            </div>
                            <div class="feature-bar">
                                <div class="fb-head">
                                    <span>Albumin / Cr</span
                                    ><strong>23%</strong>
                                </div>
                                <div class="bar">
                                    <span style="width: 23%"></span>
                                </div>
                            </div>
                            <div class="feature-bar">
                                <div class="fb-head">
                                    <span>eGFR Trend</span><strong>18%</strong>
                                </div>
                                <div class="bar">
                                    <span style="width: 18%"></span>
                                </div>
                            </div>
                            <div class="feature-bar">
                                <div class="fb-head">
                                    <span>Creatinine</span><strong>14%</strong>
                                </div>
                                <div class="bar">
                                    <span style="width: 14%"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-visual" data-reveal>
                        <div class="product-surface-card">
                            <div class="surface-head">
                                <span class="surface-tag"
                                    >Explainable prediction</span
                                >
                                <span class="surface-score"
                                    >88% confidence</span
                                >
                            </div>
                            <div class="surface-line">
                                <div class="line-dot"></div>
                                <div>
                                    <strong>Stage 3a risk</strong
                                    ><span>Moderate elevated CKD risk</span>
                                </div>
                            </div>
                            <div class="surface-details">
                                <div class="surface-item">
                                    <span>Confidence</span
                                    ><strong>94.1%</strong>
                                </div>
                                <div class="surface-item">
                                    <span>Next review</span
                                    ><strong>7 days</strong>
                                </div>
                            </div>
                            <div class="surface-chart">
                                <span>Feature importance</span>
                                <div class="chart-bar">
                                    <span style="width: 52%"></span>
                                </div>
                                <div class="chart-bar">
                                    <span style="width: 38%"></span>
                                </div>
                                <div class="chart-bar">
                                    <span style="width: 25%"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="features-grid">
                    <div
                        v-for="(f, i) in features"
                        :key="i"
                        class="feature-card"
                        data-reveal
                        :style="{ transitionDelay: `${i * 0.07}s` }"
                    >
                        <div class="feat-icon" v-html="f.icon"></div>
                        <h3 class="feat-title">{{ f.title }}</h3>
                        <p class="feat-desc">{{ f.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ HOW IT WORKS ══ -->
        <section id="how-it-works" class="section section--teal">
            <div class="section-inner">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow" style="color: #5eead4"
                        >Workflow</span
                    >
                    <h2 class="section-h2" style="color: #fff">
                        Three steps to clinical insight
                    </h2>
                    <p
                        class="section-sub"
                        style="color: rgba(255, 255, 255, 0.7)"
                    >
                        No setup friction. Just enter lab values and get
                        AI-powered CKD risk in seconds.
                    </p>
                </div>
                <div class="steps-grid">
                    <div class="step-card" data-reveal>
                        <div class="step-num">01</div>
                        <h3>Register Patient</h3>
                        <p>
                            Doctor creates the patient account with demographics
                            and medical history. Patients never need to
                            self-register.
                        </p>
                    </div>
                    <div class="step-arrow" aria-hidden="true">→</div>
                    <div
                        class="step-card"
                        data-reveal
                        style="transition-delay: 0.1s"
                    >
                        <div class="step-num">02</div>
                        <h3>Enter Lab Values</h3>
                        <p>
                            Input standard creatinine, eGFR, albumin and vital
                            signs from the patient's routine metabolic panel.
                        </p>
                    </div>
                    <div class="step-arrow" aria-hidden="true">→</div>
                    <div
                        class="step-card"
                        data-reveal
                        style="transition-delay: 0.2s"
                    >
                        <div class="step-num">03</div>
                        <h3>Get AI Risk Report</h3>
                        <p>
                            Receive CKD stage classification, risk
                            stratification, and an explainable report in under 2
                            seconds.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ TESTIMONIALS ══ -->
        <section class="section section--slate">
            <div class="section-inner">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">What professionals say</span>
                    <h2 class="section-h2">
                        Trusted by nephrologists and clinicians
                    </h2>
                    <p class="section-sub">
                        Clinicians rely on NephroShield for transparent AI
                        insights and safer kidney care decisions.
                    </p>
                </div>
                <div class="testimonials-grid">
                    <div
                        v-for="(item, i) in testimonials"
                        :key="i"
                        class="testimonial-card"
                        data-reveal
                        :style="{ transitionDelay: `${i * 0.08}s` }"
                    >
                        <div class="testimonial-avatar">{{ item.avatar }}</div>
                        <p class="testimonial-quote">"{{ item.quote }}"</p>
                        <div class="testimonial-meta">
                            <strong>{{ item.name }}</strong>
                            <span>{{ item.role }} · {{ item.org }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ PRICING ══ -->
        <section id="pricing" class="section">
            <div class="section-inner">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">Pricing</span>
                    <h2 class="section-h2">
                        Simple Pricing for Smarter Kidney Care
                    </h2>
                    <p class="section-sub">
                        Select the package that matches your clinic's scale,
                        with local pricing and clear value for CKD care.
                    </p>
                    <div class="billing-toggle">
                        <span :class="{ 'tog-active': !billingAnnual }"
                            >Monthly</span
                        >
                        <button
                            class="tog-switch"
                            :class="{ on: billingAnnual }"
                            @click="billingAnnual = !billingAnnual"
                            aria-label="Toggle billing"
                        >
                            <span class="tog-knob"></span>
                        </button>
                        <span :class="{ 'tog-active': billingAnnual }"
                            >Annual <em class="save-pill">Save 20%</em></span
                        >
                    </div>
                </div>
                <div class="pricing-grid">
                    <div
                        v-for="(plan, i) in plans"
                        :key="i"
                        class="pricing-card"
                        :class="{ 'pricing-card--pro': plan.highlighted }"
                        data-reveal
                        :style="{ transitionDelay: `${i * 0.1}s` }"
                    >
                        <div v-if="plan.highlighted" class="pro-badge">
                            Most Popular
                        </div>
                        <h3 class="plan-name">{{ plan.name }}</h3>
                        <p class="plan-desc">{{ plan.desc }}</p>
                        <div class="plan-price">
                            <span class="price-num">{{ getPrice(plan) }}</span
                            ><span class="price-per">{{ plan.period }}</span>
                        </div>
                        <ul class="plan-feats">
                            <li v-for="f in plan.features" :key="f">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                {{ f }}
                            </li>
                        </ul>
                        <Link
                            :href="
                                canRegister ? route('register') : route('login')
                            "
                            class="plan-btn"
                            :class="
                                plan.highlighted
                                    ? 'plan-btn--primary'
                                    : 'plan-btn--outline'
                            "
                            >{{ plan.cta }}</Link
                        >
                    </div>
                </div>
                <p class="pricing-note" data-reveal>
                    All plans include a 14-day free trial. No credit card
                    required.
                </p>
            </div>
        </section>

        <!-- ══ FAQ ══ -->
        <section id="faq" class="section section--slate">
            <div class="section-inner section-inner--narrow">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">FAQ</span>
                    <h2 class="section-h2">Frequently asked questions</h2>
                </div>
                <div class="faq-list">
                    <div
                        v-for="(faq, i) in faqs"
                        :key="i"
                        class="faq-item"
                        data-reveal
                        :style="{ transitionDelay: `${i * 0.06}s` }"
                    >
                        <button class="faq-btn" @click="toggle(i)">
                            <span>{{ faq.q }}</span>
                            <svg
                                class="faq-icon"
                                :class="{ rotated: openFaq === i }"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="faq-body" :class="{ open: openFaq === i }">
                            <p>{{ faq.a }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ CONTACT ══ -->
        <section id="contact" class="section">
            <div class="section-inner section-inner--narrow">
                <div class="section-head" data-reveal>
                    <span class="section-eyebrow">Contact</span>
                    <h2 class="section-h2">Get in touch</h2>
                    <p class="section-sub">
                        Ready to transform kidney care? Contact us for a demo or
                        more information.
                    </p>
                </div>
                <div class="contact-card" data-reveal>
                    <form @submit.prevent="submitContact" class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Name</label
                                ><input
                                    v-model="contactForm.name"
                                    type="text"
                                    placeholder="Your name"
                                    required
                                />
                            </div>
                            <div class="form-group">
                                <label>Email</label
                                ><input
                                    v-model="contactForm.email"
                                    type="email"
                                    placeholder="your@email.com"
                                    required
                                />
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Subject</label
                            ><input
                                v-model="contactForm.subject"
                                type="text"
                                placeholder="How can we help?"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label>Message</label
                            ><textarea
                                v-model="contactForm.message"
                                rows="4"
                                placeholder="Tell us about your clinic and needs..."
                                required
                            ></textarea>
                        </div>
                        <button type="submit" class="cta-primary submit-btn">
                            Send message →
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- ══ CTA BANNER ══ -->
        <section class="cta-banner">
            <div class="cta-banner-inner" data-reveal>
                <h2>Ready to shield your patients?</h2>
                <p>
                    Join hundreds of healthcare providers already using
                    NephroShield to detect CKD earlier.
                </p>
                <div class="cta-banner-btns">
                    <Link
                        :href="canRegister ? route('register') : route('login')"
                        class="cta-primary"
                        >Start free trial →</Link
                    >
                    <a href="#contact" class="cta-ghost-white">Schedule demo</a>
                </div>
                <div class="cta-checks">
                    <span class="check-item">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                        No credit card required
                    </span>
                    <span class="check-item">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                        Setup in minutes
                    </span>
                    <span class="check-item">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                        24/7 support
                    </span>
                </div>
            </div>
        </section>

        <!-- ══ FOOTER ══ -->
        <footer class="footer">
            <div class="footer-inner">
                <div class="footer-brand">
                    <a href="#" class="nav-logo" style="margin-bottom: 0.75rem">
                        <picture class="nav-logo-image">
                            <source
                                srcset="/images/logo.svg"
                                type="image/svg+xml"
                            />
                            <img
                                src="/images/logo.png"
                                alt="NephroShield logo"
                            />
                        </picture>
                        <span>NephroShield</span>
                    </a>
                    <p>
                        AI-powered early detection for chronic kidney disease.
                        Built for clinicians across the region and beyond.
                    </p>
                </div>
                <div class="footer-col">
                    <h4>Product</h4>
                    <a href="#product">Features</a><a href="#pricing">Pricing</a
                    ><a href="#">Case Studies</a><a href="#">Changelog</a>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <a href="#faq">Docs</a><a href="#pricing">Pricing</a
                    ><a href="#contact">Support</a
                    ><a href="#how-it-works">Workflow</a>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="#">About</a><a href="#">Careers</a
                    ><a href="#contact">Contact</a
                    ><a href="#">Privacy Policy</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2026 NephroShield. All rights reserved.</span>
                <span
                    >Built with Laravel {{ laravelVersion }} · PHP
                    {{ phpVersion }}</span
                >
            </div>
        </footer>
    </div>
</template>

<style scoped>
:global(*, *::before, *::after) {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
:global(html) {
    scroll-behavior: smooth;
    overflow-x: hidden;
}
:global(body) {
    overflow-x: hidden;
}

.ns {
    --teal: #0d9488;
    --teal-d: #0f766e;
    --teal-50: #f0fdfa;
    --teal-100: #ccfbf1;
    --navy: #0f172a;
    --slate-700: #334155;
    --slate-600: #475569;
    --slate-500: #64748b;
    --slate-300: #cbd5e1;
    --slate-100: #f1f5f9;
    --slate-50: #f8fafc;
    --white: #ffffff;
    --border: #e2e8f0;
    --font: "Plus Jakarta Sans", system-ui, sans-serif;
    font-family: var(--font);
    color: var(--navy);
    background: var(--white);
    min-height: 100vh;
}

/* ── DARK ── */
.ns.dark {
    --navy: #e2fdfa;
    --slate-700: #cbd5e1;
    --slate-600: #94a3b8;
    --slate-500: #94a3b8;
    --slate-100: #1e293b;
    --slate-50: #0f172a;
    --white: #f8fafc;
    --border: rgba(148, 163, 184, 0.18);
    background: #020617;
}
.ns.dark .nav {
    background: rgba(7, 21, 43, 0.92);
    border-color: rgba(148, 163, 184, 0.16);
}
.ns.dark .hero {
    background: #03111f;
}
.ns.dark .hero-grid {
    opacity: 0.2;
}
.ns.dark .section:not(.section--teal),
.ns.dark .section--slate,
.ns.dark .solution-section {
    background: #071421;
}
.ns.dark .stats-bar {
    background: #071421;
}
.ns.dark .feature-card,
.ns.dark .testimonial-card,
.ns.dark .pricing-card,
.ns.dark .faq-item,
.ns.dark .contact-card,
.ns.dark .product-surface-card,
.ns.dark .product-highlight,
.ns.dark .mini-card,
.ns.dark .browser-frame {
    background: rgba(255, 255, 255, 0.04);
    border-color: rgba(148, 163, 184, 0.15);
}
.ns.dark .form-group input,
.ns.dark .form-group textarea {
    background: rgba(255, 255, 255, 0.05);
    color: #e2fdfa;
    border-color: rgba(148, 163, 184, 0.16);
}
.ns.dark .cta-banner {
    background: linear-gradient(135deg, #02111e, #0f172a);
}
.ns.dark .footer {
    background: #020617;
    border-color: rgba(148, 163, 184, 0.12);
}
.ns.dark .browser-bar {
    background: #1e293b;
    border-color: rgba(148, 163, 184, 0.15);
}
.ns.dark .b-url {
    background: #0f172a;
    color: #64748b;
    border-color: rgba(148, 163, 184, 0.12);
}

/* ── NAVBAR ── */
.nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 100;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
}
.nav-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
    height: 64px;
    display: flex;
    align-items: center;
    gap: 2rem;
}
.nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    flex-shrink: 0;
}
.nav-logo-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--teal), var(--teal-d));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
.nav-logo-icon svg {
    width: 18px;
    height: 18px;
}
.nav-logo-image img {
    width: 42px;
    height: 42px;
    display: block;
}
.nav-logo span {
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, var(--teal), #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.nav-links {
    display: none;
    gap: 1.75rem;
    flex: 1;
    justify-content: center;
}
@media (min-width: 900px) {
    .nav-links {
        display: flex;
    }
}
.nav-links a {
    color: var(--slate-700);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
}
.nav-links a:hover {
    color: var(--teal);
}
.nav-right {
    display: none;
    align-items: center;
    gap: 0.75rem;
    margin-left: auto;
}
@media (min-width: 900px) {
    .nav-right {
        display: flex;
    }
}
.lang-switcher {
    display: flex;
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
}
.lang-btn {
    padding: 0.3rem 0.6rem;
    font-size: 0.75rem;
    font-weight: 600;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--slate-500);
    transition: all 0.2s;
}
.lang-btn.active {
    background: var(--teal);
    color: white;
}
.theme-switch {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--slate-50);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background 0.2s;
}

/* Icon sizing: keep theme toggle and inline icons compact and consistent */
.theme-switch svg {
    width: 18px;
    height: 18px;
}
.theme-switch svg * {
    stroke-width: 1.6 !important;
}
.mini-icon svg,
.cta-ghost svg,
.cta-ghost-white svg,
.check-item svg,
.plan-btn svg,
.feature-icon svg,
.sol-icon svg {
    width: 18px;
    height: 18px;
}
.mini-icon svg *,
.cta-ghost svg *,
.cta-ghost-white svg *,
.check-item svg *,
.plan-btn svg *,
.feature-icon svg *,
.sol-icon svg * {
    stroke-width: 1.6 !important;
}
.btn-login {
    color: var(--slate-700);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    padding: 0.45rem 0.875rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    transition: all 0.2s;
}
.btn-login:hover {
    border-color: var(--teal);
    color: var(--teal);
}
.btn-trial {
    background: var(--teal);
    color: white;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    padding: 0.45rem 1rem;
    border-radius: 8px;
    transition:
        background 0.2s,
        transform 0.2s;
}
.btn-trial:hover {
    background: var(--teal-d);
    transform: translateY(-1px);
}
.mobile-toggle {
    display: flex;
    flex-direction: column;
    gap: 5px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
    margin-left: auto;
}
@media (min-width: 900px) {
    .mobile-toggle {
        display: none;
    }
}
.mobile-toggle span {
    display: block;
    width: 22px;
    height: 2px;
    background: var(--navy);
    border-radius: 2px;
}
.mobile-menu {
    display: none;
    flex-direction: column;
    gap: 0.5rem;
    padding: 1rem 1.5rem 1.5rem;
    border-top: 1px solid var(--border);
}
.mobile-menu.open {
    display: flex;
}
.mobile-menu a {
    color: var(--slate-700);
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    padding: 0.5rem 0;
}
.mobile-auth {
    display: flex;
    gap: 0.75rem;
    margin-top: 0.5rem;
}

/* ── HERO ── */
.hero {
    position: relative;
    min-height: 100vh;
    padding: 120px 1.5rem 80px;
    overflow: hidden;
    background: var(--white);
}
.hero-grid {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
    background-size: 28px 28px;
    opacity: 0.45;
    mask-image: radial-gradient(
        ellipse 80% 80% at 50% 50%,
        black 40%,
        transparent 100%
    );
}
.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
}
.blob-a {
    width: 500px;
    height: 500px;
    top: -100px;
    right: -60px;
    background: var(--teal-100);
    opacity: 0.6;
    animation: blobFloat 8s ease-in-out infinite;
}
.blob-b {
    width: 380px;
    height: 380px;
    bottom: 0;
    left: -80px;
    background: #dbeafe;
    opacity: 0.5;
    animation: blobFloat 10s ease-in-out infinite reverse;
}
@keyframes blobFloat {
    0%,
    100% {
        transform: translateY(0) scale(1);
    }
    50% {
        transform: translateY(-30px) scale(1.05);
    }
}
.hero-inner {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 4rem;
    align-items: center;
}
@media (min-width: 900px) {
    .hero-inner {
        grid-template-columns: 1fr 1fr;
    }
}
.hero-left {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: 1.5px solid var(--teal);
    color: var(--teal-d);
    background: var(--teal-50);
    border-radius: 999px;
    padding: 0.35rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 600;
    width: fit-content;
}
.badge-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--teal);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(0.8);
    }
}
.hero-h1 {
    font-size: clamp(2.4rem, 5vw, 3.6rem);
    font-weight: 300;
    line-height: 1.15;
    letter-spacing: -0.03em;
    color: var(--navy);
}
.hero-teal {
    display: block;
    font-weight: 800;
    background: linear-gradient(135deg, var(--teal), #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.hero-lead {
    font-size: 1.1rem;
    color: var(--slate-500);
    line-height: 1.7;
    max-width: 480px;
}
.hero-ctas {
    display: flex;
    flex-wrap: wrap;
    gap: 0.875rem;
}
.cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--teal);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 4px 20px rgba(13, 148, 136, 0.3);
    transition:
        background 0.2s,
        transform 0.2s,
        box-shadow 0.2s;
}
.cta-primary:hover {
    background: var(--teal-d);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(13, 148, 136, 0.4);
}
.cta-ghost {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--slate-700);
    padding: 0.75rem 1.25rem;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    border: 1.5px solid var(--border);
    transition:
        border-color 0.2s,
        color 0.2s,
        transform 0.2s;
}
.cta-ghost:hover {
    border-color: var(--teal);
    color: var(--teal);
    transform: translateY(-2px);
}
.hero-trust {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.trust-avatars {
    display: flex;
}
.avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
    font-weight: 700;
    color: white;
    border: 2px solid white;
    margin-right: -8px;
}
.av1 {
    background: var(--teal);
}
.av2 {
    background: #2563eb;
}
.av3 {
    background: #7c3aed;
}
.trust-text {
    margin-left: 16px;
}
.trust-stars {
    color: #f59e0b;
    font-size: 0.85rem;
    line-height: 1;
}
.trust-text span {
    font-size: 0.78rem;
    color: var(--slate-500);
    display: block;
    margin-top: 2px;
}

/* ── HERO RIGHT — kidney image ── */
.hero-right {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 560px;
    opacity: 0;
    transform: translateY(24px);
    transition:
        opacity 0.8s 0.3s,
        transform 0.8s 0.3s;
}
.hero-right.live {
    opacity: 1;
    transform: none;
}
.mockup-glow {
    position: absolute;
    width: 480px;
    height: 480px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(13, 148, 136, 0.25) 0%,
        transparent 70%
    );
    pointer-events: none;
}
@keyframes floatMain {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-14px);
    }
}
@keyframes floatSlow {
    0%,
    100% {
        transform: translateY(0) rotate(-1deg);
    }
    50% {
        transform: translateY(-9px) rotate(1deg);
    }
}
@keyframes floatFast {
    0%,
    100% {
        transform: translateY(0) rotate(1deg);
    }
    50% {
        transform: translateY(-16px) rotate(-1deg);
    }
}
.mockup-float {
    animation: floatMain 5s ease-in-out infinite;
}
.mockup-float-slow {
    animation: floatSlow 7s ease-in-out infinite;
}
.mockup-float-fast {
    animation: floatFast 4s ease-in-out infinite;
}
.kidney-wrap {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kidney-img {
    width: min(520px, 100%);
    max-width: 100%;
    filter: drop-shadow(0 24px 80px rgba(13, 148, 136, 0.45))
        drop-shadow(0 0 40px rgba(13, 148, 136, 0.2));
}
.mini-card {
    position: absolute;
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 0.6rem 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
    z-index: 3;
}
.mini-a {
    top: 8%;
    right: -10px;
}
.mini-b {
    bottom: 12%;
    left: -10px;
}
.mini-c {
    top: 52%;
    right: -10px;
}
.mini-icon {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--teal);
}
.mini-icon svg {
    width: 18px;
    height: 18px;
}
.mini-check {
    display: none;
}

.check-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.65);
    font-weight: 500;
}
.check-item svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}
.mini-title {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--navy);
}
.mini-sub {
    font-size: 0.68rem;
    color: var(--slate-500);
}

/* ── STATS BAR ── */
.stats-bar {
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    background: var(--slate-50);
}
.stats-bar-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1.5rem;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
}
@media (min-width: 768px) {
    .stats-bar-inner {
        grid-template-columns: repeat(4, 1fr);
    }
}
.stat-item {
    text-align: center;
}
.stat-val {
    font-size: 2rem;
    font-weight: 800;
    color: var(--teal);
    letter-spacing: -0.04em;
}
.stat-lbl {
    font-size: 0.8rem;
    color: var(--slate-500);
    font-weight: 500;
    margin-top: 0.2rem;
}

/* ── OUR SOLUTION ── */
.solution-section {
    padding: 6rem 1.5rem;
    background: var(--white);
}
.text-teal {
    background: linear-gradient(135deg, var(--teal), #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.solution-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 3.5rem;
    align-items: start;
    margin-top: 3rem;
}
@media (min-width: 900px) {
    .solution-grid {
        grid-template-columns: 1fr 1.3fr;
    }
}
.solution-copy {
    display: flex;
    flex-direction: column;
    gap: 1.75rem;
}
.solution-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}
.sol-icon {
    font-size: 1.35rem;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    background: var(--teal-50);
    border: 1px solid var(--teal-100);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.sol-icon svg {
    width: 22px;
    height: 22px;
    color: var(--teal);
}
.solution-item strong {
    display: block;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 0.35rem;
}
.solution-item p {
    font-size: 0.875rem;
    color: var(--slate-500);
    line-height: 1.65;
    margin: 0;
}
.solution-visual {
    position: relative;
}
.browser-frame {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border);
    box-shadow:
        0 24px 64px rgba(15, 23, 42, 0.12),
        0 8px 24px rgba(15, 23, 42, 0.06);
}
.browser-bar {
    background: #f1f5f9;
    padding: 0.6rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border-bottom: 1px solid var(--border);
}
.b-dot {
    width: 11px;
    height: 11px;
    border-radius: 50%;
    flex-shrink: 0;
}
.b-red {
    background: #ff5f57;
}
.b-yellow {
    background: #ffbd2e;
}
.b-green {
    background: #28c840;
}
.b-url {
    flex: 1;
    background: white;
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 0.25rem 0.75rem;
    font-size: 0.72rem;
    color: var(--slate-500);
    text-align: center;
    margin: 0 0.5rem;
}
.browser-screen {
    background: var(--slate-50);
    min-height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.screen-img {
    width: 100%;
    display: block;
}
.screen-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 3rem;
    color: var(--slate-500);
}
.screen-ph-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}
.screen-placeholder p {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--slate-600);
}
.screen-placeholder span {
    font-size: 0.78rem;
    color: var(--slate-300);
    line-height: 1.6;
}
.screen-placeholder code {
    background: var(--slate-100);
    padding: 0.15rem 0.4rem;
    border-radius: 4px;
    font-size: 0.72rem;
}
.sol-float-badge {
    position: absolute;
    bottom: -18px;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 0.45rem 1.1rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--navy);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
}
.sol-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--teal);
    animation: pulse 2s infinite;
}

/* ── SECTIONS ── */
.section {
    padding: 6rem 1.5rem;
}
.section--slate {
    background: var(--slate-50);
}
.section--teal {
    background: linear-gradient(135deg, var(--teal-d), var(--teal));
}
.section-inner {
    max-width: 1200px;
    margin: 0 auto;
}
.section-inner--narrow {
    max-width: 720px;
}
.section-head {
    text-align: center;
    margin-bottom: 3.5rem;
}
.section-eyebrow {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--teal);
    display: block;
    margin-bottom: 0.75rem;
}
.section-h2 {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    color: var(--navy);
    margin-bottom: 0.875rem;
}
.section-sub {
    font-size: 1rem;
    color: var(--slate-500);
    max-width: 540px;
    margin: 0 auto;
    line-height: 1.7;
}

/* ── PRODUCT ── */
.product-grid {
    display: grid;
    gap: 2rem;
    margin-top: 2rem;
}
@media (min-width: 900px) {
    .product-grid {
        grid-template-columns: 1.2fr 0.9fr;
        align-items: start;
    }
}
.product-copy {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
.product-intro {
    font-size: 1rem;
    color: var(--slate-500);
    line-height: 1.8;
}
.product-pill-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.product-pill {
    background: var(--teal-50);
    color: var(--teal-d);
    border-radius: 999px;
    padding: 0.5rem 1rem;
    font-size: 0.8rem;
    font-weight: 700;
}
.product-highlight {
    background: var(--slate-50);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 1.25rem;
}
.highlight-title {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 1rem;
}
.feature-bar {
    margin-bottom: 1rem;
}
.fb-head {
    display: flex;
    justify-content: space-between;
    font-size: 0.85rem;
    color: var(--slate-600);
    margin-bottom: 0.4rem;
}
.fb-head strong {
    color: var(--navy);
}
.bar {
    background: var(--slate-100);
    border-radius: 999px;
    height: 8px;
    overflow: hidden;
}
.bar span {
    display: block;
    height: 100%;
    background: var(--teal);
    border-radius: 999px;
}
.product-visual {
    display: grid;
    place-items: center;
}
.product-surface-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 1.75rem;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.08);
    width: 100%;
}
.surface-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
}
.surface-tag {
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--teal);
}
.surface-score {
    font-weight: 700;
    color: var(--navy);
}
.surface-line {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    border: 1px solid var(--slate-100);
    padding: 1rem;
    border-radius: 16px;
    margin-bottom: 1.25rem;
}
.line-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--teal);
    flex-shrink: 0;
}
.surface-line strong {
    display: block;
    color: var(--navy);
    font-size: 0.9rem;
}
.surface-line span {
    display: block;
    color: var(--slate-500);
    font-size: 0.8rem;
    margin-top: 2px;
}
.surface-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
    margin-bottom: 1.4rem;
}
.surface-item {
    background: var(--slate-50);
    border-radius: 12px;
    padding: 0.875rem;
}
.surface-item span {
    display: block;
    font-size: 0.75rem;
    color: var(--slate-500);
}
.surface-item strong {
    display: block;
    font-size: 1rem;
    color: var(--navy);
    margin-top: 0.25rem;
    font-weight: 700;
}
.surface-chart > span {
    display: block;
    font-size: 0.85rem;
    color: var(--slate-500);
    margin-bottom: 0.85rem;
}
.chart-bar {
    background: var(--slate-100);
    border-radius: 999px;
    height: 10px;
    overflow: hidden;
    margin-bottom: 0.75rem;
}
.chart-bar span {
    display: block;
    height: 100%;
    background: linear-gradient(135deg, var(--teal), var(--teal-d));
    border-radius: 999px;
}
.features-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
    margin-top: 3rem;
}
@media (min-width: 640px) {
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (min-width: 1024px) {
    .features-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
.feature-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1.75rem;
    transition:
        transform 0.3s,
        box-shadow 0.3s,
        border-color 0.3s;
}
.feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    border-color: var(--teal-100);
}
.feat-icon {
    color: var(--teal);
    margin-bottom: 0.875rem;
}
.feat-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 0.5rem;
}
.feat-desc {
    font-size: 0.875rem;
    color: var(--slate-500);
    line-height: 1.65;
}

/* ── HOW IT WORKS ── */
.steps-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    align-items: center;
}
@media (min-width: 900px) {
    .steps-grid {
        grid-template-columns: 1fr auto 1fr auto 1fr;
    }
}
.step-card {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 1.75rem;
}
.step-card h3 {
    font-size: 1rem;
    font-weight: 700;
    color: white;
    margin: 0.75rem 0 0.5rem;
}
.step-card p {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.75);
    line-height: 1.65;
}
.step-num {
    font-size: 2rem;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.3);
    letter-spacing: -0.04em;
}
.step-arrow {
    font-size: 1.5rem;
    color: rgba(255, 255, 255, 0.4);
    text-align: center;
    display: none;
}
@media (min-width: 900px) {
    .step-arrow {
        display: block;
    }
}

/* ── TESTIMONIALS ── */
.testimonials-grid {
    display: grid;
    gap: 1rem;
}
@media (min-width: 900px) {
    .testimonials-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
.testimonial-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 22px;
    padding: 1.75rem;
    transition:
        transform 0.25s,
        box-shadow 0.25s;
}
.testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
}
.testimonial-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), #2563eb);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    margin-bottom: 1rem;
    font-size: 0.85rem;
}
.testimonial-quote {
    margin-bottom: 1rem;
    color: var(--slate-600);
    line-height: 1.75;
    font-size: 0.9rem;
}
.testimonial-meta strong {
    display: block;
    color: var(--navy);
    margin-bottom: 0.2rem;
    font-size: 0.875rem;
}
.testimonial-meta span {
    color: var(--slate-500);
    font-size: 0.8rem;
}

/* ── PRICING ── */
.billing-toggle {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    justify-content: center;
    margin-top: 1.5rem;
    font-size: 0.875rem;
    color: var(--slate-500);
    font-weight: 500;
}
.tog-active {
    color: var(--navy);
    font-weight: 700;
}
.save-pill {
    font-style: normal;
    background: var(--teal);
    color: white;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 0.15rem 0.45rem;
    border-radius: 999px;
    margin-left: 0.35rem;
}
.tog-switch {
    width: 44px;
    height: 24px;
    border-radius: 999px;
    background: var(--slate-300);
    border: none;
    cursor: pointer;
    position: relative;
    transition: background 0.3s;
}
.tog-switch.on {
    background: var(--teal);
}
.tog-knob {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: white;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.tog-switch.on .tog-knob {
    transform: translateX(20px);
}
.pricing-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    align-items: start;
    margin-top: 2rem;
}
@media (min-width: 900px) {
    .pricing-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
.pricing-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 2rem;
    position: relative;
    transition:
        transform 0.3s,
        box-shadow 0.3s;
}
.pricing-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
}
.pricing-card--pro {
    border: 2px solid var(--teal);
    box-shadow: 0 8px 32px rgba(13, 148, 136, 0.15);
}
.pro-badge {
    position: absolute;
    top: -13px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--teal);
    color: white;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.25rem 0.875rem;
    border-radius: 999px;
    white-space: nowrap;
}
.plan-name {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--navy);
    margin-bottom: 0.35rem;
}
.plan-desc {
    font-size: 0.825rem;
    color: var(--slate-500);
    line-height: 1.5;
    margin-bottom: 1.25rem;
}
.plan-price {
    display: flex;
    align-items: baseline;
    gap: 0.35rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}
.price-num {
    font-size: 2rem;
    font-weight: 800;
    color: var(--navy);
    letter-spacing: -0.04em;
}
.price-per {
    font-size: 0.825rem;
    color: var(--slate-500);
}
.plan-feats {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    margin-bottom: 2rem;
}
.plan-feats li {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.875rem;
    color: var(--slate-700);
}
.plan-feats svg {
    color: var(--teal);
    flex-shrink: 0;
}
.plan-btn {
    display: block;
    text-align: center;
    padding: 0.8rem;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}
.plan-btn--primary {
    background: var(--teal);
    color: white;
    box-shadow: 0 4px 16px rgba(13, 148, 136, 0.3);
}
.plan-btn--primary:hover {
    background: var(--teal-d);
    transform: translateY(-2px);
}
.plan-btn--outline {
    border: 1.5px solid var(--border);
    color: var(--navy);
}
.plan-btn--outline:hover {
    border-color: var(--teal);
    color: var(--teal);
    transform: translateY(-2px);
}
.pricing-note {
    text-align: center;
    color: var(--slate-500);
    font-size: 0.825rem;
    margin-top: 2rem;
}

/* ── FAQ ── */
.faq-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.faq-item {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
}
.faq-btn {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.25rem 1.5rem;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--navy);
    text-align: left;
    font-family: var(--font);
    transition: color 0.2s;
}
.faq-btn:hover {
    color: var(--teal);
}
.faq-icon {
    flex-shrink: 0;
    transition: transform 0.3s;
    color: var(--slate-500);
}
.faq-icon.rotated {
    transform: rotate(180deg);
    color: var(--teal);
}
.faq-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
}
.faq-body.open {
    max-height: 240px;
}
.faq-body p {
    padding: 0 1.5rem 1.25rem;
    font-size: 0.875rem;
    color: var(--slate-500);
    line-height: 1.7;
}

/* ── CONTACT ── */
.contact-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
}
.contact-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 640px) {
    .form-row {
        grid-template-columns: 1fr 1fr;
    }
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}
.form-group label {
    font-size: 0.825rem;
    font-weight: 600;
    color: var(--slate-700);
}
.form-group input,
.form-group textarea {
    padding: 0.7rem 1rem;
    background: var(--slate-50);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    color: var(--navy);
    font-size: 0.9rem;
    font-family: var(--font);
    outline: none;
    transition:
        border-color 0.2s,
        box-shadow 0.2s;
}
.form-group input::placeholder,
.form-group textarea::placeholder {
    color: var(--slate-300);
}
.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    background: white;
}
.form-group textarea {
    resize: vertical;
    min-height: 100px;
}
.submit-btn {
    width: 100%;
    justify-content: center;
    border: none;
    cursor: pointer;
    font-family: var(--font);
}

/* ── CTA BANNER ── */
.cta-banner {
    background: linear-gradient(135deg, var(--navy), #1e3a5f);
    padding: 5rem 1.5rem;
    text-align: center;
}
.cta-banner-inner {
    max-width: 640px;
    margin: 0 auto;
}
.cta-banner h2 {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    color: white;
    margin-bottom: 1rem;
    letter-spacing: -0.03em;
}
.cta-banner p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.05rem;
    line-height: 1.65;
    margin-bottom: 2rem;
}
.cta-banner-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 0.875rem;
    justify-content: center;
    margin-bottom: 1.75rem;
}
.cta-ghost-white {
    display: inline-flex;
    align-items: center;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    border: 1.5px solid rgba(255, 255, 255, 0.3);
    transition: background 0.2s;
}
.cta-ghost-white:hover {
    background: rgba(255, 255, 255, 0.1);
}
.cta-checks {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
}
.cta-checks span {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.55);
}

/* ── FOOTER ── */
.footer {
    background: var(--slate-50);
    border-top: 1px solid var(--border);
    padding: 3.5rem 1.5rem 1.5rem;
}
.footer-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 2.5rem;
    margin-bottom: 2.5rem;
}
@media (min-width: 768px) {
    .footer-inner {
        grid-template-columns: 2fr 1fr 1fr 1fr;
    }
}
.footer-brand p {
    font-size: 0.875rem;
    color: var(--slate-500);
    line-height: 1.6;
    max-width: 260px;
    margin-top: 0.5rem;
}
.footer-col {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}
.footer-col h4 {
    font-size: 0.825rem;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 0.25rem;
}
.footer-col a {
    font-size: 0.825rem;
    color: var(--slate-500);
    text-decoration: none;
    transition: color 0.2s;
}
.footer-col a:hover {
    color: var(--teal);
}
.footer-bottom {
    max-width: 1200px;
    margin: 0 auto;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border);
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.78rem;
    color: var(--slate-500);
}

/* ── SCROLL REVEAL ── */
[data-reveal] {
    opacity: 0;
    transform: translateY(28px);
    transition:
        opacity 0.65s ease,
        transform 0.65s ease;
}
[data-reveal].in-view {
    opacity: 1;
    transform: none;
}

/* ── A11Y ── */
a:focus-visible,
button:focus-visible {
    outline: 2px solid var(--teal);
    outline-offset: 2px;
    border-radius: 4px;
}
@media (prefers-reduced-motion: reduce) {
    [data-reveal],
    .hero-right,
    .kidney-wrap,
    .mockup-float,
    .mockup-float-slow,
    .mockup-float-fast,
    .blob-a,
    .blob-b,
    .badge-dot,
    .sol-badge-dot {
        animation: none !important;
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
    }
}
</style>
