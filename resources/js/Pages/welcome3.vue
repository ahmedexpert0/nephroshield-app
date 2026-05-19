<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

// Services data
const services = [
    {
        title: "AI-Powered Analysis",
        desc: "Our deep learning model trained on 50,000+ patient records detects CKD across 5 stages with 97.4% accuracy from routine lab results.",
        icon: "🧠",
        color: "from-[#2563EB] to-[#0D9488]",
        bgImage: "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=600&fit=crop"
    },
    {
        title: "Early Stage Detection",
        desc: "Identify CKD at Stage 1–2 when intervention is most effective. Prevent progression to dialysis for thousands of patients annually.",
        icon: "⏰",
        color: "from-[#10B981] to-[#0D9488]",
        bgImage: "https://images.unsplash.com/photo-1579154204601-01588f351e67?w=800&h=600&fit=crop"
    },
    {
        title: "No Extra Tests Needed",
        desc: "Works entirely from standard blood and urine panels — creatinine, GFR, albumin. Zero additional cost or patient burden.",
        icon: "✅",
        color: "from-[#F59E0B] to-[#10B981]",
        bgImage: "https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=800&h=600&fit=crop"
    },
    {
        title: "EHR Integration",
        desc: "Connects seamlessly with Epic, Cerner, and HL7 FHIR-compliant systems. Deployed inside your existing clinical workflow.",
        icon: "🔗",
        color: "from-[#8B5CF6] to-[#2563EB]",
        bgImage: "https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800&h=600&fit=crop"
    },
    {
        title: "Explainable Results",
        desc: "Every prediction comes with a transparent report showing which biomarkers drove the result — built for clinical trust.",
        icon: "📊",
        color: "from-[#2563EB] to-[#0D9488]",
        bgImage: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=600&fit=crop"
    },
    {
        title: "HIPAA & GDPR Ready",
        desc: "End-to-end encryption, on-premise deployment options, and full audit trails. Patient data never leaves your infrastructure.",
        icon: "🔒",
        color: "from-[#0D9488] to-[#10B981]",
        bgImage: "https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800&h=600&fit=crop"
    },
];

// Stats data
const stats = [
    { value: "97.4%", label: "Accuracy Rate", icon: "📈" },
    { value: "50K+", label: "Patient Records", icon: "📊" },
    { value: "5", label: "CKD Stages Detected", icon: "🔍" },
    { value: "45%", label: "Dialysis Reduction", icon: "💊" },
];

// Blog posts
const blogs = [
    {
        title: "The Future of Kidney Disease Detection",
        excerpt: "How AI is revolutionizing early CKD diagnosis and saving millions of lives worldwide.",
        image: "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=600&fit=crop",
        date: "March 5, 2026",
        category: "Research",
    },
    {
        title: "Understanding the 5 Stages of CKD",
        excerpt: "A comprehensive guide to chronic kidney disease progression and intervention strategies.",
        image: "https://images.unsplash.com/photo-1579154204601-01588f351e67?w=800&h=600&fit=crop",
        date: "March 1, 2026",
        category: "Education",
    },
    {
        title: "Case Study: Early Detection Success",
        excerpt: "How one hospital reduced dialysis rates by 45% using NephroScan's AI platform.",
        image: "https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=800&h=600&fit=crop",
        date: "February 28, 2026",
        category: "Case Study",
    },
];

// FAQ data
const faqs = [
    { 
        q: "What input data does the model require?", 
        a: "The model uses standard lab values: serum creatinine, eGFR, urine albumin-to-creatinine ratio, BUN, hemoglobin, and optionally blood pressure readings. All available from a routine metabolic panel." 
    },
    { 
        q: "How was the model validated?", 
        a: "We validated on a multicenter dataset of 12,000 patients across 4 hospitals, achieving 97.4% accuracy, 0.96 AUC, and 94.2% sensitivity for early-stage (G1–G2) detection." 
    },
    { 
        q: "Can it integrate with our hospital system?", 
        a: "Yes. We offer HL7 FHIR R4 API, Epic App Orchard certified integration, and Cerner SMART on FHIR support. On-premise Docker deployment is also available." 
    },
    { 
        q: "Is it cleared for clinical use?", 
        a: "We are currently in the FDA Breakthrough Device pathway and CE marking process. The tool is available as a clinical decision support aid in research and pilot programs." 
    },
];

// Contact form
const contactForm = ref({
    name: '',
    email: '',
    subject: '',
    message: ''
});

const submitContact = () => {
    console.log('Form submitted:', contactForm.value);
    alert('Thank you for your message! We will get back to you soon.');
    contactForm.value = { name: '', email: '', subject: '', message: '' };
};

const openFaq = ref(null);
const toggle = (i) => { openFaq.value = openFaq.value === i ? null : i; };

// Animation states
const animatedElements = ref({});
const visibleSections = ref(new Set());
const scrollProgress = ref(0);
const prefersReducedMotion = ref(false);
const activeStickySection = ref('hero');

