<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
    laravelVersion: { type: String, required: true },
    phpVersion: { type: String, required: true },
});

// ─── Data ────────────────────────────────────────────────────────────────────

const services = [
    {
        title: "AI-Powered Analysis",
        desc: "Our deep learning model trained on 50,000+ patient records detects CKD across 5 stages with 97.4% accuracy from routine lab results.",
        icon: "🧠",
        color: "from-blue-600 to-teal-600",
    },
    {
        title: "Early Stage Detection",
        desc: "Identify CKD at Stage 1–2 when intervention is most effective. Prevent progression to dialysis for thousands of patients annually.",
        icon: "⏰",
        color: "from-emerald-500 to-teal-600",
    },
    {
        title: "No Extra Tests Needed",
        desc: "Works entirely from standard blood and urine panels — creatinine, GFR, albumin. Zero additional cost or patient burden.",
        icon: "✅",
        color: "from-amber-500 to-emerald-500",
    },
    {
        title: "EHR Integration",
        desc: "Connects seamlessly with Epic, Cerner, and HL7 FHIR-compliant systems. Deployed inside your existing clinical workflow.",
        icon: "🔗",
        color: "from-violet-500 to-blue-600",
    },
    {
        title: "Explainable Results",
        desc: "Every prediction comes with a transparent report showing which biomarkers drove the result — built for clinical trust.",
        icon: "📊",
        color: "from-blue-600 to-teal-600",
    },
    {
        title: "HIPAA & GDPR Ready",
        desc: "End-to-end encryption, on-premise deployment options, and full audit trails. Patient data never leaves your infrastructure.",
        icon: "🔒",
        color: "from-teal-600 to-emerald-500",
    },
];

const stats = [
    { value: "97.4%", label: "Accuracy Rate",       icon: "📈" },
    { value: "50K+",  label: "Patient Records",     icon: "📊" },
    { value: "5",     label: "CKD Stages Detected", icon: "🔍" },
    { value: "45%",   label: "Dialysis Reduction",  icon: "💊" },
];

const blogs = [
    {
        title: "The Future of Kidney Disease Detection",
        excerpt: "How AI is revolutionizing early CKD diagnosis and saving millions of lives worldwide.",
        image: "/images/blog-1.jfif",
        date: "March 5, 2026",
        category: "Research",
    },
    {
        title: "Understanding the 5 Stages of CKD",
        excerpt: "A comprehensive guide to chronic kidney disease progression and intervention strategies.",
        image: "/images/blog-2.jfif",
        date: "March 1, 2026",
        category: "Education",
    },
    {
        title: "Case Study: Early Detection Success",
        excerpt: "How one hospital reduced dialysis rates by 45% using NephroScan's AI platform.",
        image: "/images/blog-3.jfif",
        date: "February 28, 2026",
        category: "Case Study",
    },
];

const faqs = [
    {
        q: "What input data does the model require?",
        a: "The model uses standard lab values: serum creatinine, eGFR, urine albumin-to-creatinine ratio, BUN, hemoglobin, and optionally blood pressure readings. All available from a routine metabolic panel.",
    },
    {
        q: "How was the model validated?",
        a: "We validated on a multicenter dataset of 12,000 patients across 4 hospitals, achieving 97.4% accuracy, 0.96 AUC, and 94.2% sensitivity for early-stage (G1-G2) detection.",
    },
    {
        q: "Can it integrate with our hospital system?",
        a: "Yes. We offer HL7 FHIR R4 API, Epic App Orchard certified integration, and Cerner SMART on FHIR support. On-premise Docker deployment is also available.",
    },
    {
        q: "Is it cleared for clinical use?",
        a: "We are currently in the FDA Breakthrough Device pathway and CE marking process. The tool is available as a clinical decision support aid in research and pilot programs.",
    },
];

// ─── State ────────────────────────────────────────────────────────────────────

const contactForm = ref({ name: '', email: '', subject: '', message: '' });
const openFaq     = ref(null);

const toggle = (i) => { openFaq.value = openFaq.value === i ? null : i; };

const submitContact = () => {
    alert('Thank you for your message! We will get back to you soon.');
    contactForm.value = { name: '', email: '', subject: '', message: '' };
};

// ─── Scroll / Intersection logic ─────────────────────────────────────────────

const SECTIONS = ['hero', 'services', 'blogs', 'faq', 'contact', 'cta'];
let sectionObserver = null;
let scrollRAF       = null;

