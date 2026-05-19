<script setup>
import { router, Link, Head } from "@inertiajs/vue3";
import { ref, computed, onMounted } from "vue";
import Chart from "chart.js/auto";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { usePage } from "@inertiajs/vue3";

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            totalPatients: 0,
            criticalPatients: 0,
            highRiskPatients: 0,
            moderateRiskPatients: 0,
            lowRiskPatients: 0,
            pendingAssessment: 0,
            recentPredictions: [],
            stageDistribution: {},
            avgEgfrTrend: [],
        }),
    },
    recentPatients: { type: Array, default: () => [] },
    title: { type: String, default: "Clinical Dashboard" },
});

const stageChart = ref(null);
const trendChart = ref(null);

const logout = () => router.post(route("logout"));

/* ── helpers ── */
const formatDate = (date) => {
    if (!date) return "--";
    return new Date(date).toLocaleDateString("en-GB", {
        year: "numeric",
        month: "short",
        day: "numeric",
    });
};

const getEgfrBadgeClass = (egfr) => {
    if (!egfr) return "badge-gray";
    if (egfr < 15) return "badge-red";
    if (egfr < 30) return "badge-red";
    if (egfr < 45) return "badge-orange";
    if (egfr < 60) return "badge-amber";
    if (egfr < 90) return "badge-emerald";
    return "badge-green";
};

const getStageBadgeClass = (stage) => {
    if (!stage) return "badge-gray";
    if (stage === "Stage 5") return "badge-red";
    if (stage === "Stage 4") return "badge-red";
    if (stage === "Stage 3b") return "badge-orange";
    if (stage === "Stage 3a") return "badge-amber";
    if (stage === "Stage 2") return "badge-emerald";
    if (stage === "Stage 1") return "badge-green";
    return "badge-gray";
};

const getRiskBadgeClass = (r) => {
    if (!r) return "badge-gray";
    if (r === "Critical Risk") return "badge-red";
    if (r === "Severe Risk") return "badge-red";
    if (r === "High Risk") return "badge-orange";
    if (r === "Moderate Risk") return "badge-amber";
    if (r === "Mild Risk") return "badge-emerald";
    if (r === "Low Risk") return "badge-green";
    if (r === "Pending") return "badge-gray";
    return "badge-gray";
};

const getAvatarColor = (r) => {
    if (!r) return "#64748b";
    if (r === "Critical Risk") return "#B71C1C";
    if (r === "Severe Risk") return "#E53935";
    if (r === "High Risk") return "#FB8C00";
    if (r === "Moderate Risk") return "#F9A825";
    if (r === "Mild Risk") return "#84cc16";
    if (r === "Low Risk") return "#09BC8A";
    if (r === "Pending") return "#94a3b8";
    return "#64748b";
};

const formatRiskLevel = (r) => {
    if (!r) return "Unknown";
    const l = String(r).toLowerCase();
    if (l === "critical") return "Critical";
    if (l === "severe") return "Severe";
    if (l === "high") return "High Risk";
    if (l === "moderate") return "Moderate Risk";
    if (l === "mild") return "Mild Risk";
    if (l === "low") return "Low Risk";
    return r;
};

const greeting = computed(() => {
    const h = new Date().getHours();
    if (h < 12) return "Good morning";
    if (h < 18) return "Good afternoon";
    return "Good evening";
});

/* ── charts ── */
onMounted(() => {
    // BAR chart — CKD Stage Distribution
    if (stageChart.value) {
        const dist = props.stats.stageDistribution || {};
        const labels = Object.keys(dist).length
            ? Object.keys(dist)
            : [
                  "Stage 1",
                  "Stage 2",
                  "Stage 3a",
                  "Stage 3b",
                  "Stage 4",
                  "Stage 5",
              ];
        const data = Object.keys(dist).length
            ? Object.values(dist)
            : [0, 0, 0, 0, 0, 0];

        new Chart(stageChart.value, {
            type: "bar",
            data: {
                labels,
                datasets: [
                    {
                        label: "Patients",
                        data,
                        backgroundColor: [
                            "rgba(16,185,129,.85)",
                            "rgba(52,211,153,.85)",
                            "rgba(234,179,8,.85)",
                            "rgba(245,158,11,.85)",
                            "rgba(239,68,68,.85)",
                            "rgba(185,28,28,.85)",
                        ],
                        borderRadius: 6,
                        borderSkipped: false,
                        barThickness: 28,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) =>
                                ` ${ctx.parsed.y} patient${ctx.parsed.y !== 1 ? "s" : ""}`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } },
                        grid: { color: "rgba(0,0,0,.05)" },
                    },
                },
            },
        });
    }

    // LINE chart — eGFR Trend
    if (trendChart.value && props.stats.avgEgfrTrend?.length > 0) {
        new Chart(trendChart.value, {
            type: "line",
            data: {
                labels: props.stats.avgEgfrTrend.map((i) => i.month),
                datasets: [
                    {
                        label: "Avg eGFR",
                        data: props.stats.avgEgfrTrend.map((i) => i.value),
                        borderColor: "#0D9488",
                        backgroundColor: "rgba(13,148,136,.08)",
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: "#0D9488",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        title: {
                            display: true,
                            text: "eGFR (mL/min)",
                            font: { size: 11 },
                        },
                        min: 0,
                        grid: { color: "rgba(0,0,0,.05)" },
                    },
                    x: { grid: { display: false } },
                },
            },
        });
    }
});
</script>