onMounted(() => {
    prefersReducedMotion.value = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root = document.documentElement;

    // Section visibility: trigger when ~8% visible so animation starts before section is fully in view (better UX)
    const observerOpts = {
        threshold: [0.02, 0.08, 0.15, 0.25],
        rootMargin: '0px 0px -60px 0px',
    };
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const section = entry.target.id;
                const ratio = entry.intersectionRatio;
                if (ratio >= 0.08) {
                    visibleSections.value.add(section);
                    animatedElements.value[section] = true;
                    entry.target.classList.add('section-visible');
                    entry.target.dataset.visible = '1';
                } else if (ratio < 0.02) {
                    visibleSections.value.delete(section);
                    animatedElements.value[section] = false;
                    entry.target.classList.remove('section-visible');
                    entry.target.dataset.visible = '0';
                }
            });
        },
        observerOpts
    );

    // Sticky scroll detection
    const stickyObserverOpts = {
        threshold: [0, 0.25, 0.5, 0.75, 1],
        rootMargin: '-20% 0px -50% 0px',
    };
    const stickyObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const section = entry.target.id;
                    if (section) {
                        activeStickySection.value = section;
                    }
                }
            });
        },
        stickyObserverOpts
    );

    // Scroll progress (0–1) for progress bar and section parallax
    let ticking = false;
    const updateScroll = () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                const scrollY = window.scrollY;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const progress = docHeight > 0 ? Math.min(scrollY / docHeight, 1) : 0;
                scrollProgress.value = progress;
                root.style.setProperty('--scroll-progress', String(progress));

                // Section progress for parallax (each section gets 0–1 as it passes through viewport)
                ['hero', 'services', 'blogs', 'faq', 'contact', 'cta'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const rect = el.getBoundingClientRect();
                    const vh = window.innerHeight;
                    const sectionTop = rect.top;
                    const sectionHeight = rect.height;
                    // progress: 0 when section top at bottom of viewport, 1 when section bottom at top of viewport
                    let sectionProgress = 0;
                    if (sectionHeight + vh > 0) {
                        sectionProgress = 1 - (sectionTop / (vh + sectionHeight));
                        sectionProgress = Math.max(0, Math.min(1, sectionProgress));
                    }
                    el.style.setProperty('--section-progress', String(sectionProgress));
                });

                // Legacy parallax elements
                document.querySelectorAll('.parallax').forEach((el) => {
                    const speed = parseFloat(el.getAttribute('data-speed')) || 0.5;
                    el.style.transform = `translateY(${scrollY * speed}px)`;
                });
                ticking = false;
            });
            ticking = true;
        }
    };

    ['hero', 'services', 'blogs', 'faq', 'contact', 'cta'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) {
            observer.observe(el);
            stickyObserver.observe(el);
        }
    });

    updateScroll();
    window.addEventListener('scroll', updateScroll, { passive: true });
    window.addEventListener('resize', updateScroll, { passive: true });

    return () => {
        window.removeEventListener('scroll', updateScroll);
        window.removeEventListener('resize', updateScroll);
        observer.disconnect();
        stickyObserver.disconnect();
    };
});
</script>

