<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, onUnmounted } from 'vue';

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

// 3D Mouse Parallax
const cardTransform = ref('');
const cardRef = ref(null);

const handleMouseMove = (e) => {
    if (!cardRef.value) return;
    
    const card = cardRef.value;
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;
    
    const rotateX = ((y - centerY) / centerY) * -15;
    const rotateY = ((x - centerX) / centerX) * 15;
    
    cardTransform.value = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
};

const handleMouseLeave = () => {
    cardTransform.value = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
};

// Services data
const services = [
    {
        title: "AI-Powered Analysis",
        desc: "Our deep learning model trained on 50,000+ patient records detects CKD across 5 stages with 97.4% accuracy from routine lab results.",
        icon: "🧠",
        color: "from-blue-500 to-cyan-500",
        delay: "0ms"
    },
    {
        title: "Early Stage Detection",
        desc: "Identify CKD at Stage 1–2 when intervention is most effective. Prevent progression to dialysis for thousands of patients annually.",
        icon: "⏰",
        color: "from-emerald-500 to-teal-500",
        delay: "100ms"
    },
    {
        title: "No Extra Tests Needed",
        desc: "Works entirely from standard blood and urine panels — creatinine, GFR, albumin. Zero additional cost or patient burden.",
        icon: "✅",
        color: "from-amber-500 to-orange-500",
        delay: "200ms"
    },
    {
        title: "EHR Integration",
        desc: "Connects seamlessly with Epic, Cerner, and HL7 FHIR-compliant systems. Deployed inside your existing clinical workflow.",
        icon: "🔗",
        color: "from-purple-500 to-pink-500",
        delay: "300ms"
    },
    {
        title: "Explainable Results",
        desc: "Every prediction comes with a transparent report showing which biomarkers drove the result — built for clinical trust.",
        icon: "📊",
        color: "from-rose-500 to-red-500",
        delay: "400ms"
    },
    {
        title: "HIPAA & GDPR Ready",
        desc: "End-to-end encryption, on-premise deployment options, and full audit trails. Patient data never leaves your infrastructure.",
        icon: "🔒",
        color: "from-indigo-500 to-blue-500",
        delay: "500ms"
    },
];

// Blog posts
const blogs = [
    {
        title: "The Future of Kidney Disease Detection",
        excerpt: "How AI is revolutionizing early CKD diagnosis and saving millions of lives worldwide.",
        image: "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=600&fit=crop",
        date: "March 5, 2026",
        category: "Research",
        color: "blue"
    },
    {
        title: "Understanding the 5 Stages of CKD",
        excerpt: "A comprehensive guide to chronic kidney disease progression and intervention strategies.",
        image: "https://images.unsplash.com/photo-1579154204601-01588f351e67?w=800&h=600&fit=crop",
        date: "March 1, 2026",
        category: "Education",
        color: "emerald"
    },
    {
        title: "Case Study: Early Detection Success",
        excerpt: "How one hospital reduced dialysis rates by 45% using NephroScan's AI platform.",
        image: "https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=800&h=600&fit=crop",
        date: "February 28, 2026",
        category: "Case Study",
        color: "purple"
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

// Floating particles
const particles = ref([]);

const createParticles = () => {
    particles.value = Array.from({ length: 30 }, (_, i) => ({
        id: i,
        x: Math.random() * 100,
        y: Math.random() * 100,
        size: Math.random() * 4 + 2,
        duration: Math.random() * 20 + 15,
        delay: Math.random() * 5,
        opacity: Math.random() * 0.5 + 0.3
    }));
};

// Scroll animations
onMounted(() => {
    createParticles();
    
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('anim-visible');
                }
            });
        },
        { threshold: 0.1 }
    );
    
    document.querySelectorAll('[data-anim]').forEach((el) => observer.observe(el));

    // Parallax effect for hero
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.parallax-bg');
        if (parallax) {
            parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
        
        // Parallax for particles
        const particleContainer = document.querySelector('.particle-container');
        if (particleContainer) {
            particleContainer.style.transform = `translateY(${scrolled * 0.3}px)`;
        }
    });
});
</script>