onMounted(() => {
    const root = document.documentElement;

    // Reveal observer
    sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(({ target, intersectionRatio }) => {
                if (intersectionRatio >= 0.08) {
                    target.classList.add('section-visible');
                } else if (intersectionRatio < 0.02) {
                    target.classList.remove('section-visible');
                }
            });
        },
        { threshold: [0.02, 0.08, 0.15, 0.25], rootMargin: '0px 0px -60px 0px' }
    );

    SECTIONS.forEach((id) => {
        const el = document.getElementById(id);
        if (el) sectionObserver.observe(el);
    });

    // Scroll progress bar only — no per-section style writes
    const updateScroll = () => {
        scrollRAF = requestAnimationFrame(() => {
            const scrollY = window.scrollY;
            const docH    = document.documentElement.scrollHeight - window.innerHeight;
            root.style.setProperty('--scroll-progress', docH > 0 ? String(scrollY / docH) : '0');
        });
    };

    updateScroll();
    window.addEventListener('scroll', updateScroll, { passive: true });
    window.addEventListener('resize', updateScroll, { passive: true });
});

onUnmounted(() => {
    sectionObserver?.disconnect();
    if (scrollRAF) cancelAnimationFrame(scrollRAF);
    window.removeEventListener('scroll', () => {});
    window.removeEventListener('resize', () => {});
});
</script>