<template>
    <Head title="NephroScan — AI-Powered CKD Detection" />

    <div class="min-h-screen bg-[#1ca5d6] relative overflow-x-hidden scroll-animation-root" style="font-family: 'Inter', sans-serif;">
        <!-- Scroll progress bar (UX: shows reading progress) -->
        <div class="scroll-progress-bar" role="presentation" aria-hidden="true"></div>

        <!-- Sticky Scroll Navigation Indicator -->
        <div class="sticky-nav-indicator" :class="`active-${activeStickySection}`">
            <div class="sticky-nav-dot" v-for="section in ['hero', 'services', 'blogs', 'faq', 'contact', 'cta']" :key="section" :class="{ active: activeStickySection === section }"></div>
        </div>

        <!-- Subtle Background Elements -->
        <div class="fixed inset-0 pointer-events-none z-0">
            <div class="absolute top-20 left-10 w-72 h-72 bg-[#1ca5d6]/20 rounded-full blur-3xl animate-float-slow" data-speed="0.3"></div>
            <div class="absolute top-1/3 right-20 w-64 h-64 bg-[#0d8bc6]/20 rounded-full blur-3xl animate-float-medium" data-speed="0.2"></div>
            <div class="absolute bottom-40 left-1/4 w-56 h-56 bg-[#1cb0e6]/20 rounded-full blur-3xl animate-float-fast" data-speed="0.4"></div>
            <div class="absolute bottom-20 right-1/3 w-48 h-48 bg-[#1ca5d6]/30 rounded-full blur-3xl animate-pulse" data-speed="0.1"></div>
        </div>

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-gray-900 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-md">
                            <span class="text-[#2563EB] font-bold text-lg">N</span>
                        </div>
                        <span class="text-xl font-bold text-white">NephroScan</span>
                    </div>

                    <!-- Nav Links -->
                    <div class="hidden md:flex items-center gap-6 text-sm font-medium text-white">
                        <a href="#hero" class="hover-link py-2">Home</a>
                        <a href="#services" class="hover-link py-2">Services</a>
                        <a href="#blogs" class="hover-link py-2">Blogs</a>
                        <a href="#faq" class="hover-link py-2">FAQ</a>
                        <a href="#contact" class="hover-link py-2">Contact</a>
                    </div>

                    <!-- Auth Buttons -->
                    <nav v-if="canLogin" class="flex items-center gap-3">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="hover-btn rounded-lg px-4 py-2 text-sm font-medium text-[#1ca5d6] bg-white shadow-md"
                        >
                            Dashboard
                        </Link>
                        <template v-else>
                            <Link :href="route('login')" class="hover-link rounded-lg px-4 py-2 text-sm font-medium text-white border border-white/30 hover:bg-white/10">
                                Log in
                            </Link>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="hover-btn rounded-lg px-4 py-2 text-sm font-medium text-[#1ca5d6] bg-white shadow-md"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </div>
            </div>
        </nav>

        <!-- Hero Section with Background Image -->
        <section id="hero" class="relative z-10 pt-32 pb-20 px-4 section-sticky" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), url('https://images.pexels.com/photos/4021775/pexels-photo-4021775.jpeg'); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-6xl mx-auto text-center relative z-10">
                <div class="space-y-6 scroll-reveal-spring" style="animation-delay: 0s">
                    <h1 class="text-5xl md:text-6xl font-bold text-white leading-tight drop-shadow-lg">
                        Detect Chronic Kidney Disease
                        <span class="bg-gradient-to-r from-[#ffffff] to-[#e0e0e0] bg-clip-text text-transparent">Before It's Too Late</span>
                    </h1>
                    <p class="text-xl text-white max-w-3xl mx-auto leading-relaxed drop-shadow-md">
                        AI-powered early detection with 97.4% accuracy using standard lab results. 
                        No extra tests, no additional costs — just smarter healthcare.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-8">
                        <Link
                            :href="canRegister ? route('register') : route('login')"
                            class="hover-btn hover-btn-pop hover-glow px-8 py-4 bg-gradient-to-r from-[#1ca5d6] to-[#0d8bc6] text-white font-semibold rounded-xl shadow-lg"
                        >
                            Get Started Free
                        </Link>
                        <a
                            href="#services"
                            class="hover-btn px-8 py-4 border-2 border-white/50 text-white font-semibold rounded-xl bg-white/10 backdrop-blur-sm"
                        >
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Stats Preview -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 max-w-4xl mx-auto">
                    <div
                        v-for="(stat, index) in stats"
                        :key="index"
                        class="scroll-reveal-stagger hover-card hover-card-float text-center p-6 bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100"
                        :style="{ animationDelay: (index * 0.1) + 0.2 + 's' }"
                    >
                        <div class="text-3xl font-bold text-black mb-2">{{ stat.value }}</div>
                        <div class="text-black text-sm">{{ stat.label }}</div>
                        <div class="hover-icon-bounce text-2xl mt-2 text-[#1ca5d6]">{{ stat.icon }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section with Background Image and 3D Flip Cards -->
        <section id="services" class="py-20 px-4 bg-gray-900/95 relative section-sticky" style="background-image: linear-gradient(rgba(17, 24, 39, 0.9), rgba(17, 24, 39, 0.85)), url('https://images.pexels.com/photos/1714208/pexels-photo-1714208.jpeg'); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-6xl mx-auto scroll-parallax-inner relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 scroll-reveal-elastic" style="animation-delay: 0s">How It Works</h2>
                    <p class="text-lg text-white max-w-2xl mx-auto scroll-reveal-smooth" style="animation-delay: 0.1s">
                        Our AI platform integrates seamlessly into your clinical workflow, providing instant insights without disruption.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="(service, index) in services"
                        :key="index"
                        class="scene-3d"
                    >
                        <div
                            :class="index % 2 === 0 ? 'scroll-reveal-stagger-left' : 'scroll-reveal-stagger-right'"
                            class="card-3d"
                            :style="{ animationDelay: (index * 0.07) + 0.2 + 's' }"
                        >
                            <div class="card-3d-front p-8 rounded-2xl border border-gray-200 bg-white shadow-lg transition-all duration-500 hover:border-teal-200">
                                <div class="hover-icon-bounce w-16 h-16 rounded-xl mb-6 flex items-center justify-center text-2xl shadow-lg" :class="service.color + ' text-white'">
                                    {{ service.icon }}
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ service.title }}</h3>
                                <p class="text-black leading-relaxed">{{ service.desc }}</p>
                            </div>
                            <div class="card-3d-back p-8 rounded-2xl bg-gradient-to-br" :class="service.color">
                                <div class="flex flex-col items-center justify-center h-full text-center text-white">
                                    <div class="text-4xl mb-4">{{ service.icon }}</div>
                                    <h3 class="text-xl font-bold mb-3">{{ service.title }}</h3>
                                    <p class="text-sm opacity-90">{{ service.desc }}</p>
                                    <div class="mt-6 w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                                        <span class="text-xl">→</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section with Background Image -->
        <section id="blogs" class="py-20 px-4 relative section-sticky" style="background-image: linear-gradient(rgba(28, 165, 214, 0.85), rgba(28, 165, 214, 0.8)), url('https://images.pexels.com/photos/236380/pexels-photo-236380.jpeg'); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-6xl mx-auto scroll-parallax-inner relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 scroll-reveal-smooth" style="animation-delay: 0s">Latest Insights</h2>
                    <p class="text-lg text-white max-w-2xl mx-auto scroll-reveal-smooth" style="animation-delay: 0.1s">
                        Stay updated with the latest developments in kidney disease detection and AI healthcare.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div
                        v-for="(blog, index) in blogs"
                        :key="index"
                        class="scroll-reveal-stagger-scale hover-card bg-white rounded-2xl overflow-hidden shadow-lg transform transition-all duration-500 hover:scale-105 hover:shadow-2xl"
                        :style="{ animationDelay: (index * 0.12) + 0.18 + 's' }"
                    >
                        <div class="hover-img-zoom w-full h-48">
                            <img :src="blog.image" :alt="blog.title" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <span class="text-sm font-medium text-[#1ca5d6]">{{ blog.category }}</span>
                            <h3 class="text-xl font-semibold text-gray-900 mt-2 mb-3">{{ blog.title }}</h3>
                            <p class="text-black text-sm">{{ blog.excerpt }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-sm text-black">{{ blog.date }}</span>
                                <span class="hover-link inline-block cursor-default text-[#1ca5d6] font-medium">Read →</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section with Background Image -->
        <section id="faq" class="py-20 px-4 bg-gray-900/95 relative section-sticky" style="background-image: linear-gradient(rgba(17, 24, 39, 0.92), rgba(17, 24, 39, 0.88)), url('https://images.pexels.com/photos/3844581/pexels-photo-3844581.jpeg'); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-4xl mx-auto scroll-parallax-inner relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 scroll-reveal-clip" style="animation-delay: 0s">Frequently Asked Questions</h2>
                    <p class="text-lg text-white max-w-2xl mx-auto scroll-reveal-smooth" style="animation-delay: 0.1s">
                        Everything you need to know about our AI-powered kidney disease detection platform.
                    </p>
                </div>

                <div class="space-y-4">
                    <div
                        v-for="(faq, index) in faqs"
                        :key="index"
                        class="scroll-reveal-stagger-rotate hover-card bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-gray-200 shadow-sm"
                        :style="{ animationDelay: (index * 0.08) + 0.2 + 's' }"
                    >
                        <button
                            type="button"
                            @click="toggle(index)"
                            class="hover-faq flex items-center justify-between w-full text-left text-lg font-semibold text-gray-900 rounded-lg py-1 -mx-1 px-1"
                        >
                            <span>{{ faq.q }}</span>
                            <span class="text-[#1ca5d6] transform transition-transform duration-300" :class="{ 'rotate-180': openFaq === index }">{{ openFaq === index ? '−' : '+' }}</span>
                        </button>
                        <div v-if="openFaq === index" class="mt-4 text-gray-600">
                            {{ faq.a }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section with Background Image -->
        <section id="contact" class="py-20 px-4 relative section-sticky" style="background-image: linear-gradient(rgba(28, 165, 214, 0.88), rgba(28, 165, 214, 0.82)), url('https://media.istockphoto.com/id/1494104649/photo/ai-chatbot-artificial-intelligence-digital-concept.jpg?b=1&s=612x612&w=0&k=20&c=cUerJsSIULTLDjcXXP8asl1Wd9AOTvIcEI4l0IMeC9M='); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-4xl mx-auto scroll-parallax-inner relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 scroll-reveal-elastic" style="animation-delay: 0s">Get In Touch</h2>
                    <p class="text-lg text-white max-w-2xl mx-auto scroll-reveal-smooth" style="animation-delay: 0.1s">
                        Ready to transform kidney care? Contact us for a demo or more information.
                    </p>
                </div>

                <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-8 border border-gray-200 shadow-md scroll-reveal-scale" style="animation-delay: 0.25s">
                    <form @submit.prevent="submitContact" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="scroll-reveal-stagger-left" style="animation-delay: 0.35s">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input 
                                    v-model="contactForm.name" 
                                    type="text" 
                                    class="hover-input-lift w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1ca5d6] focus:border-transparent"
                                    placeholder="Your name"
                                    required
                                >
                            </div>
                            <div class="scroll-reveal-stagger-right" style="animation-delay: 0.4s">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input 
                                    v-model="contactForm.email" 
                                    type="email" 
                                    class="hover-input-lift w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1ca5d6] focus:border-transparent"
                                    placeholder="your@email.com"
                                    required
                                >
                            </div>
                        </div>
                        <div class="scroll-reveal-stagger" style="animation-delay: 0.45s">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input 
                                v-model="contactForm.subject" 
                                type="text" 
                                class="hover-input-lift w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1ca5d6] focus:border-transparent"
                                placeholder="What's this about?"
                                required
                            >
                        </div>
                        <div class="scroll-reveal-stagger" style="animation-delay: 0.5s">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea 
                                v-model="contactForm.message" 
                                rows="4" 
                                class="hover-input-lift w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1ca5d6] focus:border-transparent"
                                placeholder="Tell us more about your needs..."
                                required
                            ></textarea>
                        </div>
                        <button
                            type="submit"
                            class="hover-btn hover-btn-pop hover-glow w-full bg-gradient-to-r from-[#1ca5d6] to-[#0d8bc6] text-white font-semibold py-3 rounded-xl scroll-reveal-stagger-rotate"
                            style="animation-delay: 0.6s"
                        >
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- CTA Section with Background Image -->
        <section id="cta" class="py-20 px-4 bg-gray-900/95 relative section-sticky" style="background-image: linear-gradient(rgba(17, 24, 39, 0.9), rgba(17, 24, 39, 0.85)), url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1600&h=900&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
            <div class="max-w-4xl mx-auto text-center scroll-parallax-inner relative z-10">
                <h2 class="text-4xl font-bold text-white mb-6 scroll-reveal-elastic" style="animation-delay: 0s">Ready to Transform Kidney Care?</h2>
                <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto scroll-reveal-smooth" style="animation-delay: 0.12s">
                    Join hundreds of healthcare providers already using NephroScan to detect CKD earlier and save lives.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link
                        :href="canRegister ? route('register') : route('login')"
                        class="hover-btn hover-glow-pulse scroll-reveal-stagger-scale px-8 py-4 bg-white text-[#1ca5d6] font-semibold rounded-xl shadow-lg"
                        style="animation-delay: 0.3s"
                    >
                        Start Free Trial
                    </Link>
                    <a
                        href="#contact"
                        class="hover-btn scroll-reveal-stagger-scale px-8 py-4 border-2 border-white/40 text-white font-semibold rounded-xl hover:bg-white/10"
                        style="animation-delay: 0.4s"
                    >
                        Schedule Demo
                    </a>
                </div>

                <div class="mt-10 text-blue-100 text-sm scroll-reveal-stagger" style="animation-delay: 0.5s">
                    ✓ No credit card required • ✓ Setup in minutes • ✓ 24/7 Support
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-[#1ca5d6] to-[#0d8bc6] flex items-center justify-center">
                                <span class="text-white font-bold text-lg">N</span>
                            </div>
                            <span class="text-xl font-bold">NephroScan</span>
                        </div>
                        <p class="text-gray-400 text-sm">
                            AI-powered early detection for chronic kidney disease.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-semibold mb-4">Product</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover-footer-link">Features</a></li>
                            <li><a href="#" class="hover-footer-link">Pricing</a></li>
                            <li><a href="#" class="hover-footer-link">Case Studies</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-semibold mb-4">Resources</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover-footer-link">Documentation</a></li>
                            <li><a href="#" class="hover-footer-link">Blog</a></li>
                            <li><a href="#" class="hover-footer-link">Support</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-semibold mb-4">Company</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover-footer-link">About</a></li>
                            <li><a href="#" class="hover-footer-link">Careers</a></li>
                            <li><a href="#" class="hover-footer-link">Contact</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                    © 2026 NephroScan. All rights reserved. Built with Laravel {{ laravelVersion }} and PHP {{ phpVersion }}
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
/* Enhanced Custom Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px) rotate(-2deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px) rotate(2deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0);
    }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3) rotate(-10deg);
    }
    40% {
        transform: scale(1.1) rotate(5deg);
    }
    60% {
        transform: scale(0.95) rotate(-2deg);
    }
    80% {
        transform: scale(1.05) rotate(1deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
}

@keyframes floatSlow {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    33% {
        transform: translateY(-25px) rotate(3deg);
    }
    66% {
        transform: translateY(-15px) rotate(-2deg);
    }
}

@keyframes floatMedium {
    0%, 100% {
        transform: translateY(0px) scale(1);
    }
    50% {
        transform: translateY(-20px) scale(1.05);
    }
}

@keyframes floatFast {
    0%, 100% {
        transform: translateY(0px);
    }
    25% {
        transform: translateY(-12px) rotate(2deg);
    }
    75% {
        transform: translateY(-8px) rotate(-1deg);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px) scale(1.1);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 0 20px rgba(13, 148, 136, 0.3);
    }
    50% {
        box-shadow: 0 0 40px rgba(37, 99, 235, 0.5), 0 0 60px rgba(16, 185, 129, 0.3);
    }
}

@keyframes shimmer {
    0% {
        background-position: -200% 0;
    }
    100% {
        background-position: 200% 0;
    }
}

@keyframes wave {
    0%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(5deg);
    }
    75% {
        transform: rotate(-5deg);
    }
}

@keyframes typewriter {
    from {
        width: 0;
    }
    to {
        width: 100%;
    }
}

@keyframes blink {
    0%, 50% {
        border-color: transparent;
    }
    51%, 100% {
        border-color: #2563EB;
    }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

/* Hover: animated shadow + transform */
@keyframes hoverShadowExpand {
    0% {
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.06), 0 2px 4px -2px rgb(0 0 0 / 0.04);
        transform: translateY(0) scale(1);
    }
    100% {
        box-shadow:
            0 25px 50px -12px rgba(13, 148, 136, 0.25),
            0 12px 24px -8px rgba(13, 148, 136, 0.18),
            0 0 0 1px rgba(13, 148, 136, 0.08);
        transform: translateY(-8px) scale(1.02);
    }
}

@keyframes hoverCardFloat {
    0%, 100% {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 40px -12px rgba(13, 148, 136, 0.2), 0 8px 16px -8px rgba(0, 0, 0, 0.08);
    }
    50% {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 28px 56px -14px rgba(13, 148, 136, 0.28), 0 12px 24px -8px rgba(0, 0, 0, 0.1);
    }
}

@keyframes hoverBtnPop {
    0% { transform: translateY(0) scale(1); }
    40% { transform: translateY(-4px) scale(1.05); }
    70% { transform: translateY(-2px) scale(1.02); }
    100% { transform: translateY(-3px) scale(1.03); }
}

@keyframes hoverGlowPulse {
    0%, 100% {
        box-shadow: 0 0 20px rgba(13, 148, 136, 0.2), 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    50% {
        box-shadow: 0 0 32px rgba(13, 148, 136, 0.35), 0 14px 28px -6px rgba(0, 0, 0, 0.12);
    }
}

@keyframes hoverIconBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}

@keyframes hoverImgZoom {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}

/* 3D Flip Card Animation */
.scene-3d {
    perspective: 1000px;
    height: 100%;
}

.card-3d {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 320px;
    transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    transform-style: preserve-3d;
    cursor: pointer;
}

.card-3d:hover {
    transform: rotateY(180deg);
}

.card-3d-front,
.card-3d-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    border-radius: 1rem;
    overflow: hidden;
}

.card-3d-front {
    transform: rotateY(0deg);
}

.card-3d-back {
    transform: rotateY(180deg);
    background: linear-gradient(135deg, #2563EB, #0D9488);
}

/* Sticky Scroll Sections */
.section-sticky {
    position: relative;
    min-height: 100vh;
    scroll-snap-align: start;
}

html {
    scroll-snap-type: y proximity;
    scroll-behavior: smooth;
}

/* Sticky Navigation Indicator */
.sticky-nav-indicator {
    position: fixed;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 100;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
    padding: 12px 8px;
    border-radius: 40px;
    transition: all 0.3s ease;
}

.sticky-nav-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transition: all 0.3s ease;
}

.sticky-nav-dot.active {
    width: 24px;
    background: white;
    box-shadow: 0 0 12px rgba(28, 165, 214, 0.6);
}

/* Enhanced Animation Classes */
.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
    opacity: 0;
}

