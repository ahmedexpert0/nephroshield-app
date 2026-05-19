<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status:           { type: String  },
});

const form = useForm({
    email:    '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in — NephroShield" />

    <component :is="'link'" rel="preconnect" href="https://fonts.googleapis.com" />
    <component :is="'link'" rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <component :is="'link'" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <div class="auth-shell">

        <!-- ── LEFT PANEL ── -->
        <div class="auth-left">
            <div class="auth-left-inner">

                <!-- Logo -->
                <div class="auth-brand">
                    <img src="/images/logo_silver.png" alt="NephroShield" class="pd-sb-logo-img" />
                 <span class="pd-sb-logo-name">NephroShield</span>
                </div>

                <!-- Headline -->
                <div class="auth-left-copy">
                    <h1 class="auth-tagline">Protect kidney health<br><span>before it's too late.</span></h1>
                    <p class="auth-tagline-sub">AI-powered CKD detection for nephrologists across the MENA region.</p>
                </div>

                <!-- Feature pills -->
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

                <!-- Stat row -->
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

        <!-- ── RIGHT PANEL ── -->
        <div class="auth-right">
            <div class="auth-form-wrap">

                <!-- Mobile logo -->
                <div class="auth-mobile-logo">
                    <div class="auth-logo-icon auth-logo-icon--sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <span class="auth-brand-name auth-brand-name--dark">NephroShield</span>
                </div>

                <h2 class="auth-form-title">Welcome back</h2>
                <p class="auth-form-sub">Sign in to your clinical dashboard</p>

                <!-- Status -->
                <div v-if="status" class="auth-status">{{ status }}</div>

                <form @submit.prevent="submit" class="auth-form">
                    <div class="auth-field">
                        <InputLabel for="email" value="Email address" class="auth-label" />
                        <TextInput
                            id="email" type="email"
                            v-model="form.email"
                            class="auth-input"
                            placeholder="doctor@clinic.com"
                            required autofocus autocomplete="username"
                        />
                        <InputError :message="form.errors.email" class="auth-error" />
                    </div>

                    <div class="auth-field">
                        <div class="auth-label-row">
                            <InputLabel for="password" value="Password" class="auth-label" />
                            <Link v-if="canResetPassword" :href="route('password.request')" class="auth-forgot">
                                Forgot password?
                            </Link>
                        </div>
                        <TextInput
                            id="password" type="password"
                            v-model="form.password"
                            class="auth-input"
                            placeholder="••••••••"
                            required autocomplete="current-password"
                        />
                        <InputError :message="form.errors.password" class="auth-error" />
                    </div>

                    <label class="auth-remember">
                        <Checkbox name="remember" v-model:checked="form.remember" />
                        <span>Remember me</span>
                    </label>

                    <button type="submit" class="auth-btn" :disabled="form.processing">
                        <span v-if="form.processing" class="auth-btn-loading">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="spin"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                            Signing in...
                        </span>
                        <span v-else>Sign in →</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Don't have an account?
                    <Link :href="route('register')" class="auth-switch-link">Register as a doctor</Link>
                </p>

                <p class="auth-footer-note">
                    Patients log in using the same form with their assigned credentials.
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>

*,*::before,*::after { box-sizing: border-box; margin: 0; padding: 0; }

.auth-shell {
    display: flex;
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
}

/* ── LEFT ── */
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

/* ── RIGHT ── */
.auth-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8FAFC;
    padding: 2rem 1.5rem;
}
.auth-form-wrap { width: 100%; max-width: 420px; }

.auth-mobile-logo {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 2rem;
}
@media (min-width: 900px) { .auth-mobile-logo { display: none; } }

.auth-form-title { font-size: 1.75rem; font-weight: 800; color: #0F172A; letter-spacing: -.03em; }
.auth-form-sub   { font-size: .9rem; color: #64748B; margin-top: .35rem; margin-bottom: 2rem; }

.auth-status { background: #F0FDFA; border: 1px solid #99F6E4; color: #134E4A; border-radius: 10px; padding: .75rem 1rem; font-size: .875rem; font-weight: 500; margin-bottom: 1.25rem; }

.auth-form { display: flex; flex-direction: column; gap: 1.25rem; }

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
:deep(.auth-input) { all: unset; }

:deep(.auth-error) { font-size: .78rem; color: #DC2626; margin-top: .2rem; }

.auth-remember { display: flex; align-items: center; gap: .625rem; font-size: .85rem; color: #475569; cursor: pointer; }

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

.pd-sb-logo-img {
    width: 150px;
    height: 150px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Style the logo text */
.pd-sb-logo-name {
  font-family: 'Poppins';  /* modern font stack */
  font-size: 2.2rem;         /* size: adjust as needed (2rem, 32px, etc.) */
  font-weight: 700;          /* bold (400 normal, 600 semi-bold, 700 bold) */
  color: #1e466e;            /* deep professional blue – change any color */
  letter-spacing: 1.5px;     /* spacing between letters */
  text-transform: none;      /* 'uppercase', 'lowercase', or 'capitalize' */
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05); /* subtle depth (optional) */
  background: linear-gradient(135deg, #1e466e, #2a7f6e); /* gradient color (optional) */
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;        /* enables gradient text – remove if you want solid color */
  display: inline-block;     /* ensures proper clipping for gradient */
}
.pd-sb-logo-name:hover {
  color: #acacac;   /* change on hover */
  transition: 0.3s;
}
</style>