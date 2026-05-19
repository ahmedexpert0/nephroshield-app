<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Multiselect from '@vueform/multiselect';
import '@vueform/multiselect/themes/default.css';

const specialties = [
    { value: 'nephrology', label: 'Nephrology' },
    { value: 'cardiology', label: 'Cardiology' },
    { value: 'general_medicine', label: 'General Medicine' },
    { value: 'endocrinology', label: 'Endocrinology' },
    { value: 'pulmonology', label: 'Pulmonology' },
    { value: 'gastroenterology', label: 'Gastroenterology' },
    { value: 'dermatology', label: 'Dermatology' },
    { value: 'psychiatry', label: 'Psychiatry' },
    { value: 'rheumatology', label: 'Rheumatology' },
];

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    user_type: 'doctor',
    specialty: '',
    hospital: '',
    license_number: '',
});

const submit = () => {
    form.post(route('register'));
};
</script>

<template>
    <Head title="Register — NephroShield" />

    <!-- Google Fonts: Plus Jakarta Sans & Poppins (for logo) -->
    <component :is="'link'" rel="preconnect" href="https://fonts.googleapis.com" />
    <component :is="'link'" rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <component :is="'link'" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@400;700&display=swap" rel="stylesheet" />

    <div class="auth-shell">
        <!-- LEFT PANEL (brand & stats) -->
        <div class="auth-left">
            <div class="auth-left-inner">
                <div class="auth-brand">
                    <img src="/images/logo_silver.png" alt="NephroShield" class="pd-sb-logo-img" />
                    <span class="pd-sb-logo-name">NephroShield</span>
                </div>

                <div class="auth-left-copy">
                    <h1 class="auth-tagline">Protect kidney health<br><span>before it's too late.</span></h1>
                    <p class="auth-tagline-sub">AI-powered CKD detection for nephrologists across the MENA region.</p>
                </div>

                <div class="auth-features">
                    <div class="auth-feature">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        95.4% model accuracy
                    </div>
                    <div class="auth-feature">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Secure patient records
                    </div>
                    <div class="auth-feature">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Real-time AI predictions
                    </div>
                    <div class="auth-feature">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Arabic · French · English
                    </div>
                </div>

                <div class="auth-stats">
                    <div class="auth-stat">
                        <span class="auth-stat-val">50K+</span>
                        <span class="auth-stat-lbl">Training records</span>
                    </div>
                    <div class="auth-stat-divider"></div>
                    <div class="auth-stat">
                        <span class="auth-stat-val">5</span>
                        <span class="auth-stat-lbl">CKD stages</span>
                    </div>
                    <div class="auth-stat-divider"></div>
                    <div class="auth-stat">
                        <span class="auth-stat-val">45%</span>
                        <span class="auth-stat-lbl">Dialysis reduction</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL (registration form) -->
        <div class="auth-right">
            <div class="auth-form-wrap">
                <!-- Mobile logo (visible only on small screens) -->
                <div class="auth-mobile-logo">
                    <div class="auth-logo-icon auth-logo-icon--sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <span class="auth-brand-name auth-brand-name--dark">NephroShield</span>
                </div>

                <h2 class="auth-form-title">Create an account</h2>
                <p class="auth-form-sub">Join as a doctor and start protecting kidney health</p>

                <form @submit.prevent="submit" class="auth-form">
                    <!-- Two-column grid for basic info -->
                    <div class="auth-grid">
                        <div class="auth-field">
                            <InputLabel for="name" value="Full name" class="auth-label" required />
                            <TextInput id="name" type="text" v-model="form.name" class="auth-input" placeholder="Dr. Ahmed Mansour" required autofocus />
                            <InputError :message="form.errors.name" class="auth-error" />
                        </div>

                        <div class="auth-field">
                            <InputLabel for="email" value="Email address" class="auth-label" required />
                            <TextInput id="email" type="email" v-model="form.email" class="auth-input" placeholder="doctor@clinic.com" required />
                            <InputError :message="form.errors.email" class="auth-error" />
                        </div>

                        <div class="auth-field">
                            <InputLabel for="password" value="Password" class="auth-label" required />
                            <TextInput id="password" type="password" v-model="form.password" class="auth-input" placeholder="••••••••" required />
                            <InputError :message="form.errors.password" class="auth-error" />
                        </div>

                        <div class="auth-field">
                            <InputLabel for="password_confirmation" value="Confirm password" class="auth-label" required />
                            <TextInput id="password_confirmation" type="password" v-model="form.password_confirmation" class="auth-input" placeholder="••••••••" required />
                            <InputError :message="form.errors.password_confirmation" class="auth-error" />
                        </div>
                    </div>

                    <!-- Professional section -->
                    <div class="auth-section-title">Professional information</div>

                    <div class="auth-grid">
                        <div class="auth-field">
                            <InputLabel for="specialty" value="Specialty" class="auth-label" />
                            <Multiselect
                                v-model="form.specialty"
                                :options="specialties"
                                label="label"
                                valueProp="value"
                                placeholder="Select your specialty"
                                :searchable="true"
                                :canClear="true"
                                :class="{'border-red-500': form.errors.specialty}"
                            />
                            <InputError :message="form.errors.specialty" class="auth-error" />
                        </div>

                        <div class="auth-field">
                            <InputLabel for="hospital" value="Hospital / Clinic" class="auth-label" />
                            <TextInput id="hospital" type="text" v-model="form.hospital" class="auth-input" placeholder="e.g., Cairo University Hospital" />
                            <InputError :message="form.errors.hospital" class="auth-error" />
                        </div>

                        <div class="auth-field">
                            <InputLabel for="license_number" value="License number (optional)" class="auth-label" />
                            <TextInput id="license_number" type="text" v-model="form.license_number" class="auth-input" placeholder="e.g., MED-12345" />
                            <InputError :message="form.errors.license_number" class="auth-error" />
                        </div>
                    </div>

                    <!-- Important notice -->
                    <div class="auth-notice">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><strong>Note:</strong> Only doctors can register. Patients will receive accounts from their doctor.</span>
                    </div>

                    <button type="submit" class="auth-btn" :disabled="form.processing">
                        <span v-if="form.processing" class="auth-btn-loading">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="spin"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                            Creating account...
                        </span>
                        <span v-else>Register as Doctor →</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Already have an account?
                    <Link :href="route('login')" class="auth-switch-link">Sign in</Link>
                </p>

                <p class="auth-footer-note">
                    By registering, you agree to our clinical data handling policies.
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* ===== GLOBAL RESET + SHELL (same as login) ===== */
*,*::before,*::after { box-sizing: border-box; margin: 0; padding: 0; }