.animate-slide-in-left {
    animation: slideInLeft 0.8s ease-out forwards;
    opacity: 0;
}

.animate-slide-in-right {
    animation: slideInRight 0.8s ease-out forwards;
    opacity: 0;
}

.animate-bounce-in {
    animation: bounceIn 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    opacity: 0;
}

.animate-float-slow {
    animation: floatSlow 6s ease-in-out infinite;
}

.animate-float-medium {
    animation: floatMedium 4s ease-in-out infinite;
}

.animate-float-fast {
    animation: floatFast 3s ease-in-out infinite;
}

.animate-slide-down {
    animation: slideDown 0.6s ease-out forwards;
    opacity: 0;
}

.animate-pulse-glow {
    animation: pulseGlow 2s ease-in-out infinite;
}

.animate-shimmer {
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    background-size: 200% 100%;
    animation: shimmer 2s infinite;
}

.animate-wave {
    animation: wave 2s ease-in-out infinite;
    transform-origin: center;
}

.animate-typewriter {
    overflow: hidden;
    border-right: 2px solid #2563EB;
    white-space: nowrap;
    animation: typewriter 3s steps(40) forwards, blink 1s infinite;
}

.animate-fade-in {
    animation: fadeInUp 0.3s ease-out forwards;
    opacity: 0;
}