<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <template #header>Clinical Dashboard</template>

        <div class="db">
            <!-- ── WELCOME ROW ── -->
            <div class="db-welcome">
                <div>
                    <p class="db-greeting">
                        <span
                            style="
                                display: inline-flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                        >
                            {{ greeting }}, Dr. {{ currentUser?.name }}
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="#0d9488"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg>
                        </span>
                    </p>
                    <p class="db-sub">
                        Here's your patient population overview for today.
                    </p>
                </div>
                <Link :href="route('ckd.assessment')" class="db-ai-btn">
                    <svg
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M12 2a10 10 0 1 0 10 10H12V2z" />
                        <path d="M21.18 8.02A10 10 0 0 0 12 2v10l9.18-3.98z" />
                    </svg>
                    Run AI Assessment
                </Link>
            </div>

            <!-- ── KPI CARDS ── -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-accent" style="background: #6366f1"></div>
                    <div class="kpi-body">
                        <div
                            class="kpi-icon"
                            style="background: #eef2ff; color: #6366f1"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                                />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div class="kpi-right">
                            <div class="kpi-val" style="color: #6366f1">
                                {{ stats.totalPatients || 0 }}
                            </div>
                            <div class="kpi-label">Total Patients</div>
                            <div class="kpi-hint">Active under care</div>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-accent" style="background: #ef4444"></div>
                    <div class="kpi-body">
                        <div
                            class="kpi-icon"
                            style="background: #fef2f2; color: #ef4444"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"
                                />
                            </svg>
                        </div>
                        <div class="kpi-right">
                            <div class="kpi-val" style="color: #ef4444">
                                {{ stats.criticalPatients || 0 }}
                            </div>
                            <div class="kpi-label">Critical (Stage 4-5)</div>
                            <div class="kpi-hint">Immediate attention</div>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-accent" style="background: #f59e0b"></div>
                    <div class="kpi-body">
                        <div
                            class="kpi-icon"
                            style="background: #fffbeb; color: #f59e0b"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M3 18h18" />
                                <path d="M6 14l4-4 2 2 4-4 4 4" />
                            </svg>
                        </div>
                        <div class="kpi-right">
                            <div class="kpi-val" style="color: #f59e0b">
                                {{ stats.highRiskPatients || 0 }}
                            </div>
                            <div class="kpi-label">High Risk (Stage 3b)</div>
                            <div class="kpi-hint">Close monitoring</div>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-accent" style="background: #10b981"></div>
                    <div class="kpi-body">
                        <div
                            class="kpi-icon"
                            style="background: #ecfdf5; color: #10b981"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"
                                />
                            </svg>
                        </div>
                        <div class="kpi-right">
                            <div class="kpi-val" style="color: #10b981">
                                {{ stats.lowRiskPatients || 0 }}
                            </div>
                            <div class="kpi-label">Low Risk (Stage 1-2)</div>
                            <div class="kpi-hint">Regular monitoring</div>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-accent" style="background: #94a3b8"></div>
                    <div class="kpi-body">
                        <div
                            class="kpi-icon"
                            style="background: #f1f5f9; color: #64748b"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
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
                        </div>
                        <div class="kpi-right">
                            <div class="kpi-val" style="color: #64748b">
                                {{ stats.pendingAssessment || 0 }}
                            </div>
                            <div class="kpi-label">Pending Assessment</div>
                            <div class="kpi-hint">Awaiting lab data entry</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── CHARTS ── -->
            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">CKD Stage Distribution</h3>
                        <span class="chart-sub">Patient count per stage</span>
                    </div>
                    <div class="chart-body">
                        <canvas ref="stageChart"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Average eGFR Trend</h3>
                        <span class="chart-sub">Last 6 months</span>
                    </div>
                    <div class="chart-body">
                        <canvas ref="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- ── RECENT PATIENTS ── -->
            <div class="table-card">
                <div class="table-header">
                    <h3 class="chart-title">Recent Patients</h3>
                    <Link
                        :href="route('doctor.patients.index')"
                        class="view-all"
                        >View all →</Link
                    >
                </div>
                <div class="table-wrap">
                    <table class="pt">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Latest eGFR</th>
                                <th>CKD Stage</th>
                                <th>Risk Level</th>
                                <th>Last Visit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="patient in recentPatients"
                                :key="patient.id"
                            >
                                <td>
                                    <div class="pt-patient">
                                        <div
                                            class="pt-avatar"
                                            :style="{
                                                background: getAvatarColor(
                                                    patient.risk_level,
                                                ),
                                            }"
                                        >
                                            {{ patient.name?.charAt(0) }}
                                        </div>
                                        <div>
                                            <p class="pt-name">
                                                {{ patient.name }}
                                            </p>
                                            <p class="pt-email">
                                                {{ patient.email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge"
                                        :class="
                                            getEgfrBadgeClass(
                                                patient.latest_egfr,
                                            )
                                        "
                                        >{{ patient.latest_egfr || "--" }}</span
                                    >
                                </td>
                                <td>
                                    <span
                                        class="badge"
                                        :class="
                                            getStageBadgeClass(
                                                patient.ckd_stage,
                                            )
                                        "
                                        >{{
                                            patient.ckd_stage || "Not staged"
                                        }}</span
                                    >
                                </td>
                                <td>
                                    <span
                                        class="badge"
                                        :class="
                                            getRiskBadgeClass(
                                                patient.risk_level,
                                            )
                                        "
                                        >{{
                                            formatRiskLevel(patient.risk_level)
                                        }}</span
                                    >
                                </td>
                                <td class="pt-date">
                                    {{ formatDate(patient.last_visit) }}
                                </td>
                                <td>
                                    <div class="pt-actions">
                                        <Link
                                            :href="
                                                route(
                                                    'doctor.patient.profile1',
                                                    patient.id,
                                                )
                                            "
                                            class="pt-btn pt-btn--view"
                                            >View</Link
                                        >
                                        <Link
                                            :href="
                                                route(
                                                    'doctor.patients.edit',
                                                    patient.id,
                                                )
                                            "
                                            class="pt-btn pt-btn--edit"
                                            >Edit</Link
                                        >
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="recentPatients.length === 0">
                                <td colspan="6" class="pt-empty">
                                    No patients found
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ── QUICK ACTIONS ── -->
            <div class="qa-grid">
                <Link :href="route('doctor.patients.create')" class="qa-card">
                    <div
                        class="qa-icon"
                        style="background: #ecfdf5; color: #10b981"
                    >
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                    </div>
                    <div>
                        <div class="qa-title">Add New Patient</div>
                        <div class="qa-desc">Register a new patient</div>
                    </div>
                </Link>

                <Link :href="route('doctor.patients.index')" class="qa-card">
                    <div
                        class="qa-icon"
                        style="background: #eff6ff; color: #3b82f6"
                    >
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                            />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <div>
                        <div class="qa-title">Manage Patients</div>
                        <div class="qa-desc">View and edit records</div>
                    </div>
                </Link>

                <Link :href="route('clinical-records.index')" class="qa-card">
                    <div
                        class="qa-icon"
                        style="background: #faf5ff; color: #7c3aed"
                    >
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                            />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                    </div>
                    <div>
                        <div class="qa-title">Clinical Records</div>
                        <div class="qa-desc">Manage lab results</div>
                    </div>
                </Link>

                <Link
                    :href="route('ckd.assessment')"
                    class="qa-card qa-card--teal"
                >
                    <div
                        class="qa-icon"
                        style="
                            background: rgba(13, 148, 136, 0.15);
                            color: #0d9488;
                        "
                    >
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M12 2a10 10 0 1 0 10 10H12V2z" />
                            <path
                                d="M21.18 8.02A10 10 0 0 0 12 2v10l9.18-3.98z"
                            />
                        </svg>
                    </div>
                    <div>
                        <div class="qa-title">AI Risk Prediction</div>
                        <div class="qa-desc">Run CKD assessment</div>
                    </div>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* ── TOKENS ── */
.db {
    --teal: #0d9488;
    --teal-d: #0f766e;
    --navy: #0f172a;
    --s700: #334155;
    --s500: #64748b;
    --s300: #cbd5e1;
    --s100: #f1f5f9;
    --s50: #f8fafc;
    --white: #ffffff;
    --border: #e2e8f0;
    --radius: 12px;
    --shadow:
        0 1px 3px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.04);
    --shadow-md: 0 4px 16px rgba(15, 23, 42, 0.08);

    display: flex;
    flex-direction: column;
    gap: 1.75rem;
    font-family: "Plus Jakarta Sans", system-ui, sans-serif;
}

/* ── WELCOME ── */
.db-welcome {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}
.db-greeting {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: -0.02em;
}
.db-sub {
    font-size: 0.875rem;
    color: var(--s500);
    margin-top: 0.2rem;
}

.db-ai-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--teal);
    color: white;
    padding: 0.6rem 1.25rem;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(13, 148, 136, 0.25);
    transition:
        background 0.2s,
        transform 0.2s;
}
.db-ai-btn:hover {
    background: var(--teal-d);
    transform: translateY(-1px);
}