<template>
    <Head title="NephroScan — Early CKD Detection Powered by AI" />

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-cyan-50 relative overflow-x-hidden" style="font-family: 'Inter', sans-serif;">

        <!-- FLOATING PARTICLES BACKGROUND -->
        <div class="particle-container fixed inset-0 pointer-events-none z-0 overflow-hidden">
            <div 
                v-for="particle in particles" 
                :key="particle.id"
                class="absolute rounded-full bg-gradient-to-br from-blue-400 to-cyan-400"
                :style="{
                    left: `${particle.x}%`,
                    top: `${particle.y}%`,
                    width: `${particle.size}px`,
                    height: `${particle.size}px`,
                    opacity: particle.opacity,
                    animation: `floatParticle ${particle.duration}s ease-in-out infinite`,
                    animationDelay: `${particle.delay}s`
                }"
            ></div>
        </div>

        <!-- ANIMATED MESH GRADIENT BACKGROUND -->
        <div class="fixed inset-0 pointer-events-none z-0">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-blue-400/20 rounded-full blur-3xl animate-mesh-1"></div>
            <div class="absolute top-1/4 right-1/4 w-[500px] h-[500px] bg-cyan-400/20 rounded-full blur-3xl animate-mesh-2"></div>
            <div class="absolute bottom-1/4 left-1/3 w-[550px] h-[550px] bg-purple-400/15 rounded-full blur-3xl animate-mesh-3"></div>
            <div class="absolute bottom-0 right-1/3 w-[500px] h-[500px] bg-pink-400/15 rounded-full blur-3xl animate-mesh-4"></div>
        </div>

        <!-- GLASSMORPHISM FLOATING NAVIGATION -->
        <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[95%] max-w-7xl">
            <div class="glass-nav rounded-3xl px-8 py-4 backdrop-blur-2xl border border-white/30 shadow-2xl">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center shadow-lg shadow-blue-500/50 hover:scale-110 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" class="w-7 h-7 text-white" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-2xl font-black bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">NephroScan</span>
                        </div>
                    </div>

                    <!-- Nav links -->
                    <div class="hidden lg:flex items-center gap-8 text-sm font-bold text-gray-600">
                        <a href="#home" class="hover:text-blue-600 transition-colors relative group">
                            Home
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="#services" class="hover:text-blue-600 transition-colors relative group">
                            Services
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="#blogs" class="hover:text-blue-600 transition-colors relative group">
                            Blogs
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="#about" class="hover:text-blue-600 transition-colors relative group">
                            About Us
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="#faq" class="hover:text-blue-600 transition-colors relative group">
                            FAQ
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="#contact" class="hover:text-blue-600 transition-colors relative group">
                            Contact
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-cyan-500 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </div>

                    <!-- Auth -->
                    <nav v-if="canLogin" class="flex items-center gap-3">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-full px-7 py-3 text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-full px-7 py-3 text-sm font-bold text-gray-700 hover:text-blue-600 transition-colors"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-full px-7 py-3 text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-cyan-500 shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105"
                            >
                                Get Started
                            </Link>
                        </template>
                    </nav>
                </div>
            </div>
        </nav>

        <!-- ════════════════════════════════════════
             HERO SECTION
             ════════════════════════════════════════ -->
        <section id="home" class="relative min-h-screen flex items-center justify-center pt-32 pb-20 overflow-hidden">
            <!-- Animated background elements -->
            <div class="parallax-bg absolute inset-0 pointer-events-none">
                <div class="absolute top-20 left-10 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl animate-blob"></div>
                <div class="absolute top-40 right-20 w-96 h-96 bg-cyan-400/20 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-purple-400/20 rounded-full blur-3xl animate-blob animation-delay-4000"></div>
            </div>

            <!-- Grid pattern -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(#3b82f6 1px, transparent 1px), linear-gradient(90deg, #3b82f6 1px, transparent 1px); background-size: 50px 50px;"></div>

            <div class="max-w-7xl mx-auto px-8 lg:px-20 w-full relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    
                    <!-- Left content -->
                    <div data-anim="fade-right">
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-3 bg-blue-100 border-2 border-blue-200 px-6 py-3 rounded-full mb-8 hover:scale-105 transition-transform duration-300">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-500 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-600"></span>
                            </span>
                            <span class="text-sm font-black text-blue-700 uppercase tracking-wider">FDA Breakthrough Device</span>
                        </div>

                        <h1 class="text-6xl lg:text-7xl font-black leading-[1.1] mb-8">
                            <span class="block text-gray-900">Detect CKD</span>
                            <span class="block bg-gradient-to-r from-blue-600 via-cyan-500 to-blue-600 bg-clip-text text-transparent animate-gradient">3× Earlier.</span>
                            <span class="block text-gray-600 text-5xl lg:text-6xl mt-2">Save Kidneys.</span>
                        </h1>

                        <p class="text-xl text-gray-600 leading-relaxed max-w-xl mb-12">
                            NephroScan's AI analyzes routine lab panels to detect chronic kidney disease at its earliest, most treatable stages.
                        </p>

                        <!-- CTA buttons -->
                        <div class="flex flex-wrap gap-5 mb-16">
                            <template v-if="$page.props.auth.user">
                                <Link
                                    :href="route('dashboard')"
                                    class="group relative px-10 py-5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-blue-500/50 hover:shadow-3xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105 overflow-hidden"
                                >
                                    <span class="relative z-10">Go to Dashboard</span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </Link>
                            </template>
                            <template v-else>
                                <Link
                                    v-if="canRegister"
                                    :href="route('register')"
                                    class="group relative px-10 py-5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-blue-500/50 hover:shadow-3xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105 overflow-hidden"
                                >
                                    <span class="relative z-10">Start Free Trial</span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </Link>
                                <a href="#contact" class="px-10 py-5 border-2 border-gray-300 text-gray-700 hover:border-blue-600 hover:text-blue-600 rounded-2xl font-bold text-lg transition-all duration-300 hover:scale-105">
                                    Book a Demo
                                </a>
                            </template>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-8">
                            <div data-anim="fade-up" style="--anim-delay:200ms">
                                <div class="text-4xl font-black bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">97.4%</div>
                                <div class="text-sm font-semibold text-gray-600 mt-1">Accuracy</div>
                            </div>
                            <div data-anim="fade-up" style="--anim-delay:300ms">
                                <div class="text-4xl font-black bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">&lt;2s</div>
                                <div class="text-sm font-semibold text-gray-600 mt-1">Analysis</div>
                            </div>
                            <div data-anim="fade-up" style="--anim-delay:400ms">
                                <div class="text-4xl font-black bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">50K+</div>
                                <div class="text-sm font-semibold text-gray-600 mt-1">Patients</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right - 3D animated card with mouse parallax -->
                    <div class="relative" data-anim="zoom-in" style="--anim-delay:300ms">
                        <div class="relative group">
                            <!-- Floating card with 3D Mouse Parallax -->
                            <div 
                                ref="cardRef"
                                @mousemove="handleMouseMove"
                                @mouseleave="handleMouseLeave"
                                class="relative glass-card rounded-[40px] p-10 border-2 border-white/30 transition-all duration-300"
                                :style="{ transform: cardTransform }"
                            >
                                <!-- Shine effect -->
                                <div class="absolute inset-0 rounded-[40px] overflow-hidden pointer-events-none">
                                    <div class="absolute inset-0 bg-gradient-to-br from-white/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>
                                
                                <!-- Header -->
                                <div class="flex items-center justify-between mb-8 relative z-10">
                                    <div>
                                        <div class="text-sm text-gray-500 font-semibold mb-1">Patient Analysis</div>
                                        <div class="text-2xl font-black text-gray-900">John D. · 58y</div>
                                    </div>
                                    <div class="glass-badge px-5 py-2 rounded-full border border-amber-200/50">
                                        <span class="text-sm font-black bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Stage G2</span>
                                    </div>
                                </div>

                                <!-- 3D Kidney visualization with depth -->
                                <div class="relative h-48 mb-8 flex items-center justify-center">
                                    <div class="relative w-full h-full animate-float" style="transform-style: preserve-3d;">
                                        <svg viewBox="0 0 300 200" class="w-full h-full drop-shadow-2xl" xmlns="http://www.w3.org/2000/svg">
                                            <!-- Left kidney (healthy) with glow -->
                                            <g class="animate-pulse-slow" filter="url(#glow-blue)">
                                                <ellipse cx="90" cy="100" rx="45" ry="70" fill="url(#grad-blue)" opacity="0.2"/>
                                                <ellipse cx="90" cy="100" rx="35" ry="55" fill="url(#grad-blue)" opacity="0.4"/>
                                                <ellipse cx="90" cy="100" rx="25" ry="40" fill="url(#grad-blue)" opacity="0.6"/>
                                                <circle cx="90" cy="100" r="10" fill="#3b82f6"/>
                                            </g>
                                            
                                            <!-- Right kidney (at risk) with glow -->
                                            <g class="animate-pulse-slow animation-delay-1000" filter="url(#glow-orange)">
                                                <ellipse cx="210" cy="100" rx="45" ry="70" fill="url(#grad-orange)" opacity="0.2"/>
                                                <ellipse cx="210" cy="100" rx="35" ry="55" fill="url(#grad-orange)" opacity="0.4"/>
                                                <ellipse cx="210" cy="100" rx="25" ry="40" fill="url(#grad-orange)" opacity="0.6"/>
                                                <circle cx="210" cy="100" r="10" fill="#f59e0b"/>
                                            </g>

                                            <!-- Connection with animation -->
                                            <path d="M100 110 Q150 130 200 110" stroke="#e5e7eb" stroke-width="2" fill="none" stroke-dasharray="5,5" opacity="0.5">
                                                <animate attributeName="stroke-dashoffset" from="0" to="10" dur="1s" repeatCount="indefinite"/>
                                            </path>

                                            <!-- Gradients -->
                                            <defs>
                                                <radialGradient id="grad-blue">
                                                    <stop offset="0%" stop-color="#3b82f6"/>
                                                    <stop offset="100%" stop-color="#06b6d4"/>
                                                </radialGradient>
                                                <radialGradient id="grad-orange">
                                                    <stop offset="0%" stop-color="#f59e0b"/>
                                                    <stop offset="100%" stop-color="#ef4444"/>
                                                </radialGradient>
                                                
                                                <!-- Glow filters -->
                                                <filter id="glow-blue" x="-50%" y="-50%" width="200%" height="200%">
                                                    <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                                                    <feMerge>
                                                        <feMergeNode in="coloredBlur"/>
                                                        <feMergeNode in="SourceGraphic"/>
                                                    </feMerge>
                                                </filter>
                                                <filter id="glow-orange" x="-50%" y="-50%" width="200%" height="200%">
                                                    <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                                                    <feMerge>
                                                        <feMergeNode in="coloredBlur"/>
                                                        <feMergeNode in="SourceGraphic"/>
                                                    </feMerge>
                                                </filter>
                                            </defs>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Biomarkers with glass effect -->
                                <div class="space-y-4 mb-8 relative z-10">
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 text-sm font-bold text-gray-600">eGFR</div>
                                        <div class="flex-1 h-3 glass-progress rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-amber-500 to-orange-500 rounded-full animate-width shadow-lg shadow-amber-500/50" style="width: 68%"></div>
                                        </div>
                                        <div class="text-sm font-bold text-amber-600">68</div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 text-sm font-bold text-gray-600">Creatinine</div>
                                        <div class="flex-1 h-3 glass-progress rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-rose-500 to-red-500 rounded-full animate-width animation-delay-200 shadow-lg shadow-rose-500/50" style="width: 70%"></div>
                                        </div>
                                        <div class="text-sm font-bold text-rose-600">1.4</div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 text-sm font-bold text-gray-600">Albumin</div>
                                        <div class="flex-1 h-3 glass-progress rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full animate-width animation-delay-400 shadow-lg shadow-blue-500/50" style="width: 42%"></div>
                                        </div>
                                        <div class="text-sm font-bold text-blue-600">42</div>
                                    </div>
                                </div>

                                <!-- AI Confidence with glassmorphism -->
                                <div class="glass-panel rounded-2xl p-6 border border-white/30 relative z-10">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-bold text-gray-700">AI Confidence</div>
                                        <div class="flex items-center gap-4">
                                            <div class="flex gap-1">
                                                <div v-for="n in 10" :key="n" class="w-2 h-8 rounded-full transition-all duration-300"
                                                     :class="n <= 9 ? 'bg-gradient-to-t from-blue-600 to-cyan-500 shadow-lg shadow-blue-500/50' : 'bg-white/40'"></div>
                                            </div>
                                            <div class="text-3xl font-black bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">94%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Floating badges with glassmorphism -->
                            <div class="absolute -top-6 -right-6 glass-badge-float rounded-2xl border-2 border-white/30 p-4 animate-float backdrop-blur-xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/50">
                                        <span class="text-xl">🎯</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-gray-900">3× Earlier</div>
                                        <div class="text-xs text-gray-500">Detection</div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute -bottom-6 -left-6 glass-badge-float rounded-2xl border-2 border-white/30 p-4 animate-float animation-delay-2000 backdrop-blur-xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/50">
                                        <span class="text-xl">✨</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-gray-900">97.4%</div>
                                        <div class="text-xs text-gray-500">Accuracy</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             SERVICES SECTION
             ════════════════════════════════════════ -->
        <section id="services" class="relative py-32 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-white via-blue-50/30 to-white"></div>
            
            <div class="max-w-7xl mx-auto px-8 lg:px-20 relative z-10">
                <!-- Section header -->
                <div class="text-center mb-20" data-anim="fade-up">
                    <div class="inline-block px-6 py-2 bg-blue-100 rounded-full mb-6">
                        <span class="text-sm font-black text-blue-600 uppercase tracking-wider">Our Services</span>
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6">
                        Powered by
                        <span class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"> Advanced AI</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Cutting-edge technology designed for clinical excellence and patient safety
                    </p>
                </div>

                <!-- Services grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="(service, i) in services" :key="i"
                        data-anim="zoom-in" :style="`--anim-delay:${service.delay}`"
                        class="group relative bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100 hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-500 hover:scale-105 hover:-translate-y-2 cursor-pointer overflow-hidden"
                    >
                        <!-- Gradient overlay -->
                        <div class="absolute inset-0 bg-gradient-to-br opacity-0 group-hover:opacity-10 transition-opacity duration-500"
                             :class="service.color"></div>

                        <!-- Icon -->
                        <div class="relative z-10 mb-6">
                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br flex items-center justify-center text-4xl shadow-lg transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-500"
                                 :class="service.color">
                                {{ service.icon }}
                            </div>
                        </div>

                        <!-- Content -->
                        <h3 class="text-2xl font-black text-gray-900 mb-4 relative z-10">{{ service.title }}</h3>
                        <p class="text-gray-600 leading-relaxed relative z-10">{{ service.desc }}</p>

                        <!-- Hover arrow -->
                        <div class="absolute bottom-6 right-6 w-12 h-12 bg-gradient-to-br flex items-center justify-center rounded-xl opacity-0 group-hover:opacity-100 translate-x-4 group-hover:translate-x-0 transition-all duration-500"
                             :class="service.color">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>

                        <!-- Number watermark -->
                        <div class="absolute top-4 right-4 text-7xl font-black text-gray-100 select-none">
                            {{ String(i + 1).padStart(2, '0') }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             BLOGS SECTION
             ════════════════════════════════════════ -->
        <section id="blogs" class="relative py-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-8 lg:px-20">
                <!-- Section header -->
                <div class="text-center mb-20" data-anim="fade-up">
                    <div class="inline-block px-6 py-2 bg-purple-100 rounded-full mb-6">
                        <span class="text-sm font-black text-purple-600 uppercase tracking-wider">Latest Insights</span>
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6">
                        From Our
                        <span class="bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent"> Blog</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Expert insights, research updates, and success stories
                    </p>
                </div>

                <!-- Blog grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <div
                        v-for="(blog, i) in blogs" :key="i"
                        data-anim="fade-up" :style="`--anim-delay:${i * 100}ms`"
                        class="group relative bg-white rounded-3xl overflow-hidden shadow-xl shadow-gray-200/50 hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-500 hover:-translate-y-3 cursor-pointer"
                    >
                        <!-- Image -->
                        <div class="relative h-56 overflow-hidden">
                            <img :src="blog.image" :alt="blog.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-2 rounded-full text-xs font-black text-white uppercase tracking-wider"
                                      :class="`bg-${blog.color}-500`">
                                    {{ blog.category }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8">
                            <div class="text-sm text-gray-500 font-semibold mb-3">{{ blog.date }}</div>
                            <h3 class="text-2xl font-black text-gray-900 mb-4 group-hover:text-blue-600 transition-colors">
                                {{ blog.title }}
                            </h3>
                            <p class="text-gray-600 leading-relaxed mb-6">{{ blog.excerpt }}</p>
                            
                            <a href="#" class="inline-flex items-center gap-2 text-blue-600 font-bold hover:gap-4 transition-all duration-300">
                                Read More
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>

                        <!-- 3D corner accent -->
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br opacity-20 transform rotate-45 translate-x-10 -translate-y-10 group-hover:scale-150 transition-transform duration-500"
                             :class="`from-${blog.color}-500 to-${blog.color}-600`"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             ABOUT US SECTION
             ════════════════════════════════════════ -->
        <section id="about" class="relative py-32 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-white via-cyan-50/30 to-white"></div>
            
            <div class="max-w-7xl mx-auto px-8 lg:px-20 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    
                    <!-- Left - Image/Visual -->
                    <div class="relative" data-anim="fade-right">
                        <div class="relative group">
                            <!-- Main image card -->
                            <div class="relative bg-gradient-to-br from-blue-600 to-cyan-500 rounded-[40px] p-1 shadow-2xl shadow-blue-500/50 hover:shadow-3xl hover:shadow-blue-500/60 transition-all duration-500 hover:scale-105">
                                <div class="bg-white rounded-[36px] p-10">
                                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=600&h=400&fit=crop" 
                                         alt="Medical team" 
                                         class="w-full h-80 object-cover rounded-3xl"/>
                                </div>
                            </div>

                            <!-- Floating stats -->
                            <div class="absolute -bottom-8 -left-8 bg-white rounded-2xl shadow-2xl shadow-purple-500/30 p-6 border-2 border-purple-200 animate-float">
                                <div class="text-4xl font-black bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent">12K+</div>
                                <div class="text-sm font-bold text-gray-600">Validated Cases</div>
                            </div>

                            <div class="absolute -top-8 -right-8 bg-white rounded-2xl shadow-2xl shadow-emerald-500/30 p-6 border-2 border-emerald-200 animate-float animation-delay-2000">
                                <div class="text-4xl font-black bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text text-transparent">4</div>
                                <div class="text-sm font-bold text-gray-600">Major Hospitals</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right - Content -->
                    <div data-anim="fade-left">
                        <div class="inline-block px-6 py-2 bg-cyan-100 rounded-full mb-6">
                            <span class="text-sm font-black text-cyan-600 uppercase tracking-wider">About NephroScan</span>
                        </div>
                        
                        <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-8">
                            Leading the Future of
                            <span class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"> Kidney Care</span>
                        </h2>

                        <p class="text-lg text-gray-600 leading-relaxed mb-6">
                            Founded by nephrologists and AI researchers from leading medical institutions, NephroScan was born from a simple mission: detect kidney disease before it's too late.
                        </p>

                        <p class="text-lg text-gray-600 leading-relaxed mb-8">
                            Our deep learning platform has been validated across 4 major hospital systems, analyzing over 50,000 patient records to achieve industry-leading 97.4% accuracy in early-stage CKD detection.
                        </p>

                        <!-- Key points -->
                        <div class="space-y-4 mb-10">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 mb-1">Clinical Excellence</h4>
                                    <p class="text-gray-600">Developed with leading nephrologists and validated in real-world settings</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 mb-1">Patient-Centered</h4>
                                    <p class="text-gray-600">Non-invasive, cost-effective, and seamlessly integrated into existing workflows</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 mb-1">Continuously Improving</h4>
                                    <p class="text-gray-600">Our AI models evolve with every patient, becoming more accurate over time</p>
                                </div>
                            </div>
                        </div>

                        <a href="#contact" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-blue-500/50 hover:shadow-3xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105">
                            Learn More About Us
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             FAQ SECTION
             ════════════════════════════════════════ -->
        <section id="faq" class="relative py-32 overflow-hidden">
            <div class="max-w-4xl mx-auto px-8 lg:px-20">
                <!-- Section header -->
                <div class="text-center mb-20" data-anim="fade-up">
                    <div class="inline-block px-6 py-2 bg-indigo-100 rounded-full mb-6">
                        <span class="text-sm font-black text-indigo-600 uppercase tracking-wider">FAQ</span>
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6">
                        Got
                        <span class="bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent"> Questions?</span>
                    </h2>
                    <p class="text-xl text-gray-600">
                        Everything you need to know about NephroScan
                    </p>
                </div>

                <!-- FAQ accordion -->
                <div class="space-y-6">
                    <div
                        v-for="(faq, i) in faqs" :key="i"
                        data-anim="fade-up" :style="`--anim-delay:${i * 80}ms`"
                        @click="toggle(i)"
                        class="group relative bg-white rounded-3xl overflow-hidden shadow-lg shadow-gray-200/50 border-2 transition-all duration-500 cursor-pointer hover:shadow-xl"
                        :class="openFaq === i ? 'border-blue-400 shadow-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
                    >
                        <div class="flex items-center justify-between p-8 gap-6">
                            <h4 class="text-xl font-black transition-colors"
                                :class="openFaq === i ? 'text-blue-600' : 'text-gray-900 group-hover:text-gray-700'">
                                {{ faq.q }}
                            </h4>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 transition-all duration-500"
                                 :class="openFaq === i ? 'bg-gradient-to-br from-blue-500 to-cyan-500 rotate-45 shadow-lg' : 'bg-gray-100 group-hover:bg-gray-200'">
                                <svg class="w-6 h-6 transition-colors" 
                                     :class="openFaq === i ? 'text-white' : 'text-gray-600'"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                        </div>
                        
                        <div v-if="openFaq === i" class="px-8 pb-8 animate-slideDown">
                            <div class="pt-4 border-t-2 border-gray-100">
                                <p class="text-gray-600 leading-relaxed text-lg">{{ faq.a }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             CONTACT SECTION
             ════════════════════════════════════════ -->
        <section id="contact" class="relative py-32 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-white via-blue-50/40 to-white"></div>
            
            <div class="max-w-7xl mx-auto px-8 lg:px-20 relative z-10">
                <!-- Section header -->
                <div class="text-center mb-20" data-anim="fade-up">
                    <div class="inline-block px-6 py-2 bg-rose-100 rounded-full mb-6">
                        <span class="text-sm font-black text-rose-600 uppercase tracking-wider">Get In Touch</span>
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6">
                        Let's
                        <span class="bg-gradient-to-r from-rose-600 to-pink-500 bg-clip-text text-transparent"> Connect</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Ready to transform kidney care? Send us a message and we'll get back to you within 24 hours
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    
                    <!-- Contact Info -->
                    <div data-anim="fade-right">
                        <div class="bg-gradient-to-br from-blue-600 to-cyan-500 rounded-[40px] p-12 shadow-2xl shadow-blue-500/50 text-white">
                            <h3 class="text-3xl font-black mb-8">Contact Information</h3>
                            
                            <div class="space-y-8">
                                <div class="flex items-start gap-5">
                                    <div class="w-14 h-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white/70 mb-1">Email</div>
                                        <div class="text-xl font-bold"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="98fbf7f6ecf9fbecd8f6fde8f0eaf7ebfbf9f6b6f9f1">[email&#160;protected]</a></div>
                                    </div>
                                </div>

                                <div class="flex items-start gap-5">
                                    <div class="w-14 h-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white/70 mb-1">Phone</div>
                                        <div class="text-xl font-bold">+1 (555) 123-4567</div>
                                    </div>
                                </div>

                                <div class="flex items-start gap-5">
                                    <div class="w-14 h-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white/70 mb-1">Location</div>
                                        <div class="text-xl font-bold">San Francisco, CA 94102</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Social links -->
                            <div class="mt-12 pt-8 border-t border-white/20">
                                <div class="text-sm font-semibold text-white/70 mb-4">Follow Us</div>
                                <div class="flex gap-4">
                                    <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center hover:bg-white/30 transition-all duration-300 hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    </a>
                                    <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center hover:bg-white/30 transition-all duration-300 hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                                    </a>
                                    <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center hover:bg-white/30 transition-all duration-300 hover:scale-110">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div data-anim="fade-left">
                        <form @submit.prevent="submitContact" class="bg-white rounded-[40px] p-12 shadow-2xl shadow-gray-300/50 border border-gray-100">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Your Name</label>
                                    <input 
                                        v-model="contactForm.name"
                                        type="text" 
                                        required
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-2xl text-gray-900 font-semibold focus:border-blue-500 focus:bg-white transition-all duration-300 outline-none"
                                        placeholder="John Doe"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Email Address</label>
                                    <input 
                                        v-model="contactForm.email"
                                        type="email" 
                                        required
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-2xl text-gray-900 font-semibold focus:border-blue-500 focus:bg-white transition-all duration-300 outline-none"
                                        placeholder="john@example.com"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Subject</label>
                                    <input 
                                        v-model="contactForm.subject"
                                        type="text" 
                                        required
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-2xl text-gray-900 font-semibold focus:border-blue-500 focus:bg-white transition-all duration-300 outline-none"
                                        placeholder="How can we help?"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-3">Message</label>
                                    <textarea 
                                        v-model="contactForm.message"
                                        required
                                        rows="5"
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-200 rounded-2xl text-gray-900 font-semibold focus:border-blue-500 focus:bg-white transition-all duration-300 outline-none resize-none"
                                        placeholder="Tell us about your needs..."
                                    ></textarea>
                                </div>

                                <button 
                                    type="submit"
                                    class="w-full px-10 py-5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-blue-500/50 hover:shadow-3xl hover:shadow-blue-500/60 transition-all duration-300 hover:scale-105 flex items-center justify-center gap-3"
                                >
                                    Send Message
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- ════════════════════════════════════════
             FOOTER
             ════════════════════════════════════════ -->
        <footer class="relative bg-gradient-to-br from-gray-900 to-gray-800 text-white pt-20 pb-8 overflow-hidden">
            <!-- Animated background -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500 rounded-full blur-3xl animate-blob"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-500 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
            </div>

            <div class="max-w-7xl mx-auto px-8 lg:px-20 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 pb-12 border-b border-white/10">
                    
                    <!-- Brand -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center shadow-lg">
                                <svg viewBox="0 0 24 24" class="w-7 h-7 text-white" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <span class="text-2xl font-black bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">NephroScan</span>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-6">
                            AI-powered early detection of chronic kidney disease. Saving kidneys, one early diagnosis at a time.
                        </p>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 bg-white/5 hover:bg-white/10 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/5 hover:bg-white/10 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white/5 hover:bg-white/10 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-lg font-black text-white mb-6">Quick Links</h4>
                        <div class="space-y-3">
                            <a href="#home" class="block text-gray-400 hover:text-cyan-400 transition-colors">Home</a>
                            <a href="#services" class="block text-gray-400 hover:text-cyan-400 transition-colors">Services</a>
                            <a href="#blogs" class="block text-gray-400 hover:text-cyan-400 transition-colors">Blog</a>
                            <a href="#about" class="block text-gray-400 hover:text-cyan-400 transition-colors">About Us</a>
                        </div>
                    </div>

                    <!-- Support -->
                    <div>
                        <h4 class="text-lg font-black text-white mb-6">Support</h4>
                        <div class="space-y-3">
                            <a href="#faq" class="block text-gray-400 hover:text-cyan-400 transition-colors">FAQ</a>
                            <a href="#contact" class="block text-gray-400 hover:text-cyan-400 transition-colors">Contact</a>
                            <a href="#" class="block text-gray-400 hover:text-cyan-400 transition-colors">Privacy Policy</a>
                            <a href="#" class="block text-gray-400 hover:text-cyan-400 transition-colors">Terms of Service</a>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div>
                        <h4 class="text-lg font-black text-white mb-6">Newsletter</h4>
                        <p class="text-gray-400 text-sm mb-4">Stay updated with our latest insights</p>
                        <div class="flex gap-2">
                            <input 
                                type="email" 
                                placeholder="Your email" 
                                class="flex-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 outline-none focus:border-cyan-400 transition-colors"
                            />
                            <button class="px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-xl font-bold hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-105">
                                →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom bar -->
                <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-gray-500 text-sm">
                    <p>© 2026 NephroScan. All rights reserved.</p>
                    <p>Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})</p>
                </div>
            </div>
        </footer>

    </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap');

/* Scroll-triggered animations */
[data-anim] {
    opacity: 0;
    transition-duration: 800ms;
    transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1);
    transition-delay: var(--anim-delay, 0ms);
    will-change: opacity, transform;
}

[data-anim].anim-visible {
    opacity: 1 !important;
    transform: none !important;
}

[data-anim="fade-up"] {
    transform: translateY(50px);
    transition-property: opacity, transform;
}

[data-anim="fade-right"] {
    transform: translateX(-60px);
    transition-property: opacity, transform;
}

[data-anim="fade-left"] {
    transform: translateX(60px);
    transition-property: opacity, transform;
}

[data-anim="zoom-in"] {
    transform: scale(0.85);
    transition-property: opacity, transform;
}

/* Blob animation */
@keyframes blob {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(20px, -50px) scale(1.1); }
    50% { transform: translate(-20px, 20px) scale(0.9); }
    75% { transform: translate(50px, 50px) scale(1.05); }
}

.animate-blob {
    animation: blob 20s ease-in-out infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

/* Float animation */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animation-delay-1000 {
    animation-delay: 1s;
}

/* Pulse slow */
@keyframes pulse-slow {
    0%, 100% { opacity: 0.6; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.05); }
}

.animate-pulse-slow {
    animation: pulse-slow 4s ease-in-out infinite;
}

/* Width animation */
@keyframes width {
    from { width: 0; }
}

.animate-width {
    animation: width 1.5s ease-out forwards;
}

.animation-delay-200 {
    animation-delay: 0.2s;
}

.animation-delay-400 {
    animation-delay: 0.4s;
}

/* Gradient animation */
@keyframes gradient {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.animate-gradient {
    background-size: 200% auto;
    animation: gradient 3s ease infinite;
}

/* Slide down */
@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
    }
    to {
        opacity: 1;
        max-height: 500px;
    }
}

