<script setup>
import { ref, computed } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";

const page = usePage();
const user = computed(() => page.props.auth.user);

const sidebarOpen = ref(false);

const navItems = [
    {
        label: "Dashboard",
        route: "doctor.dashboard",
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>`,
    },
    {
        label: "My Patients",
        route: "doctor.patients.index",
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    },
    {
        label: "Clinical Records",
        route: "clinical-records.index",
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`,
    },
    {
        label: "AI Assessment",
        route: "ckd.assessment",
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 10 10H12V2z"/><path d="M21.18 8.02A10 10 0 0 0 12 2v10l9.18-3.98z"/></svg>`,
        accent: true,
    },
    {
        label: "Profile",
        route: "profile.edit",
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
    },
];

const isActive = (routeName) => {
    try {
        return route().current(routeName);
    } catch {
        return false;
    }
};

const logout = () => router.post(route("logout"));

const today = new Date().toLocaleDateString("en-GB", {
    weekday: "short",
    day: "numeric",
    month: "short",
    year: "numeric",
});

const userInitials = computed(() => {
    if (!user.value?.name) return "?";
    return user.value.name
        .split(" ")
        .map((n) => n[0])
        .join("")
        .slice(0, 2)
        .toUpperCase();
});
</script>

<template>
    <div class="app-shell">
        <!-- ══ SIDEBAR OVERLAY (mobile) ══ -->
        <div
            v-if="sidebarOpen"
            class="sidebar-overlay"
            @click="sidebarOpen = false"
            aria-hidden="true"
        ></div>

        <!-- ══ SIDEBAR ══ -->
        <aside class="sidebar" :class="{ open: sidebarOpen }">
            <!-- Logo -->
            <div class="sidebar-logo">
                <Link :href="route('doctor.dashboard')" class="logo-link">
                    <div class="logo-icon">
                        <img
                            src="/images/logo_silver.png"
                            alt="NephroShield silver logo"
                            class="logo-img"
                        />
                    </div>
                    <span class="logo-name">NephroShield</span>
                </Link>
            </div>

            <!-- Nav label -->
            <div class="nav-section-label">Navigation</div>

            <!-- Nav items -->
            <nav class="sidebar-nav">
                <Link
                    v-for="item in navItems"
                    :key="item.route"
                    :href="route(item.route)"
                    class="nav-item"
                    :class="{
                        'nav-item--active': isActive(item.route),
                        'nav-item--accent':
                            item.accent && !isActive(item.route),
                    }"
                    @click="sidebarOpen = false"
                >
                    <span class="nav-icon" v-html="item.icon"></span>
                    <span class="nav-label">{{ item.label }}</span>
                    <span
                        v-if="item.accent && !isActive(item.route)"
                        class="nav-badge"
                        >AI</span
                    >
                </Link>
            </nav>

            <!-- Spacer -->
            <div class="sidebar-spacer"></div>

            <!-- Bottom section -->
            <div class="sidebar-bottom">
                <!-- User card -->
                <div class="user-card">
                    <div class="user-avatar">{{ userInitials }}</div>
                    <div class="user-info">
                        <div class="user-name">{{ user?.name }}</div>
                        <div class="user-role">Doctor</div>
                    </div>
                </div>

                <!-- Sign out -->
                <button class="signout-btn" @click="logout">
                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Sign out
                </button>
            </div>
        </aside>

        <!-- ══ MAIN AREA ══ -->
        <div class="main-area">
            <!-- Top bar -->
            <header class="topbar">
                <!-- Mobile hamburger -->
                <button
                    class="hamburger"
                    @click="sidebarOpen = !sidebarOpen"
                    aria-label="Toggle menu"
                >
                    <svg
                        width="22"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>

                <!-- Page title slot -->
                <div class="topbar-title">
                    <slot name="header" />
                </div>

                <div class="topbar-right">
                    <!-- Date -->
                    <div class="topbar-date">
                        <svg
                            width="15"
                            height="15"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect
                                x="3"
                                y="4"
                                width="18"
                                height="18"
                                rx="2"
                                ry="2"
                            />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        {{ today }}
                    </div>

                    <!-- Quick add patient -->
                    <Link
                        :href="route('doctor.patients.create')"
                        class="topbar-cta"
                    >
                        <svg
                            width="15"
                            height="15"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        Add Patient
                    </Link>

                    <!-- User avatar -->
                    <div class="topbar-avatar">{{ userInitials }}</div>
                </div>
            </header>

            <!-- Page content -->
            <main class="page-content">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
/* ══════════════════════════════════════════
   TOKENS
══════════════════════════════════════════ */
.app-shell {
    --sidebar-w: 240px;
    --sidebar-bg: #0f172a;
    --sidebar-hover: rgba(255, 255, 255, 0.06);
    --sidebar-active: #1e293b;
    --teal: #0d9488;
    --teal-d: #0f766e;
    --teal-20: rgba(13, 148, 136, 0.2);
    --teal-10: rgba(13, 148, 136, 0.1);
    --text-primary: #f1f5f9;
    --text-muted: #64748b;
    --text-faint: #334155;
    --border: rgba(255, 255, 255, 0.07);
    --content-bg: #f8fafc;
    --topbar-h: 60px;
    --radius: 10px;
    --font: "Plus Jakarta Sans", system-ui, sans-serif;

    display: flex;
    min-height: 100vh;
    font-family: var(--font);
    background: var(--content-bg);
}