/* ── KPI GRID ── */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}
@media (min-width: 768px) {
    .kpi-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (min-width: 1200px) {
    .kpi-grid {
        grid-template-columns: repeat(5, 1fr);
    }
}

.kpi-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition:
        transform 0.2s,
        box-shadow 0.2s;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.kpi-accent {
    height: 3px;
}

.kpi-body {
    padding: 1.1rem 1.1rem 0.9rem;
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}
.kpi-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kpi-right {
    min-width: 0;
}
.kpi-val {
    font-size: 1.75rem;
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1;
}
.kpi-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--s700);
    margin-top: 0.35rem;
}
.kpi-hint {
    font-size: 0.72rem;
    color: var(--s500);
    margin-top: 0.15rem;
}

/* ── CHARTS ── */
.charts-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 900px) {
    .charts-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.chart-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 1.5rem;
}
.chart-header {
    margin-bottom: 1.25rem;
}
.chart-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--navy);
}
.chart-sub {
    font-size: 0.75rem;
    color: var(--s500);
    display: block;
    margin-top: 0.15rem;
}
.chart-body {
    height: 220px;
}

/* ── TABLE ── */
.table-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}
.table-header {
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.view-all {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--teal);
    text-decoration: none;
}
.view-all:hover {
    color: var(--teal-d);
}
.table-wrap {
    overflow-x: auto;
}