.animate-slideDown {
    animation: slideDown 0.5s ease-out forwards;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 12px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #3b82f6, #06b6d4);
    border-radius: 6px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #2563eb, #0891b2);
}

/* ══════════════════════════════════════════
   GLASSMORPHISM STYLES
   ══════════════════════════════════════════ */

.glass-nav {
    background: rgba(255, 255, 255, 0.7);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.glass-card {
    background: rgba(255, 255, 255, 0.6);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    transform-style: preserve-3d;
    transition: transform 0.3s ease-out;
}

.glass-badge {
    background: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.glass-badge-float {
    background: rgba(255, 255, 255, 0.8);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.25);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.glass-panel {
    background: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.glass-progress {
    background: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

/* ══════════════════════════════════════════
   MESH BACKGROUND ANIMATIONS
   ══════════════════════════════════════════ */

@keyframes mesh-1 {
    0%, 100% { 
        transform: translate(0, 0) scale(1);
        opacity: 0.3;
    }
    33% { 
        transform: translate(100px, -50px) scale(1.1);
        opacity: 0.4;
    }
    66% { 
        transform: translate(-50px, 100px) scale(0.9);
        opacity: 0.3;
    }
}

@keyframes mesh-2 {
    0%, 100% { 
        transform: translate(0, 0) scale(1) rotate(0deg);
        opacity: 0.3;
    }
    33% { 
        transform: translate(-80px, 80px) scale(1.15) rotate(90deg);
        opacity: 0.4;
    }
    66% { 
        transform: translate(80px, -80px) scale(0.95) rotate(180deg);
        opacity: 0.35;
    }
}

@keyframes mesh-3 {
    0%, 100% { 
        transform: translate(0, 0) scale(1);
        opacity: 0.25;
    }
    50% { 
        transform: translate(120px, 60px) scale(1.2);
        opacity: 0.35;
    }
}

@keyframes mesh-4 {
    0%, 100% { 
        transform: translate(0, 0) scale(1) rotate(0deg);
        opacity: 0.25;
    }
    50% { 
        transform: translate(-100px, -100px) scale(1.1) rotate(180deg);
        opacity: 0.3;
    }
}

.animate-mesh-1 { animation: mesh-1 25s ease-in-out infinite; }
.animate-mesh-2 { animation: mesh-2 30s ease-in-out infinite; }
.animate-mesh-3 { animation: mesh-3 35s ease-in-out infinite; }
.animate-mesh-4 { animation: mesh-4 28s ease-in-out infinite; }

/* Floating particles */
@keyframes floatParticle {
    0%, 100% {
        transform: translate(0, 0) rotate(0deg);
    }
    25% {
        transform: translate(100px, -100px) rotate(90deg);
    }
    50% {
        transform: translate(-50px, -200px) rotate(180deg);
    }
    75% {
        transform: translate(-150px, -100px) rotate(270deg);
    }
}

/* ══════════════════════════════════════════
   SMOOTH SCROLL ENHANCEMENTS
   ══════════════════════════════════════════ */

@media (prefers-reduced-motion: no-preference) {
    html {
        scroll-behavior: smooth;
    }
    
    * {
        scroll-margin-top: 100px;
    }
}

/* Better momentum scrolling on iOS */
body {
    -webkit-overflow-scrolling: touch;
}

/* ══════════════════════════════════════════
   3D TRANSFORMS & PERSPECTIVES
   ══════════════════════════════════════════ */

.perspective-1000 {
    perspective: 1000px;
}

.preserve-3d {
    transform-style: preserve-3d;
}

.backface-hidden {
    backface-visibility: hidden;
}

/* ══════════════════════════════════════════
   HOVER EFFECTS WITH GLASSMORPHISM
   ══════════════════════════════════════════ */

.glass-hover-effect {
    position: relative;
    overflow: hidden;
}

.glass-hover-effect::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.glass-hover-effect:hover::before {
    left: 100%;
}

/* Improved focus states for accessibility */
a:focus-visible,
button:focus-visible {
    outline: 2px solid #3b82f6;
    outline-offset: 4px;
    border-radius: 8px;
}

/* Enhanced shadow depths */
.shadow-3xl {
    box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
}

/* Glow effects for interactive elements */
.glow-blue {
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
}

.glow-cyan {
    box-shadow: 0 0 20px rgba(6, 182, 212, 0.5);
}

/* Animated gradient border */
@keyframes borderGlow {
    0%, 100% {
        border-color: rgba(59, 130, 246, 0.5);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }
    50% {
        border-color: rgba(6, 182, 212, 0.5);
        box-shadow: 0 0 30px rgba(6, 182, 212, 0.5);
    }
}

.animate-border-glow {
    animation: borderGlow 3s ease-in-out infinite;
}
</style>