.auth-shell {
    display: flex;
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}

/* LEFT PANEL (gradient + content) */
.auth-left {
    display: none;
    width: 50%;
    background: linear-gradient(145deg, #0F172A 0%, #134E4A 60%, #0D9488 100%);
    padding: 3rem;
    position: relative;
    overflow: hidden;
}
.auth-left::before {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: rgba(13,148,136,.15);
    top: -100px; right: -100px;
    pointer-events: none;
}
.auth-left::after {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(13,148,136,.1);
    bottom: -50px; left: -50px;
    pointer-events: none;
}
@media (min-width: 900px) { .auth-left { display: flex; align-items: center; } }

.auth-left-inner { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 2.5rem; }

.auth-brand { display: flex; align-items: center; gap: 12px; }
.auth-logo-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: rgba(255,255,255,.15);
    backdrop-filter: blur(8px);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.auth-logo-icon svg { width: 22px; height: 22px; }
.auth-logo-icon--sm { width: 32px; height: 32px; background: linear-gradient(135deg, #0D9488, #0F766E); }
.auth-logo-icon--sm svg { width: 17px; height: 17px; }

.auth-brand-name { font-size: 1.1rem; font-weight: 800; color: white; letter-spacing: -.02em; }
.auth-brand-name--dark { background: linear-gradient(135deg, #0D9488, #2563EB); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

.auth-tagline { font-size: clamp(1.75rem, 3vw, 2.4rem); font-weight: 800; color: white; line-height: 1.2; letter-spacing: -.03em; }
.auth-tagline span { color: #5EEAD4; }
.auth-tagline-sub { color: rgba(255,255,255,.65); font-size: .95rem; line-height: 1.6; margin-top: .75rem; }

.auth-features { display: flex; flex-direction: column; gap: .625rem; }
.auth-feature {
    display: flex; align-items: center; gap: .625rem;
    color: rgba(255,255,255,.85); font-size: .875rem; font-weight: 500;
}
.auth-feature svg { color: #5EEAD4; flex-shrink: 0; }

.auth-stats { display: flex; align-items: center; gap: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.12); }
.auth-stat { display: flex; flex-direction: column; gap: .2rem; }
.auth-stat-val { font-size: 1.5rem; font-weight: 800; color: white; letter-spacing: -.04em; }
.auth-stat-lbl { font-size: .72rem; color: rgba(255,255,255,.5); font-weight: 500; }
.auth-stat-divider { width: 1px; height: 36px; background: rgba(255,255,255,.12); }

/* ===== RIGHT PANEL (form) ===== */
.auth-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8FAFC;
    padding: 2rem 1.5rem;
}
.auth-form-wrap { width: 100%; max-width: 560px; }  /* wider for 2‑column grid */

.auth-mobile-logo {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 2rem;
}
@media (min-width: 900px) { .auth-mobile-logo { display: none; } }

.auth-form-title { font-size: 1.75rem; font-weight: 800; color: #0F172A; letter-spacing: -.03em; }
.auth-form-sub   { font-size: .9rem; color: #64748B; margin-top: .35rem; margin-bottom: 1.5rem; }

.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* 2‑column responsive grid */
.auth-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 640px) {
    .auth-grid { grid-template-columns: 1fr 1fr; }
}

.auth-section-title {
    font-size: 0.9rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0.25rem 0 -0.5rem 0;
    border-left: 3px solid #0D9488;
    padding-left: 0.6rem;
}

.auth-field { display: flex; flex-direction: column; gap: .4rem; }

.auth-label-row { display: flex; justify-content: space-between; align-items: center; }
.auth-forgot { font-size: .78rem; color: #0D9488; font-weight: 600; text-decoration: none; }
.auth-forgot:hover { color: #0F766E; text-decoration: underline; }

:deep(.auth-label) { font-size: .825rem; font-weight: 600; color: #334155; }

.auth-input {
    width: 100%; padding: .75rem 1rem;
    background: white; border: 1.5px solid #E2E8F0;
    border-radius: 10px; color: #0F172A;
    font-size: .9rem; font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.auth-input:focus { border-color: #0D9488; box-shadow: 0 0 0 3px rgba(13,148,136,.12); }
.auth-input::placeholder { color: #CBD5E1; }

:deep(.auth-error) { font-size: .78rem; color: #DC2626; margin-top: .2rem; }

/* Multiselect styling to match inputs */
:deep(.multiselect) {
    border: 1.5px solid #E2E8F0 !important;
    border-radius: 10px !important;
    background: white !important;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
}
:deep(.multiselect__input) {
    font-family: inherit !important;
}
:deep(.multiselect.is-open) {
    border-color: #0D9488 !important;
    box-shadow: 0 0 0 3px rgba(13,148,136,.12) !important;
}
:deep(.multiselect__tag) {
    background: #0D9488 !important;
}

.auth-notice {
    background: #F0FDF4;
    border-left: 4px solid #0D9488;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-size: 0.8rem;
    color: #14532d;
    display: flex;
    gap: 0.75rem;
    align-items: center;
}
.auth-notice svg {
    flex-shrink: 0;
    stroke: #0D9488;
}

.auth-btn {
    width: 100%; padding: .875rem;
    background: #0D9488; color: white;
    border: none; border-radius: 10px;
    font-size: .95rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 16px rgba(13,148,136,.3);
    transition: background .2s, transform .2s, box-shadow .2s;
    margin-top: .25rem;
}
.auth-btn:hover:not(:disabled) { background: #0F766E; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(13,148,136,.35); }
.auth-btn:disabled { opacity: .6; cursor: not-allowed; }
.auth-btn-loading { display: flex; align-items: center; gap: .5rem; }

@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin .8s linear infinite; }

.auth-switch { text-align: center; font-size: .875rem; color: #64748B; margin-top: 1.5rem; }
.auth-switch-link { color: #0D9488; font-weight: 600; text-decoration: none; }
.auth-switch-link:hover { text-decoration: underline; }

.auth-footer-note { text-align: center; font-size: .75rem; color: #94A3B8; margin-top: 1rem; line-height: 1.5; }

a:focus-visible, button:focus-visible { outline: 2px solid #0D9488; outline-offset: 2px; border-radius: 4px; }

/* Logo image + text styles (exactly as requested) */
.pd-sb-logo-img {
    width: 150px;
    height: 150px;
    object-fit: contain;
    flex-shrink: 0;
}

.pd-sb-logo-name {
    font-family: 'Poppins', 'Plus Jakarta Sans', sans-serif;
    font-size: 2.2rem;
    font-weight: 700;
    color: #1e466e;
    letter-spacing: 1.5px;
    text-transform: none;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05);
    background: linear-gradient(135deg, #1e466e, #2a7f6e);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    display: inline-block;
}
.pd-sb-logo-name:hover {
    color: #acacac;
    transition: 0.3s;
}
</style>