.pt {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}
.pt thead tr {
    background: var(--s50);
}
.pt th {
    padding: 0.75rem 1.25rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--s500);
    border-bottom: 1px solid var(--border);
}
.pt tbody tr {
    border-bottom: 1px solid var(--s100);
    transition: background 0.15s;
}
.pt tbody tr:last-child {
    border-bottom: none;
}
.pt tbody tr:hover {
    background: var(--s50);
}
.pt td {
    padding: 0.875rem 1.25rem;
}

.pt-patient {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.pt-avatar {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
}
.pt-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--navy);
}
.pt-email {
    font-size: 0.72rem;
    color: var(--s500);
    margin-top: 1px;
}
.pt-date {
    font-size: 0.825rem;
    color: var(--s500);
}
.pt-empty {
    text-align: center;
    padding: 3rem;
    color: var(--s500);
    font-size: 0.875rem;
}

.pt-actions {
    display: flex;
    gap: 0.375rem;
}
.pt-btn {
    font-size: 0.75rem;
    font-weight: 600;
    text-decoration: none;
    padding: 0.3rem 0.7rem;
    border-radius: 6px;
    transition: all 0.15s;
}
.pt-btn--view {
    color: var(--teal);
    background: rgba(13, 148, 136, 0.08);
}
.pt-btn--view:hover {
    background: rgba(13, 148, 136, 0.16);
}
.pt-btn--edit {
    color: #d97706;
    background: rgba(217, 119, 6, 0.08);
}
.pt-btn--edit:hover {
    background: rgba(217, 119, 6, 0.16);
}

/* ── BADGES ── */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
}
.badge-red {
    background: #fef2f2;
    color: #dc2626;
}
.badge-orange {
    background: #fff7ed;
    color: #ea580c;
}
.badge-amber {
    background: #fffbeb;
    color: #d97706;
}
.badge-emerald {
    background: #ecfdf5;
    color: #059669;
}
.badge-green {
    background: #f0fdf4;
    color: #16a34a;
}
.badge-gray {
    background: #f1f5f9;
    color: #64748b;
}

/* ── QUICK ACTIONS ── */
.qa-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
@media (min-width: 768px) {
    .qa-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

.qa-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.875rem;
    text-decoration: none;
    transition:
        transform 0.2s,
        box-shadow 0.2s,
        border-color 0.2s;
}
.qa-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--s300);
}
.qa-card--teal {
    border-color: rgba(13, 148, 136, 0.25);
}
.qa-card--teal:hover {
    border-color: var(--teal);
}

.qa-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.qa-title {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--navy);
}
.qa-desc {
    font-size: 0.75rem;
    color: var(--s500);
    margin-top: 0.15rem;
}
</style>