/* ══════════════════════════════════════════
   SIDEBAR
══════════════════════════════════════════ */
.sidebar {
    width: var(--sidebar-w);
    background: var(--sidebar-bg);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    z-index: 50;
    border-right: 1px solid var(--border);
    transform: translateX(-100%);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
}
@media (min-width: 900px) {
    .sidebar {
        transform: none;
    }
}
.sidebar.open {
    transform: none;
}

/* Logo */
.sidebar-logo {
    padding: 1.25rem 1rem 1rem;
    border-bottom: 1px solid var(--border);
}
.logo-link {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
.logo-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
    overflow: hidden;
}
.logo-img {
    width: 30px;
    height: 30px;
    object-fit: contain;
}
.logo-name {
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    background: linear-gradient(135deg, var(--teal), #60a5fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Section label */
.nav-section-label {
    padding: 1.25rem 1rem 0.5rem;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-faint);
}

/* Nav */
.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 0 0.625rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 0.875rem;
    border-radius: var(--radius);
    color: var(--text-muted);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition:
        background 0.18s,
        color 0.18s;
    position: relative;
}
.nav-item:hover {
    background: var(--sidebar-hover);
    color: var(--text-primary);
}
.nav-item--active {
    background: var(--sidebar-active);
    color: var(--text-primary);
}
.nav-item--active .nav-icon {
    color: var(--teal);
}
.nav-item--active::before {
    content: "";
    position: absolute;
    left: 0;
    top: 20%;
    bottom: 20%;
    width: 3px;
    border-radius: 0 3px 3px 0;
    background: var(--teal);
}
.nav-item--accent {
    color: var(--teal);
    background: var(--teal-10);
}
.nav-item--accent:hover {
    background: var(--teal-20);
    color: #5eead4;
}

.nav-icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
}
.nav-label {
    flex: 1;
}
.nav-badge {
    font-size: 0.6rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    background: var(--teal);
    color: white;
    padding: 0.15rem 0.4rem;
    border-radius: 999px;
}

/* Spacer */
.sidebar-spacer {
    flex: 1;
}

/* Bottom */
.sidebar-bottom {
    padding: 0.75rem;
    border-top: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.user-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.625rem 0.75rem;
    border-radius: var(--radius);
    background: var(--sidebar-hover);
}
.user-avatar {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--teal), #2563eb);
    color: white;
    font-size: 0.72rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.user-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-primary);
}
.user-role {
    font-size: 0.68rem;
    color: var(--text-muted);
    margin-top: 1px;
}

.signout-btn {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.6rem 0.875rem;
    border-radius: var(--radius);
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-muted);
    font-size: 0.8rem;
    font-weight: 500;
    font-family: var(--font);
    width: 100%;
    transition:
        background 0.18s,
        color 0.18s;
}
.signout-btn:hover {
    background: rgba(239, 68, 68, 0.12);
    color: #fca5a5;
}

/* ══════════════════════════════════════════
   OVERLAY (mobile)
══════════════════════════════════════════ */
.sidebar-overlay {
    position: fixed;
    inset: 0;
    z-index: 49;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(2px);
}
@media (min-width: 900px) {
    .sidebar-overlay {
        display: none;
    }
}

/* ══════════════════════════════════════════
   MAIN AREA
══════════════════════════════════════════ */
.main-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin-left: 0;
    transition: margin-left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
}
@media (min-width: 900px) {
    .main-area {
        margin-left: var(--sidebar-w);
    }
}

/* ══════════════════════════════════════════
   TOPBAR
══════════════════════════════════════════ */
.topbar {
    height: var(--topbar-h);
    background: white;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0 1.5rem;
    position: sticky;
    top: 0;
    z-index: 40;
}

.hamburger {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: none;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    color: #64748b;
    flex-shrink: 0;
    transition:
        background 0.2s,
        color 0.2s;
}
.hamburger:hover {
    background: #f1f5f9;
    color: #0f172a;
}
@media (min-width: 900px) {
    .hamburger {
        display: none;
    }
}

.topbar-title {
    flex: 1;
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
}
/* Override any h2 styling inside the slot */
.topbar-title :deep(h2) {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    flex-shrink: 0;
}

.topbar-date {
    display: none;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 500;
}
@media (min-width: 640px) {
    .topbar-date {
        display: flex;
    }
}

.topbar-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #0d9488;
    color: white;
    padding: 0.45rem 0.875rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition:
        background 0.2s,
        transform 0.2s;
    white-space: nowrap;
}
.topbar-cta:hover {
    background: #0f766e;
    transform: translateY(-1px);
}

.topbar-avatar {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: linear-gradient(135deg, #0d9488, #2563eb);
    color: white;
    font-size: 0.72rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    cursor: default;
}

/* ══════════════════════════════════════════
   PAGE CONTENT
══════════════════════════════════════════ */
.page-content {
    flex: 1;
    padding: 2rem 1.5rem;
    background: var(--content-bg);
}

/* ══════════════════════════════════════════
   ACCESSIBILITY
══════════════════════════════════════════ */
a:focus-visible,
button:focus-visible {
    outline: 2px solid #0d9488;
    outline-offset: 2px;
    border-radius: 4px;
}
</style>