<template>
    <Head title="NephroScan — AI-Powered CKD Detection" />

    <div class="page-root">

        <!-- Scroll progress bar -->
        <div class="scroll-progress-bar" aria-hidden="true"></div>

        <!-- Background blobs -->
        <div class="bg-blobs" aria-hidden="true">
            <div class="blob blob-1 animate-float-slow"></div>
            <div class="blob blob-2 animate-float-medium"></div>
            <div class="blob blob-3 animate-float-fast"></div>
            <div class="blob blob-4 animate-pulse"></div>
        </div>

        <!-- ── Navigation ────────────────────────────── -->
        <nav class="top-nav">
            <div class="nav-inner">
                <div class="nav-logo">
                    <div class="logo-icon">N</div>
                    <span class="logo-text">NephroScan</span>
                </div>

                <div class="nav-links">
                    <a href="#hero">Home</a>
                    <a href="#services">Services</a>
                    <a href="#blogs">Blogs</a>
                    <a href="#faq">FAQ</a>
                    <a href="#contact">Contact</a>
                </div>

                <div v-if="canLogin" class="nav-auth">
                    <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="btn-primary">
                        Dashboard
                    </Link>
                    <template v-else>
                        <Link :href="route('login')" class="btn-ghost">Log in</Link>
                        <Link v-if="canRegister" :href="route('register')" class="btn-primary">Register</Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- ── Hero ──────────────────────────────────── -->
        <section id="hero" class="section-sticky">
            <div class="hero-inner">
                <div class="scroll-reveal-spring">
                    <h1 class="hero-title">
                        Detect Chronic Kidney Disease
                        <span class="hero-gradient-text">Before It's Too Late</span>
                    </h1>
                    <p class="hero-subtitle">
                        AI-powered early detection with 97.4% accuracy using standard lab results.
                        No extra tests, no additional costs — just smarter healthcare.
                    </p>
                    <div class="hero-cta">
                        <Link
                            :href="canRegister ? route('register') : route('login')"
                            class="btn-hero-primary"
                        >Get Started Free</Link>
                        <a href="#services" class="btn-hero-ghost">Learn More</a>
                    </div>
                </div>

                <div class="stats-grid">
                    <div
                        v-for="(stat, i) in stats"
                        :key="i"
                        class="stat-card scroll-reveal-stagger"
                        :style="{ animationDelay: `${i * 0.1 + 0.2}s` }"
                    >
                        <div class="stat-value">{{ stat.value }}</div>
                        <div class="stat-label">{{ stat.label }}</div>
                        <div class="stat-icon">{{ stat.icon }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Services ──────────────────────────────── -->
        <section id="services" class="section-sticky">
            <div class="section-inner">
                <div class="section-header">
                    <h2 class="scroll-reveal-elastic">How It Works</h2>
                    <p class="scroll-reveal-smooth" style="animation-delay:.1s">
                        Our AI platform integrates seamlessly into your clinical workflow,
                        providing instant insights without disruption.
                    </p>
                </div>

                <div class="services-grid">
                    <div v-for="(service, i) in services" :key="i" class="scene-3d">
                        <div
                            class="card-3d"
                            :class="i % 2 === 0 ? 'scroll-reveal-stagger-left' : 'scroll-reveal-stagger-right'"
                            :style="{ animationDelay: `${i * 0.07 + 0.2}s` }"
                        >
                            <div class="card-3d-front">
                                <div class="service-icon" :class="service.color">{{ service.icon }}</div>
                                <h3>{{ service.title }}</h3>
                                <p>{{ service.desc }}</p>
                            </div>
                            <div class="card-3d-back" :class="`bg-gradient-to-br ${service.color}`">
                                <div class="card-back-inner">
                                    <div class="text-4xl mb-4">{{ service.icon }}</div>
                                    <h3>{{ service.title }}</h3>
                                    <p>{{ service.desc }}</p>
                                    <div class="card-back-arrow">→</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Blogs ─────────────────────────────────── -->
        <section id="blogs" class="section-sticky">
            <div class="section-inner">
                <div class="section-header">
                    <h2 class="scroll-reveal-smooth">Latest Insights</h2>
                    <p class="scroll-reveal-smooth" style="animation-delay:.1s">
                        Stay updated with the latest developments in kidney disease detection and AI healthcare.
                    </p>
                </div>

                <div class="blogs-grid">
                    <article
                        v-for="(blog, i) in blogs"
                        :key="i"
                        class="blog-card scroll-reveal-stagger-scale"
                        :style="{ animationDelay: `${i * 0.12 + 0.18}s` }"
                    >
                        <div class="blog-img-wrap">
                            <img :src="blog.image" :alt="blog.title" loading="lazy" />
                        </div>
                        <div class="blog-body">
                            <span class="blog-category">{{ blog.category }}</span>
                            <h3>{{ blog.title }}</h3>
                            <p>{{ blog.excerpt }}</p>
                            <div class="blog-footer">
                                <span>{{ blog.date }}</span>
                                <span class="read-more">Read →</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ── FAQ ───────────────────────────────────── -->
        <section id="faq" class="section-sticky">
            <div class="section-inner narrow">
                <div class="section-header">
                    <h2 class="scroll-reveal-clip">Frequently Asked Questions</h2>
                    <p class="scroll-reveal-smooth" style="animation-delay:.1s">
                        Everything you need to know about our AI-powered kidney disease detection platform.
                    </p>
                </div>

                <div class="faq-list">
                    <div
                        v-for="(faq, i) in faqs"
                        :key="i"
                        class="faq-item scroll-reveal-stagger-rotate"
                        :style="{ animationDelay: `${i * 0.08 + 0.2}s` }"
                    >
                        <button type="button" class="faq-btn" @click="toggle(i)">
                            <span>{{ faq.q }}</span>
                            <span class="faq-icon" :class="{ rotated: openFaq === i }">
                                {{ openFaq === i ? '−' : '+' }}
                            </span>
                        </button>
                        <div v-if="openFaq === i" class="faq-answer">{{ faq.a }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Contact ───────────────────────────────── -->
        <section id="contact" class="section-sticky">
            <div class="section-inner narrow">
                <div class="section-header">
                    <h2 class="scroll-reveal-elastic">Get In Touch</h2>
                    <p class="scroll-reveal-smooth" style="animation-delay:.1s">
                        Ready to transform kidney care? Contact us for a demo or more information.
                    </p>
                </div>

                <div class="contact-card scroll-reveal-scale" style="animation-delay:.25s">
                    <form @submit.prevent="submitContact" class="contact-form">
                        <div class="form-row">
                            <div class="form-group scroll-reveal-stagger-left" style="animation-delay:.35s">
                                <label>Name</label>
                                <input v-model="contactForm.name" type="text" placeholder="Your name" required />
                            </div>
                            <div class="form-group scroll-reveal-stagger-right" style="animation-delay:.4s">
                                <label>Email</label>
                                <input v-model="contactForm.email" type="email" placeholder="your@email.com" required />
                            </div>
                        </div>
                        <div class="form-group scroll-reveal-stagger" style="animation-delay:.45s">
                            <label>Subject</label>
                            <input v-model="contactForm.subject" type="text" placeholder="What's this about?" required />
                        </div>
                        <div class="form-group scroll-reveal-stagger" style="animation-delay:.5s">
                            <label>Message</label>
                            <textarea v-model="contactForm.message" rows="4" placeholder="Tell us more about your needs..." required></textarea>
                        </div>
                        <button type="submit" class="btn-submit scroll-reveal-stagger-rotate" style="animation-delay:.6s">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- ── CTA ───────────────────────────────────── -->
        <section id="cta" class="section-sticky">
            <div class="section-inner text-center">
                <h2 class="scroll-reveal-elastic" style="color:white;font-size:2.25rem;margin-bottom:1.5rem">
                    Ready to Transform Kidney Care?
                </h2>
                <p class="scroll-reveal-smooth" style="animation-delay:.12s;color:rgba(255,255,255,.8);font-size:1.1rem;max-width:600px;margin:0 auto 2.5rem">
                    Join hundreds of healthcare providers already using NephroScan to detect CKD earlier and save lives.
                </p>
                <div class="cta-btns">
                    <Link
                        :href="canRegister ? route('register') : route('login')"
                        class="btn-cta-primary scroll-reveal-stagger-scale"
                        style="animation-delay:.3s"
                    >Start Free Trial</Link>
                    <a href="#contact" class="btn-cta-ghost scroll-reveal-stagger-scale" style="animation-delay:.4s">
                        Schedule Demo
                    </a>
                </div>
                <p class="cta-note scroll-reveal-stagger" style="animation-delay:.5s">
                    ✓ No credit card required &nbsp;•&nbsp; ✓ Setup in minutes &nbsp;•&nbsp; ✓ 24/7 Support
                </p>
            </div>
        </section>
        

        <!-- ── Footer ────────────────────────────────── -->
        <footer class="site-footer">
            <div class="footer-inner">
                <div>
                    <div class="footer-logo">
                        <div class="footer-logo-icon">N</div>
                        <span>NephroScan</span>
                    </div>
                    <p class="footer-tagline">AI-powered early detection for chronic kidney disease.</p>
                </div>
                <div>
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Case Studies</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                © 2026 NephroScan. All rights reserved.
                Built with Laravel {{ laravelVersion }} and PHP {{ phpVersion }}
            </div>
        </footer>
    </div>
</template>

<style scoped>
/* ═══════════════════════════════════════════════════════
   BASE
═══════════════════════════════════════════════════════ */
* { box-sizing: border-box; }

/* Hide the native scrollbar on all browsers while keeping scrollability */
:global(html) {
    scrollbar-width: none;       /* Firefox */
    -ms-overflow-style: none;    /* IE / Edge */
    overflow-x: hidden;
}
:global(html::-webkit-scrollbar) {
    display: none;               /* Chrome / Safari / Opera */
}
:global(body) {
    margin: 0;
    overflow-x: hidden;
}

.page-root {
    min-height: 100vh;
    /* Single unified deep-ocean gradient — one colour story top to bottom */
    background: linear-gradient(
        170deg,
        #050e1f 0%,
        #071a38 18%,
        #082d55 36%,
        #093f6e 52%,
        #0a5080 68%,
        #0b6090 82%,
        #0c6e9e 100%
    );
    font-family: 'Inter', sans-serif;
    overflow-x: hidden;
}

/* ═══════════════════════════════════════════════════════
   SCROLL PROGRESS BAR (top horizontal — kept as requested)
═══════════════════════════════════════════════════════ */
.scroll-progress-bar {
    position: fixed;
    top: 0; left: 0;
    height: 3px;
    z-index: 9999;
    width: calc(var(--scroll-progress, 0) * 100%);
    background: linear-gradient(90deg, #38bdf8, #22d3ee, #14b8a6);
    box-shadow: 0 0 12px rgba(56,189,248,.5);
    pointer-events: none;
    will-change: width;
}

/* ═══════════════════════════════════════════════════════
   BACKGROUND BLOBS — subtle, same palette as gradient
═══════════════════════════════════════════════════════ */
.bg-blobs {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
}

.blob { position: absolute; border-radius: 50%; }

.blob-1 { top: 80px;     left: 40px;  width: 320px; height: 320px; background: rgba(56,189,248,.07);  filter: blur(72px); }
.blob-2 { top: 33%;      right: 80px; width: 280px; height: 280px; background: rgba(34,211,238,.06);  filter: blur(72px); }
.blob-3 { bottom: 200px; left: 25%;   width: 260px; height: 260px; background: rgba(14,165,233,.06);  filter: blur(72px); }
.blob-4 { bottom: 80px;  right: 33%;  width: 220px; height: 220px; background: rgba(20,184,166,.07);  filter: blur(72px); }

/* ═══════════════════════════════════════════════════════
   TOP NAV
═══════════════════════════════════════════════════════ */
.top-nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 50;
    background: rgba(5,14,31,.8);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(56,189,248,.1);
}

.nav-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 1.5rem;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.nav-logo { display: flex; align-items: center; gap: 12px; }

.logo-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
}

.logo-text { color: white; font-size: 1.2rem; font-weight: 700; }

.nav-links { display: none; gap: 1.5rem; }
@media (min-width: 768px) { .nav-links { display: flex; } }

.nav-links a {
    color: rgba(255,255,255,.75);
    font-size: .875rem; font-weight: 500;
    text-decoration: none; padding: .5rem 0;
    transition: color .2s;
}
.nav-links a:hover { color: #38bdf8; }

.nav-auth { display: flex; align-items: center; gap: 12px; }

.btn-ghost {
    color: white;
    border: 1px solid rgba(255,255,255,.2);
    padding: .45rem 1rem; border-radius: 8px;
    font-size: .875rem; font-weight: 500;
    text-decoration: none; transition: background .2s;
}
.btn-ghost:hover { background: rgba(255,255,255,.08); }

.btn-primary {
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white; padding: .45rem 1rem; border-radius: 8px;
    font-size: .875rem; font-weight: 500;
    text-decoration: none; transition: opacity .2s, transform .2s;
}
.btn-primary:hover { opacity: .9; transform: translateY(-1px); }

/* ═══════════════════════════════════════════════════════
   SECTIONS — all transparent so the single gradient shows through
═══════════════════════════════════════════════════════ */
.section-sticky {
    position: relative;
    z-index: 10;
    min-height: 100vh;
    padding: 7rem 1.5rem 5rem;
}

.section-inner {
    max-width: 1152px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
}
.section-inner.narrow { max-width: 768px; }

.section-header { text-align: center; margin-bottom: 4rem; }

.section-header h2 {
    font-size: 2.25rem; font-weight: 700;
    color: white; margin-bottom: 1rem;
}

.section-header p {
    font-size: 1.05rem;
    color: rgba(255,255,255,.7);
    max-width: 600px; margin: 0 auto; line-height: 1.7;
}

/* ═══════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════ */
.hero-inner {
    max-width: 1152px; margin: 0 auto;
    text-align: center; position: relative; z-index: 10; padding-top: 2rem;
}

.hero-title {
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    font-weight: 700; color: white; line-height: 1.2;
    margin-bottom: 1.25rem; text-shadow: 0 2px 16px rgba(0,0,0,.4);
}

.hero-gradient-text {
    background: linear-gradient(90deg, #38bdf8, #22d3ee, #14b8a6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.2rem; color: rgba(255,255,255,.75);
    max-width: 680px; margin: 0 auto 2rem; line-height: 1.7;
}

.hero-cta {
    display: flex; flex-wrap: wrap;
    gap: 1rem; justify-content: center; margin-top: 2rem;
}

.btn-hero-primary {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white; font-weight: 600; border-radius: 12px; text-decoration: none;
    box-shadow: 0 4px 20px rgba(56,189,248,.35);
    transition: transform .25s, box-shadow .25s;
}
.btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(56,189,248,.5); }

.btn-hero-ghost {
    padding: 1rem 2rem;
    border: 1.5px solid rgba(255,255,255,.3);
    color: white; font-weight: 600; border-radius: 12px; text-decoration: none;
    background: rgba(255,255,255,.06); backdrop-filter: blur(4px);
    transition: background .2s, transform .25s;
}
.btn-hero-ghost:hover { background: rgba(255,255,255,.12); transform: translateY(-2px); }

.stats-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem; margin-top: 4rem;
    max-width: 800px; margin-inline: auto;
}
@media (min-width: 768px) { .stats-grid { grid-template-columns: repeat(4, 1fr); } }

.stat-card {
    background: rgba(255,255,255,.06);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px; padding: 1.5rem 1rem; text-align: center;
    transition: transform .3s cubic-bezier(.34,1.56,.64,1), background .3s;
}
.stat-card:hover { transform: translateY(-8px) scale(1.02); background: rgba(255,255,255,.1); }

.stat-value { font-size: 1.75rem; font-weight: 700; color: white; }
.stat-label { font-size: .8rem; color: rgba(255,255,255,.6); margin-top: .25rem; }
.stat-icon  { font-size: 1.25rem; margin-top: .5rem; }

/* ═══════════════════════════════════════════════════════
   SERVICES — 3D FLIP CARDS
═══════════════════════════════════════════════════════ */
.services-grid {
    display: grid; grid-template-columns: 1fr; gap: 2rem;
}
@media (min-width: 768px)  { .services-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .services-grid { grid-template-columns: repeat(3, 1fr); } }

.scene-3d { perspective: 1000px; min-height: 320px; }

.card-3d {
    position: relative; width: 100%; height: 100%; min-height: 320px;
    transform-style: preserve-3d;
    transition: transform .8s cubic-bezier(.23,1,.32,1); cursor: pointer;
}
.card-3d:hover { transform: rotateY(180deg); }

.card-3d-front, .card-3d-back {
    position: absolute; inset: 0;
    backface-visibility: hidden; border-radius: 16px; overflow: hidden; padding: 2rem;
}

.card-3d-front {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    backdrop-filter: blur(10px);
}
.card-3d-front h3 { font-size: 1.1rem; font-weight: 600; color: white; margin: 1rem 0 .75rem; }
.card-3d-front p  { color: rgba(255,255,255,.65); line-height: 1.6; font-size: .95rem; }

.card-3d-back {
    transform: rotateY(180deg);
    display: flex; align-items: center; justify-content: center;
}

.card-back-inner { text-align: center; color: white; }
.card-back-inner h3 { font-size: 1.1rem; font-weight: 700; margin: .5rem 0; }
.card-back-inner p  { font-size: .85rem; opacity: .9; }

.card-back-arrow {
    width: 48px; height: 48px; border-radius: 50%;
    background: rgba(255,255,255,.2);
    display: flex; align-items: center; justify-content: center;
    margin: 1.5rem auto 0; font-size: 1.2rem;
}

.service-icon {
    width: 64px; height: 64px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; color: white;
    box-shadow: 0 4px 14px rgba(0,0,0,.25); margin-bottom: 1rem;
}

/* ═══════════════════════════════════════════════════════
   BLOGS
═══════════════════════════════════════════════════════ */
.blogs-grid { display: grid; grid-template-columns: 1fr; gap: 2rem; }
@media (min-width: 768px) { .blogs-grid { grid-template-columns: repeat(3, 1fr); } }

.blog-card {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    backdrop-filter: blur(10px);
    border-radius: 16px; overflow: hidden;
    transition: transform .4s cubic-bezier(.34,1.2,.64,1), background .3s;
}
.blog-card:hover { transform: translateY(-8px) scale(1.02); background: rgba(255,255,255,.1); }

.blog-img-wrap { width: 100%; height: 192px; overflow: hidden; }
.blog-img-wrap img {
    width: 100%; height: 100%; object-fit: cover; display: block;
    transition: transform .6s cubic-bezier(.34,1.2,.64,1);
}
.blog-card:hover .blog-img-wrap img { transform: scale(1.1); }

.blog-body    { padding: 1.5rem; }
.blog-category{ font-size: .85rem; font-weight: 500; color: #38bdf8; }
.blog-body h3 { font-size: 1.05rem; font-weight: 600; color: white; margin: .5rem 0 .75rem; }
.blog-body p  { font-size: .875rem; color: rgba(255,255,255,.65); line-height: 1.6; }

.blog-footer {
    display: flex; justify-content: space-between; align-items: center;
    margin-top: 1rem; font-size: .85rem; color: rgba(255,255,255,.4);
}
.read-more { color: #38bdf8; font-weight: 500; }

/* ═══════════════════════════════════════════════════════
   FAQ
═══════════════════════════════════════════════════════ */
.faq-list { display: flex; flex-direction: column; gap: 1rem; }

.faq-item {
    background: rgba(255,255,255,.06);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px; padding: 1.5rem;
}

.faq-btn {
    width: 100%; display: flex; justify-content: space-between; align-items: center;
    background: none; border: none; cursor: pointer;
    font-size: 1rem; font-weight: 600; color: white;
    text-align: left; padding: 0; transition: color .2s;
}
.faq-btn:hover { color: #38bdf8; }

.faq-icon {
    color: #38bdf8; font-size: 1.25rem;
    transition: transform .3s; flex-shrink: 0; margin-left: 1rem;
}
.faq-icon.rotated { transform: rotate(180deg); }

.faq-answer {
    margin-top: 1rem; color: rgba(255,255,255,.65);
    line-height: 1.7; font-size: .95rem;
}

/* ═══════════════════════════════════════════════════════
   CONTACT
═══════════════════════════════════════════════════════ */
.contact-card {
    background: rgba(255,255,255,.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px; padding: 2rem;
}

.contact-form { display: flex; flex-direction: column; gap: 1.5rem; }

.form-row { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
@media (min-width: 768px) { .form-row { grid-template-columns: 1fr 1fr; } }

.form-group { display: flex; flex-direction: column; gap: .5rem; }

.form-group label { font-size: .875rem; font-weight: 500; color: rgba(255,255,255,.75); }

.form-group input,
.form-group textarea {
    padding: .75rem 1rem;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 10px; color: white;
    font-size: .95rem; font-family: inherit; outline: none;
    transition: border-color .2s, box-shadow .2s, transform .2s;
}
.form-group input::placeholder,
.form-group textarea::placeholder { color: rgba(255,255,255,.3); }

.form-group input:hover,
.form-group textarea:hover {
    transform: translateY(-1px);
    border-color: rgba(56,189,248,.4);
}
.form-group input:focus,
.form-group textarea:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,.15);
}

.form-group textarea { resize: vertical; min-height: 100px; }

.btn-submit {
    width: 100%; padding: .875rem;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white; font-weight: 600; font-size: 1rem;
    font-family: inherit; border: none; border-radius: 10px; cursor: pointer;
    transition: transform .25s, box-shadow .25s, opacity .2s;
}
.btn-submit:hover  { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(56,189,248,.4); }
.btn-submit:active { transform: translateY(0); opacity: .9; }

/* ═══════════════════════════════════════════════════════
   CTA
═══════════════════════════════════════════════════════ */
.cta-btns { display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center; }

.btn-cta-primary {
    padding: 1rem 2rem; background: white; color: #082d55;
    font-weight: 700; border-radius: 12px; text-decoration: none;
    box-shadow: 0 4px 16px rgba(0,0,0,.2);
    transition: transform .25s, box-shadow .25s;
}
.btn-cta-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,.28); }

.btn-cta-ghost {
    padding: 1rem 2rem;
    border: 1.5px solid rgba(255,255,255,.3);
    color: white; font-weight: 600; border-radius: 12px; text-decoration: none;
    transition: background .2s, transform .25s;
}
.btn-cta-ghost:hover { background: rgba(255,255,255,.1); transform: translateY(-2px); }

.cta-note { color: rgba(255,255,255,.55); font-size: .875rem; margin-top: 2.5rem; }

/* ═══════════════════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════════════════ */
.site-footer {
    background: rgba(0,0,0,.35);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(255,255,255,.07);
    color: white; padding: 3rem 1.5rem;
}

.footer-inner {
    max-width: 1152px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr; gap: 2rem;
}
@media (min-width: 768px) { .footer-inner { grid-template-columns: repeat(4, 1fr); } }

.footer-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; }

.footer-logo-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 1.1rem; color: white;
}