.animate-bounce {
    animation: bounceIn 1s ease-out infinite;
}

.animate-stagger-delay:nth-child(1) { animation-delay: 0.1s; }
.animate-stagger-delay:nth-child(2) { animation-delay: 0.2s; }
.animate-stagger-delay:nth-child(3) { animation-delay: 0.3s; }
.animate-stagger-delay:nth-child(4) { animation-delay: 0.4s; }
.animate-stagger-delay:nth-child(5) { animation-delay: 0.5s; }
.animate-stagger-delay:nth-child(6) { animation-delay: 0.6s; }

.animate-visible {
    opacity: 1 !important;
    transform: none !important;
}

/* ========== Hover: animation + shadow + transform ========== */
.hover-lift {
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease, filter 0.25s ease;
}

.hover-lift:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow:
        0 24px 48px -12px rgba(13, 148, 136, 0.22),
        0 12px 24px -8px rgba(13, 148, 136, 0.12),
        0 0 0 1px rgba(13, 148, 136, 0.06) !important;
    filter: brightness(1.02);
}

.hover-card {
    transition: transform 0.4s cubic-bezier(0.34, 1.2, 0.64, 1), box-shadow 0.4s ease;
}

.hover-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow:
        0 28px 56px -14px rgba(13, 148, 136, 0.22),
        0 14px 28px -10px rgba(0, 0, 0, 0.1),
        0 0 0 1px rgba(13, 148, 136, 0.08) !important;
}