.footer-logo span { font-size: 1.2rem; font-weight: 700; }
.footer-tagline   { color: rgba(255,255,255,.45); font-size: .875rem; line-height: 1.5; }

.site-footer h4 { font-weight: 600; margin-bottom: 1rem; color: white; }

.site-footer ul {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: .5rem;
}
.site-footer ul a {
    color: rgba(255,255,255,.45); font-size: .875rem;
    text-decoration: none; transition: color .2s, transform .2s; display: inline-block;
}
.site-footer ul a:hover { color: #38bdf8; transform: translateX(4px); }

.footer-bottom {
    max-width: 1152px; margin: 2rem auto 0; padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,.07);
    text-align: center; color: rgba(255,255,255,.3); font-size: .875rem;
}

/* ═══════════════════════════════════════════════════════
   SCROLL REVEAL ANIMATIONS
═══════════════════════════════════════════════════════ */
@keyframes revealUp {
    from { opacity: 0; transform: translateY(48px) scale(0.96); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes revealUpSpring {
    from { opacity: 0; transform: translateY(56px) scale(0.92); }
    70%  { transform: translateY(-6px) scale(1.02); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes revealLeft {
    from { opacity: 0; transform: translateX(-64px) rotate(-1.5deg); }
    to   { opacity: 1; transform: translateX(0) rotate(0); }
}
@keyframes revealRight {
    from { opacity: 0; transform: translateX(64px) rotate(1.5deg); }
    to   { opacity: 1; transform: translateX(0) rotate(0); }
}
@keyframes revealScale {
    from { opacity: 0; transform: scale(0.72); }
    to   { opacity: 1; transform: scale(1); }
}
@keyframes revealScaleBounce {
    0%   { opacity: 0; transform: scale(0.6); }
    55%  { transform: scale(1.08); }
    75%  { transform: scale(0.96); }
    100% { opacity: 1; transform: scale(1); }
}
@keyframes revealRotate {
    from { opacity: 0; transform: translateY(32px) rotate(-4deg); }
    to   { opacity: 1; transform: translateY(0) rotate(0); }
}
@keyframes revealClipUp {
    from { opacity: 0; transform: translateY(32px); clip-path: inset(100% 0 0 0 round 12px); }
    to   { opacity: 1; transform: translateY(0);    clip-path: inset(0 0 0 0 round 12px); }
}
@keyframes revealSmooth {
    from { opacity: 0; transform: translateY(28px); filter: blur(4px); }
    to   { opacity: 1; transform: translateY(0);    filter: blur(0); }
}
@keyframes revealElastic {
    0%   { opacity: 0; transform: translateY(40px) scale(0.96); }
    60%  { opacity: 1; transform: translateY(-4px) scale(1.01); }
    80%  { transform: translateY(2px) scale(0.995); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}

/* Hidden base states */
.scroll-reveal-spring        { opacity: 0; transform: translateY(56px) scale(0.92); }
.scroll-reveal-smooth        { opacity: 0; transform: translateY(28px); filter: blur(4px); }
.scroll-reveal-elastic       { opacity: 0; transform: translateY(40px) scale(0.96); }
.scroll-reveal-clip          { opacity: 0; transform: translateY(32px); clip-path: inset(100% 0 0 0); }
.scroll-reveal-scale         { opacity: 0; transform: scale(0.88); }
.scroll-reveal-stagger       { opacity: 0; transform: translateY(40px); }
.scroll-reveal-stagger-left  { opacity: 0; transform: translateX(-48px) rotate(-1deg); }
.scroll-reveal-stagger-right { opacity: 0; transform: translateX(48px) rotate(1deg); }
.scroll-reveal-stagger-scale { opacity: 0; transform: scale(0.85); }
.scroll-reveal-stagger-rotate{ opacity: 0; transform: translateY(28px) rotate(-2deg); }

/* Triggered by IntersectionObserver adding .section-visible */
.section-visible .scroll-reveal-spring        { animation: revealUpSpring    .9s  cubic-bezier(.34,1.56,.64,1) forwards; }
.section-visible .scroll-reveal-smooth        { animation: revealSmooth      .8s  cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-elastic       { animation: revealElastic     .95s cubic-bezier(.34,1.2,.64,1)  forwards; }
.section-visible .scroll-reveal-clip          { animation: revealClipUp      .9s  cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-scale         { animation: revealScale       .75s cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-stagger       { animation: revealUp          .85s cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-stagger-left  { animation: revealLeft        .8s  cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-stagger-right { animation: revealRight       .8s  cubic-bezier(.22,1,.36,1)    forwards; }
.section-visible .scroll-reveal-stagger-scale { animation: revealScaleBounce .85s cubic-bezier(.34,1.2,.64,1)  forwards; }
.section-visible .scroll-reveal-stagger-rotate{ animation: revealRotate      .8s  cubic-bezier(.22,1,.36,1)    forwards; }

/* ═══════════════════════════════════════════════════════
   BLOB FLOAT ANIMATIONS
═══════════════════════════════════════════════════════ */
@keyframes floatSlow   { 0%,100% { transform: translateY(0) rotate(0); } 33% { transform: translateY(-25px) rotate(3deg); } 66% { transform: translateY(-15px) rotate(-2deg); } }
@keyframes floatMedium { 0%,100% { transform: translateY(0) scale(1); }  50% { transform: translateY(-20px) scale(1.05); } }
@keyframes floatFast   { 0%,100% { transform: translateY(0); } 25% { transform: translateY(-12px) rotate(2deg); } 75% { transform: translateY(-8px) rotate(-1deg); } }

.animate-float-slow   { animation: floatSlow   6s ease-in-out infinite; }
.animate-float-medium { animation: floatMedium 4s ease-in-out infinite; }
.animate-float-fast   { animation: floatFast   3s ease-in-out infinite; }

/* ═══════════════════════════════════════════════════════
   ACCESSIBILITY
═══════════════════════════════════════════════════════ */
@media (prefers-reduced-motion: reduce) {
    .scroll-reveal-spring,
    .scroll-reveal-smooth,
    .scroll-reveal-elastic,
    .scroll-reveal-clip,
    .scroll-reveal-scale,
    .scroll-reveal-stagger,
    .scroll-reveal-stagger-left,
    .scroll-reveal-stagger-right,
    .scroll-reveal-stagger-scale,
    .scroll-reveal-stagger-rotate {
        opacity: 1 !important; transform: none !important;
        filter: none !important; clip-path: none !important; animation: none !important;
    }
    .card-3d:hover { transform: none; }
    .animate-float-slow, .animate-float-medium, .animate-float-fast { animation: none; }
}

/* ═══════════════════════════════════════════════════════
   FOCUS
═══════════════════════════════════════════════════════ */
button:focus-visible, a:focus-visible {
    outline: 2px solid #38bdf8;
    outline-offset: 2px; border-radius: 4px;
}

@media (max-width: 768px) {
    .section-sticky { padding: 5rem 1rem 4rem; }
}
</style>