.hover-card-float:hover {
    animation: hoverCardFloat 2s ease-in-out infinite;
}

.hover-btn {
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
}

.hover-btn:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow:
        0 12px 28px -8px rgba(13, 148, 136, 0.35),
        0 0 24px -4px rgba(13, 148, 136, 0.2) !important;
}

.hover-btn-pop:hover {
    animation: hoverBtnPop 0.5s ease-out forwards;
}

.hover-glow {
    transition: box-shadow 0.4s ease, filter 0.3s ease, transform 0.3s ease;
}

.hover-glow:hover {
    box-shadow:
        0 0 28px rgba(13, 148, 136, 0.3),
        0 0 56px rgba(13, 148, 136, 0.15),
        0 10px 30px -10px rgba(13, 148, 136, 0.2) !important;
    filter: brightness(1.05);
    transform: translateY(-2px);
}

.hover-glow-pulse:hover {
    animation: hoverGlowPulse 1.5s ease-in-out infinite;
}

.hover-link {
    transition: color 0.2s ease, transform 0.25s ease;
}

.hover-link:hover {
    transform: translateY(-2px);
    color: #0d9488 !important;
}

.hover-faq {
    transition: color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-faq:hover {
    color: #0d9488 !important;
    transform: translateX(4px);
}

.hover-icon-bounce {
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.hover-card:hover .hover-icon-bounce,
.hover-lift:hover .hover-icon-bounce {
    animation: hoverIconBounce 0.6s ease-out;
}

.hover-img-zoom {
    overflow: hidden;
}

.hover-img-zoom img,
.hover-img-zoom > img {
    transition: transform 0.6s cubic-bezier(0.34, 1.2, 0.64, 1);
}

.hover-img-zoom:hover img,
.hover-img-zoom:hover > img {
    transform: scale(1.1);
}

.hover-shake {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-shake:hover {
    animation: shake 0.5s ease-in-out;
}

.hover-footer-link {
    transition: color 0.2s ease, transform 0.2s ease;
}

.hover-footer-link:hover {
    color: #0d9488 !important;
    transform: translateX(4px);
}

.hover-input-lift {
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.2s ease;
}

.hover-input-lift:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px -2px rgba(13, 148, 136, 0.12);
}

/* Shadow animation keyframes */
@keyframes shadowPulse {
    0%, 100% {
        box-shadow: 0 15px 35px rgba(37, 99, 235, 0.25);
        transform: translateY(-4px) scale(1.02);
    }
    50% {
        box-shadow: 
            0 25px 55px rgba(37, 99, 235, 0.45),
            0 15px 35px rgba(37, 99, 235, 0.35) !important;
        transform: translateY(-6px) scale(1.03);
    }
}

@keyframes shadowFloat {
    0%, 100% {
        box-shadow: 0 20px 45px rgba(37, 99, 235, 0.3);
        transform: translateY(-8px) scale(1.02);
    }
    50% {
        box-shadow: 
            0 35px 70px rgba(37, 99, 235, 0.45),
            0 20px 40px rgba(37, 99, 235, 0.35) !important;
        transform: translateY(-12px) scale(1.04);
    }
}

/* Smooth transitions */
* {
    transition-property: color, background-color, border-color, transform, box-shadow, opacity;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

/* ========== Advanced scroll-triggered reveal (replays every time section enters view) ========== */

/* Keyframes: rich entrance effects */
@keyframes revealUp {
    from {
        opacity: 0;
        transform: translateY(48px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes revealUpSpring {
    from {
        opacity: 0;
        transform: translateY(56px) scale(0.92);
    }
    70% {
        transform: translateY(-6px) scale(1.02);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes revealLeft {
    from {
        opacity: 0;
        transform: translateX(-64px) rotate(-1.5deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0);
    }
}

@keyframes revealRight {
    from {
        opacity: 0;
        transform: translateX(64px) rotate(1.5deg);
    }
    to {
        opacity: 1;
        transform: translateX(0) rotate(0);
    }
}

@keyframes revealScale {
    from {
        opacity: 0;
        transform: scale(0.72);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes revealScaleBounce {
    0% {
        opacity: 0;
        transform: scale(0.6);
    }
    55% {
        transform: scale(1.08);
    }
    75% {
        transform: scale(0.96);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes revealRotate {
    from {
        opacity: 0;
        transform: translateY(32px) rotate(-4deg);
    }
    to {
        opacity: 1;
        transform: translateY(0) rotate(0);
    }
}

@keyframes revealBlur {
    from {
        opacity: 0;
        transform: translateY(24px);
        filter: blur(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

/* Base: hidden state when section is not visible */
.scroll-reveal,
.scroll-reveal-up,
.scroll-reveal-spring,
.scroll-reveal-left,
.scroll-reveal-right,
.scroll-reveal-scale,
.scroll-reveal-rotate,
.scroll-reveal-blur {
    opacity: 0;
    transform: translateY(40px);
    transition: none;
}
.scroll-reveal-spring { transform: translateY(56px) scale(0.92); }

.scroll-reveal-left { transform: translateX(-48px) rotate(-1deg); }
.scroll-reveal-right { transform: translateX(48px) rotate(1deg); }
.scroll-reveal-scale { transform: scale(0.88); }
.scroll-reveal-rotate { transform: translateY(32px) rotate(-3deg); }
.scroll-reveal-blur { filter: blur(6px); }

/* When section is visible: run animation (replays when section is scrolled back into view) */
.section-visible .scroll-reveal,
.section-visible .scroll-reveal-up {
    animation: revealUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-spring {
    animation: revealUpSpring 0.9s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.section-visible .scroll-reveal-left {
    animation: revealLeft 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-right {
    animation: revealRight 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-scale {
    animation: revealScale 0.75s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-scale-bounce {
    animation: revealScaleBounce 0.85s cubic-bezier(0.34, 1.2, 0.64, 1) forwards;
}

.section-visible .scroll-reveal-rotate {
    animation: revealRotate 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-blur {
    animation: revealBlur 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

/* ========== Advanced scroll keyframes (premium feel) ========== */
@keyframes revealClipUp {
    from {
        opacity: 0;
        transform: translateY(32px) scale(0.98);
        clip-path: inset(100% 0 0 0 round 12px);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
        clip-path: inset(0 0 0 0 round 12px);
    }
}

@keyframes revealSmooth {
    from {
        opacity: 0;
        transform: translateY(28px);
        filter: blur(4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

@keyframes revealMask {
    from {
        opacity: 0;
        transform: translateY(24px);
        mask-image: linear-gradient(to bottom, black 0%, transparent 0%);
        -webkit-mask-image: linear-gradient(to bottom, black 0%, transparent 0%);
    }
    to {
        opacity: 1;
        transform: translateY(0);
        mask-image: linear-gradient(to bottom, black 100%, transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, black 100%, transparent 100%);
    }
}

@keyframes revealElastic {
    0% {
        opacity: 0;
        transform: translateY(40px) scale(0.96);
    }
    60% {
        opacity: 1;
        transform: translateY(-4px) scale(1.01);
    }
    80% {
        transform: translateY(2px) scale(0.995);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Apply advanced variants when section is visible */
.section-visible .scroll-reveal-clip {
    animation: revealClipUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-smooth {
    animation: revealSmooth 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

.section-visible .scroll-reveal-elastic {
    animation: revealElastic 0.95s cubic-bezier(0.34, 1.2, 0.64, 1) forwards;
}

.scroll-reveal-clip { opacity: 0; transform: translateY(32px); clip-path: inset(100% 0 0 0); transition: none; }
.scroll-reveal-smooth { opacity: 0; transform: translateY(28px); filter: blur(4px); transition: none; }
.scroll-reveal-elastic { opacity: 0; transform: translateY(40px) scale(0.96); transition: none; }

/* Stagger delays applied via inline style; ensure stagger elements use same animation family */
/* Stagger variant base states */
.scroll-reveal-stagger { opacity: 0; transform: translateY(40px); transition: none; }
.scroll-reveal-stagger-left { opacity: 0; transform: translateX(-48px) rotate(-1deg); transition: none; }
.scroll-reveal-stagger-right { opacity: 0; transform: translateX(48px) rotate(1deg); transition: none; }
.scroll-reveal-stagger-scale { opacity: 0; transform: scale(0.85); transition: none; }
.scroll-reveal-stagger-rotate { opacity: 0; transform: translateY(28px) rotate(-2deg); transition: none; }

.section-visible .scroll-reveal-stagger { animation: revealUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
.section-visible .scroll-reveal-stagger-left { animation: revealLeft 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
.section-visible .scroll-reveal-stagger-right { animation: revealRight 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
.section-visible .scroll-reveal-stagger-scale { animation: revealScaleBounce 0.85s cubic-bezier(0.34, 1.2, 0.64, 1) forwards; }
.section-visible .scroll-reveal-stagger-rotate { animation: revealRotate 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards; }

/* ========== Scroll progress bar (UX) ========== */
.scroll-progress-bar {
    position: fixed;
    top: 0;
    left: 0;
    height: 3px;
    z-index: 9999;
    width: calc(var(--scroll-progress, 0) * 100%);
    max-width: 100%;
    background: linear-gradient(90deg, #0d9488, #14b8a6);
    box-shadow: 0 0 12px rgba(13, 148, 136, 0.4);
    transition: width 0.12s ease-out;
    pointer-events: none;
}

/* Section scroll-parallax: depth effect using --section-progress */
.scroll-parallax-inner {
    will-change: transform;
    transition: transform 0.15s ease-out;
}

.scroll-animation-root section[style*="--section-progress"] .scroll-parallax-inner {
    transform: translateY(calc((1 - var(--section-progress, 0)) * 24px));
}

/* Slightly delay section headings for clearer hierarchy */
.section-visible .scroll-reveal-up[style*="animation-delay: 0s"] {
    animation-duration: 0.9s;
}

/* ========== Reduced motion (accessibility & UX) ========== */
@media (prefers-reduced-motion: reduce) {
    .scroll-reveal,
    .scroll-reveal-up,
    .scroll-reveal-spring,
    .scroll-reveal-left,
    .scroll-reveal-right,
    .scroll-reveal-scale,
    .scroll-reveal-rotate,
    .scroll-reveal-blur,
    .scroll-reveal-clip,
    .scroll-reveal-smooth,
    .scroll-reveal-elastic,
    .scroll-reveal-stagger,
    .scroll-reveal-stagger-left,
    .scroll-reveal-stagger-right,
    .scroll-reveal-stagger-scale,
    .scroll-reveal-stagger-rotate {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
        clip-path: none !important;
        animation: none !important;
        transition: none !important;
    }

    .card-3d {
        transform: none !important;
    }
    
    .card-3d:hover {
        transform: none !important;
    }

    .section-visible .scroll-parallax-inner {
        transform: none !important;
    }

    .scroll-progress-bar {
        transition: none;
    }
}

/* Custom scroll behavior */
html {
    scroll-behavior: smooth;
}

/* Enhanced focus states */
button:focus, a:focus {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}

/* Responsive design improvements */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
        line-height: 1.2;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    .sticky-nav-indicator {
        display: none;
    }
}
</style>