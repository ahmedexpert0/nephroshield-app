<template>
  <div class="page">

    <!-- ════════════════ HEADER ════════════════ -->
    <header class="site-header">
      <div class="header-brand">
        <div class="brand-icon">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
            <circle cx="10" cy="10" r="9" stroke="white" stroke-width="1.5"/>
            <path d="M10 5v10M5 10h10" stroke="white" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
        <div>
          <div class="brand-title">NephroAI · Clinical Decision Support</div>
          <div class="brand-sub">CKD Progression Prediction · {{ r.metadata.model_version }}</div>
        </div>
      </div>
      <div class="header-patient">
        <div class="patient-avatar">{{ (p.name || 'P').charAt(0) }}</div>
        <div>
          <div class="patient-name">{{ p.name }}</div>
          <div class="patient-meta">{{ p.age }} yrs · {{ p.gender }} · ID {{ p.id }}</div>
        </div>
      </div>
      <div class="header-meta">
        <div class="hm-row"><span class="hm-k">Report</span><span class="hm-v">{{ r.metadata.report_no }}</span></div>
        <div class="hm-row"><span class="hm-k">Date</span><span class="hm-v">{{ r.metadata.generation_date }}</span></div>
        <div class="hm-row"><span class="hm-k">Physician</span><span class="hm-v">{{ p.physician }}</span></div>
      </div>
    </header>

    <div class="page-body">

      <!-- ════════════════ LEFT PANEL ════════════════ -->
      <aside class="left-panel">

        <!-- AI Risk Score -->
        <div class="card card-risk">
          <div class="card-label">AI RISK SCORE · 12 MONTHS</div>
          <div class="score-main">
            <div class="score-big" :style="{ color: riskColor }">{{ r.primary_score.value }}<span class="score-pct">%</span></div>
            <div class="score-badge" :style="{ background: riskBg, color: riskColor }">{{ r.primary_score.label }}</div>
            <div class="score-delta">{{ r.primary_score.delta }}</div>
          </div>
          <div class="score-bar-wrap">
            <div class="score-bar-track">
              <div class="score-bar-low">Low</div>
              <div class="score-bar-mod">Moderate</div>
              <div class="score-bar-high">High</div>
              <div class="score-bar-marker" :style="{ left: r.primary_score.value + '%' }"></div>
            </div>
            <div class="score-bar-labels">
              <span>0%</span><span>40%</span><span>70%</span><span>100%</span>
            </div>
          </div>
          <div class="risk-diagnosis">
            <span class="diag-pill">ICD-10 N18.{{ r.ckd_stage }}</span>
            <span class="diag-text">CKD Stage {{ r.ckd_stage }} — {{ ckdStageName }}</span>
          </div>
        </div>

        <!-- AI Decision Explanation -->
        <div class="card">
          <div class="card-label">WHY DID THE MODEL DECIDE THIS?</div>
          <div class="card-title">Explainable AI Reasoning</div>
          <p class="xai-summary">{{ r.xai.summary }}</p>
          <div class="xai-features">
            <div v-for="f in r.xai.features" :key="f.name" class="xai-row">
              <div class="xai-left">
                <span class="xai-icon">{{ f.icon }}</span>
                <div>
                  <span class="xai-name">{{ f.name }}</span>
                  <span class="xai-value">{{ f.value }}</span>
                </div>
              </div>
              <div class="xai-bar-wrap">
                <div class="xai-bar-track">
                  <div class="xai-bar-fill" :style="{ width: f.weight + '%', background: f.direction === 'negative' ? '#ef4444' : '#f59e0b' }"></div>
                </div>
                <span class="xai-weight" :style="{ color: f.direction === 'negative' ? '#ef4444' : '#f59e0b' }">+{{ f.weight }}%</span>
              </div>
              <span class="xai-effect" :class="f.direction === 'negative' ? 'xai-neg' : 'xai-warn'">↑ Risk</span>
            </div>
          </div>
        </div>

        <!-- Risk Factors -->
        <div class="card">
          <div class="card-label">ACTIVE RISK FACTORS</div>
          <div class="card-title">Clinical Risk Profile</div>
          <div class="risk-factors">
            <div v-for="rf in r.risk_factors" :key="rf.label" class="rf-row">
              <div class="rf-left">
                <span class="rf-sev" :class="`sev-${rf.severity}`">{{ rf.severity.charAt(0).toUpperCase() }}</span>
                <div>
                  <span class="rf-label">{{ rf.label }}</span>
                  <span class="rf-val">{{ rf.current_value }}</span>
                </div>
              </div>
              <div class="rf-impact-wrap">
                <span class="rf-impact" :class="`impact-${rf.severity}`">{{ rf.impact }}</span>
              </div>
            </div>
          </div>
        </div>

      </aside>

      <!-- ════════════════ RIGHT PANEL ════════════════ -->
      <main class="right-panel">

        <!-- AI Summary -->
        <div class="card card-summary">
          <div class="summary-head">
            <div>
              <div class="card-label">AI CLINICAL SUMMARY</div>
              <div class="card-title">Model Decision Narrative</div>
            </div>
            <div class="confidence-badge">
              <div class="conf-ring">
                <svg viewBox="0 0 48 48" class="conf-svg">
                  <circle cx="24" cy="24" r="20" fill="none" stroke="#e2e8f0" stroke-width="4"/>
                  <circle cx="24" cy="24" r="20" fill="none" stroke="#16a34a" stroke-width="4"
                    stroke-dasharray="125.6" :stroke-dashoffset="125.6 - (r.narrative.confidence / 100) * 125.6"
                    stroke-linecap="round" transform="rotate(-90 24 24)"/>
                </svg>
                <span class="conf-num">{{ r.narrative.confidence }}</span>
              </div>
              <span class="conf-label">Confidence %</span>
            </div>
          </div>
          <p class="summary-text">{{ r.narrative.text }}</p>
          <div class="summary-flags">
            <div v-for="flag in r.narrative.flags" :key="flag.text" class="flag-chip" :class="`flag-${flag.type}`">
              <span>{{ flag.icon }}</span> {{ flag.text }}
            </div>
          </div>
        </div>

        <!-- Lab Results (BIOMARKER PANEL) - MOVED HERE -->
        <div class="card">
          <div class="card-label">BIOMARKER PANEL</div>
          <div class="card-title">Key Laboratory Results</div>
          <div class="labs-grid">
            <div v-for="lab in r.labs" :key="lab.name" class="lab-card" :class="`lab-${lab.status.toLowerCase()}`">
              <div class="lab-top">
                <span class="lab-name">{{ lab.name }}</span>
                <span class="lab-st" :class="`lst-${lab.status.toLowerCase()}`">{{ lab.status }}</span>
              </div>
              <div class="lab-value">{{ lab.value }} <span class="lab-unit">{{ lab.unit }}</span></div>
              <div class="lab-bar">
                <div class="lb-track">
                  <div class="lb-normal" :style="{ left: lab.np_start + '%', width: (lab.np_end - lab.np_start) + '%' }"></div>
                  <div class="lb-marker" :style="{ left: Math.min(lab.vp, 96) + '%' }" :class="`lbm-${lab.status.toLowerCase()}`"></div>
                </div>
              </div>
              <div class="lab-ref">Ref: {{ lab.ref }}</div>
              <div class="lab-note">{{ lab.note }}</div>
            </div>
          </div>
        </div>

        <!-- eGFR Trend (CHART) - MOVED TO BOTTOM -->
        <div class="card card-chart">
          <div class="chart-header">
            <div>
              <div class="card-label">LONGITUDINAL ANALYSIS</div>
              <div class="card-title">eGFR Decline & Risk Trajectory</div>
            </div>
            <div class="chart-stats">
              <div v-for="cs in r.chart_stats" :key="cs.label" class="cs-item">
                <span class="cs-val" :class="cs.bad ? 'cs-bad' : 'cs-good'">{{ cs.value }}</span>
                <span class="cs-label">{{ cs.label }}</span>
              </div>
            </div>
          </div>
          <div class="chart-area">
            <div class="chart-ylabels">
              <span v-for="y in [100,75,50,25,0]" :key="y">{{ y }}</span>
            </div>
            <svg class="chart-svg" viewBox="0 0 600 160" preserveAspectRatio="none">
              <line v-for="y in [16,48,80,112,144]" :key="y" x1="0" :y1="y" x2="600" :y2="y" stroke="#f1f5f9" stroke-width="1"/>
              <path :d="egfrArea" fill="#dbeafe" opacity="0.6"/>
              <path :d="riskArea"  fill="#fee2e2" opacity="0.5"/>
              <path :d="egfrLine" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path :d="riskLine"  fill="none" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="6 3"/>
              <circle v-for="(pt,i) in r.trends" :key="'e'+i" :cx="cx(i)" :cy="cy(pt.egfr)" r="4.5" fill="#2563eb" stroke="white" stroke-width="2"/>
              <text   v-for="(pt,i) in r.trends" :key="'el'+i" :x="cx(i)" :y="cy(pt.egfr)-11" class="cv" text-anchor="middle">{{ pt.egfr }}</text>
              <circle v-for="(pt,i) in r.trends" :key="'r'+i"  :cx="cx(i)" :cy="cy(pt.risk)"  r="4.5" fill="#dc2626" stroke="white" stroke-width="2"/>
              <text   v-for="(pt,i) in r.trends" :key="'xl'+i" :x="cx(i)" y="158" class="cx" text-anchor="middle">{{ pt.month }}</text>
            </svg>
          </div>
          <div class="chart-legend">
            <span class="leg"><span class="leg-line solid"></span>eGFR (mL/min/1.73m²)</span>
            <span class="leg"><span class="leg-line dashed"></span>Risk Score (%)</span>
          </div>
        </div>

        <!-- Recommendations -->
        <div class="card">
          <div class="card-label">CLINICAL DECISION SUPPORT</div>
          <div class="card-title">AI Recommendations</div>
          <div class="recs">
            <div v-for="rec in r.recommendations" :key="rec.title" class="rec-item" :class="`rec-${rec.urgency.toLowerCase()}`">
              <div class="rec-left">
                <span class="rec-icon">{{ rec.icon }}</span>
                <span class="rec-urg" :class="`urg-${rec.urgency.toLowerCase()}`">{{ rec.urgency }}</span>
              </div>
              <div class="rec-body">
                <div class="rec-title">{{ rec.title }}</div>
                <div class="rec-cat">{{ rec.category }}</div>
                <p class="rec-text">{{ rec.text }}</p>
                <p class="rec-rationale">{{ rec.rationale }}</p>
                <span class="rec-ev">{{ rec.evidence }}</span>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>

    <!-- ════════════════ FOOTER ════════════════ -->
    <footer class="page-footer">
      <div class="footer-sigs">
        <div class="sig"><div class="sig-line"></div><span>Attending Physician — {{ p.physician }}</span></div>
        <div class="sig"><div class="sig-line"></div><span>Nephrologist Review</span></div>
        <div class="sig"><div class="sig-line"></div><span>Date</span></div>
      </div>
      <p class="footer-disc">This report is AI-generated for clinical decision support only. All recommendations require physician validation before implementation. {{ r.metadata.model_version }} · Generated {{ r.metadata.generation_date }}</p>
    </footer>

  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({ patient: Object, report: Object });

const p = computed(() => props.patient  || {});
const r = computed(() => props.report   || { metadata:{}, primary_score:{value:0,label:'',delta:''}, xai:{features:[]}, risk_factors:[], narrative:{flags:[]}, chart_stats:[], trends:[], labs:[], recommendations:[], ckd_stage:0 });

const ckdNames = { 1:'Normal function', 2:'Mildly reduced', 3:'Moderately reduced', 4:'Severely reduced', 5:'Kidney failure' };
const ckdStageName = computed(() => ckdNames[r.value.ckd_stage] || '');

const riskColor = computed(() => {
  const v = r.value.primary_score?.value ?? 0;
  return v >= 70 ? '#dc2626' : v >= 40 ? '#d97706' : '#16a34a';
});
const riskBg = computed(() => {
  const v = r.value.primary_score?.value ?? 0;
  return v >= 70 ? '#fef2f2' : v >= 40 ? '#fffbeb' : '#f0fdf4';
});


// Chart
const TW = 600, TH = 160, TPB = 16, TPT = 8;
const cx  = (i) => { const n = (r.value.trends||[]).length; return n > 1 ? (i/(n-1))*TW : TW/2; };
const cy  = (v) => TPT + (1 - v/100) * (TH - TPT - TPB);
const mkL = (vals) => vals.map((v,i)=>`${i===0?'M':'L'} ${cx(i).toFixed(1)} ${cy(v).toFixed(1)}`).join(' ');
const mkA = (vals) => {
  if (!vals.length) return '';
  const n = vals.length-1;
  return `${mkL(vals)} L ${cx(n).toFixed(1)} ${TH-TPB} L 0 ${TH-TPB} Z`;
};
const egfrLine = computed(() => mkL((r.value.trends||[]).map(t=>t.egfr)));
const riskLine  = computed(() => mkL((r.value.trends||[]).map(t=>t.risk)));
const egfrArea  = computed(() => mkA((r.value.trends||[]).map(t=>t.egfr)));
const riskArea  = computed(() => mkA((r.value.trends||[]).map(t=>t.risk)));
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:global(html), :global(body), :global(#app) { width: 100%; min-height: 100vh; background: #f8fafc; }

.page {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  color: #0f172a;
  background: #f8fafc;
  min-height: 100vh;
  width: 100%;
}

/* ══ HEADER ══════════════════════════════════════════════ */
.site-header {
  background: 
#4f46e5;
  padding: 1.1rem 2.5rem;
  display: flex;
  align-items: center;
  gap: 2.5rem;
  flex-wrap: wrap;
  width: 100%;
}
.header-brand   { display: flex; align-items: center; gap: 0.9rem; flex: 1; min-width: 260px; }
.brand-icon     { width: 40px; height: 40px; background: rgba(255,255,255,0.15); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.brand-title    { font-size: 1rem; font-weight: 700; color: #fff; letter-spacing: 0.01em; }
.brand-sub      { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: rgba(255,255,255,0.45); margin-top: 2px; }

.header-patient { display: flex; align-items: center; gap: 0.75rem; background: rgba(255,255,255,0.08); border-radius: 10px; padding: 0.6rem 1rem; }
.patient-avatar { width: 36px; height: 36px; border-radius: 50%; background: #3b82f6; color: white; font-weight: 700; font-size: 1rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.patient-name   { font-size: 0.95rem; font-weight: 700; color: #fff; }
.patient-meta   { font-family: 'JetBrains Mono', monospace; font-size: 0.7rem; color: rgba(255,255,255,0.5); margin-top: 1px; }

.header-meta    { display: flex; flex-direction: column; gap: 3px; }
.hm-row         { display: flex; gap: 0.5rem; align-items: baseline; }
.hm-k           { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.4); width: 60px; }
.hm-v           { font-family: 'JetBrains Mono', monospace; font-size: 0.8rem; color: rgba(255,255,255,0.8); }

/* ══ BODY LAYOUT ══════════════════════════════════════════ */
.page-body {
  display: grid;
  grid-template-columns: 380px 1fr;
  gap: 1.5rem;
  padding: 1.75rem 2.5rem;
  align-items: start;
  width: 100%;
}
.left-panel, .right-panel { display: flex; flex-direction: column; gap: 1.25rem; }

/* ══ CARDS ════════════════════════════════════════════════ */
.card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 1.5rem;
}
.card-label {
  font-family: 'JetBrains Mono', monospace;
  font-size: 0.68rem; font-weight: 600;
  letter-spacing: 0.13em; text-transform: uppercase;
  color: #94a3b8; margin-bottom: 4px;
}
.card-title {
  font-size: 1.1rem; font-weight: 700;
  color: #0f172a; margin-bottom: 1.1rem;
}

/* ══ RISK CARD ════════════════════════════════════════════ */
.card-risk { border-top: 4px solid 
#4f46e5; }
.score-main   { text-align: center; padding: 1.25rem 0 1rem; }
.score-big    { font-size: 4.5rem; font-weight: 800; line-height: 1; letter-spacing: -0.02em; }
.score-pct    { font-size: 2rem; font-weight: 700; }
.score-badge  { display: inline-block; margin-top: 0.5rem; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 4px 16px; border-radius: 999px; }
.score-delta  { font-family: 'JetBrains Mono', monospace; font-size: 0.8rem; color: #64748b; margin-top: 0.4rem; }
.score-bar-wrap { margin-bottom: 1.1rem; }
.score-bar-track {
  position: relative; height: 28px; border-radius: 6px; overflow: hidden;
  display: flex; margin-bottom: 4px;
}
.score-bar-low  { flex: 40; background: #dcfce7; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: #16a34a; }
.score-bar-mod  { flex: 30; background: #fef3c7; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: #d97706; }
.score-bar-high { flex: 30; background: #fee2e2; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: #dc2626; }
.score-bar-marker {
  position: absolute; top: 50%; transform: translate(-50%, -50%);
  width: 4px; height: 36px; background: #0f172a; border-radius: 2px;
  box-shadow: 0 0 0 2px white;
}
.score-bar-labels {
  display: flex; justify-content: space-between;
  font-family: 'JetBrains Mono', monospace; font-size: 0.68rem; color: #94a3b8;
  padding: 0 2px;
}

.risk-diagnosis { display: flex; align-items: center; gap: 0.75rem; padding-top: 0.85rem; border-top: 1px solid #f1f5f9; margin-top: 0.5rem; }
.diag-pill      { font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; font-weight: 600; background: 
#4f46e5; color: white; padding: 3px 10px; border-radius: 5px; }
.diag-text      { font-size: 0.92rem; font-weight: 600; color: #334155; }

/* ══ XAI ══════════════════════════════════════════════════ */
.xai-summary {
  font-size: 0.88rem; color: #475569; line-height: 1.7;
  margin-bottom: 1.1rem; padding: 0.85rem;
  background: #f8fafc; border-left: 3px solid 
#4f46e5;
  border-radius: 0 8px 8px 0;
}
.xai-features { display: flex; flex-direction: column; gap: 0.75rem; }
.xai-row {
  display: grid;
  grid-template-columns: 1fr 1fr auto;
  gap: 0.5rem 0.75rem;
  align-items: center;
  padding: 0.6rem 0.75rem;
  background: #f8fafc;
  border-radius: 8px;
  border: 1px solid #f1f5f9;
}
.xai-left     { display: flex; align-items: center; gap: 0.5rem; }
.xai-icon     { font-size: 1.1rem; flex-shrink: 0; }
.xai-name     { display: block; font-size: 0.82rem; font-weight: 600; color: #0f172a; }
.xai-value    { display: block; font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; color: #64748b; }
.xai-bar-wrap { display: flex; align-items: center; gap: 0.5rem; }
.xai-bar-track { flex: 1; height: 6px; background: #e2e8f0; border-radius: 999px; }
.xai-bar-fill  { height: 100%; border-radius: 999px; }
.xai-weight   { font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; font-weight: 700; white-space: nowrap; }
.xai-effect   { font-size: 0.72rem; font-weight: 700; padding: 2px 7px; border-radius: 4px; white-space: nowrap; }
.xai-neg      { background: #fee2e2; color: #dc2626; }
.xai-warn     { background: #fef3c7; color: #d97706; }

/* ══ RISK FACTORS ═════════════════════════════════════════ */
.risk-factors { display: flex; flex-direction: column; gap: 0.6rem; }
.rf-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: 0.65rem 0.85rem;
  background: #f8fafc; border-radius: 8px; border: 1px solid #f1f5f9;
}
.rf-left    { display: flex; align-items: center; gap: 0.6rem; }
.rf-sev     { width: 26px; height: 26px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; flex-shrink: 0; }
.sev-high   { background: #fee2e2; color: #dc2626; }
.sev-medium { background: #fef3c7; color: #d97706; }
.sev-low    { background: #dcfce7; color: #16a34a; }
.rf-label   { display: block; font-size: 0.88rem; font-weight: 600; color: #0f172a; }
.rf-val     { display: block; font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; color: #64748b; }
.rf-impact  { font-size: 0.75rem; font-weight: 600; padding: 2px 9px; border-radius: 999px; white-space: nowrap; }
.impact-high   { background: #fee2e2; color: #dc2626; }
.impact-medium { background: #fef3c7; color: #d97706; }
.impact-low    { background: #dcfce7; color: #16a34a; }

/* ══ SUMMARY CARD ═════════════════════════════════════════ */
.card-summary   { border-left: 4px solid 
#4f46e5; }
.summary-head   { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
.confidence-badge { display: flex; flex-direction: column; align-items: center; gap: 4px; flex-shrink: 0; }
.conf-ring      { position: relative; width: 52px; height: 52px; }
.conf-svg       { width: 100%; height: 100%; }
.conf-num       { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 0.82rem; font-weight: 800; color: #0f172a; }
.conf-label     { font-size: 0.68rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; }
.summary-text   { font-size: 0.95rem; color: #334155; line-height: 1.85; margin-bottom: 1.1rem; }
.summary-flags  { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.flag-chip      { display: flex; align-items: center; gap: 5px; font-size: 0.8rem; font-weight: 600; padding: 4px 12px; border-radius: 6px; }
.flag-critical  { background: #fee2e2; color: #dc2626; }
.flag-warning   { background: #fef3c7; color: #d97706; }
.flag-info      { background: #dbeafe; color: #1d4ed8; }

/* ══ CHART ════════════════════════════════════════════════ */
.chart-header   { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
.chart-stats    { display: flex; gap: 1.5rem; }
.cs-item        { display: flex; flex-direction: column; align-items: flex-end; }
.cs-val         { font-size: 1.1rem; font-weight: 800; }
.cs-bad         { color: #dc2626; }
.cs-good        { color: #16a34a; }
.cs-label       { font-size: 0.72rem; color: #94a3b8; font-weight: 500; }
.chart-area     { display: flex; gap: 0; border: 1px solid #f1f5f9; border-radius: 8px; overflow: hidden; }
.chart-ylabels  { display: flex; flex-direction: column; justify-content: space-between; padding: 6px 8px 18px; background: #f8fafc; border-right: 1px solid #f1f5f9; font-family: 'JetBrains Mono', monospace; font-size: 0.7rem; color: #94a3b8; min-width: 36px; text-align: right; }
.chart-svg      { flex: 1; height: 160px; display: block; }
.cv             { font-family: 'JetBrains Mono', monospace; font-size: 9px; fill: #64748b; }
.cx             { font-family: 'JetBrains Mono', monospace; font-size: 10px; fill: #94a3b8; }
.chart-legend   { display: flex; gap: 1.5rem; margin-top: 0.75rem; font-size: 0.82rem; color: #64748b; }
.leg            { display: flex; align-items: center; gap: 6px; }
.leg-line       { width: 22px; height: 2.5px; display: inline-block; border-radius: 2px; }
.leg-line.solid  { background: #2563eb; }
.leg-line.dashed { background: repeating-linear-gradient(90deg, #dc2626 0, #dc2626 4px, transparent 4px, transparent 7px); }

/* ══ LABS ══════════════════════════════════════════════════ */
.labs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.85rem; }
.lab-card  { border-radius: 10px; padding: 1rem; border: 1px solid #e2e8f0; }
.lab-critical { background: #fef2f2; border-color: #fecaca; }
.lab-high     { background: #fffbeb; border-color: #fde68a; }
.lab-borderline { background: #fff7ed; border-color: #fed7aa; }
.lab-normal   { background: #f0fdf4; border-color: #bbf7d0; }
.lab-top      { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.35rem; }
.lab-name     { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: #475569; }
.lab-st       { font-size: 0.65rem; font-weight: 700; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
.lst-critical  { background: #fecaca; color: #991b1b; }
.lst-high      { background: #fde68a; color: #854d0e; }
.lst-borderline{ background: #fed7aa; color: #9a3412; }
.lst-normal    { background: #bbf7d0; color: #14532d; }
.lab-value    { font-size: 1.6rem; font-weight: 800; color: #0f172a; line-height: 1.1; margin-bottom: 0.4rem; }
.lab-unit     { font-size: 0.75rem; font-weight: 400; color: #64748b; }
.lab-bar      { margin-bottom: 0.35rem; }
.lb-track     { height: 5px; background: #e2e8f0; border-radius: 999px; position: relative; }
.lb-normal    { position: absolute; top: 0; height: 100%; background: rgba(34,197,94,0.3); border-radius: 999px; }
.lb-marker    { position: absolute; top: -4px; width: 13px; height: 13px; border-radius: 50%; margin-left: -6px; border: 2px solid white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
.lbm-critical  { background: #dc2626; }
.lbm-high      { background: #d97706; }
.lbm-borderline{ background: #ea580c; }
.lbm-normal    { background: #16a34a; }
.lab-ref      { font-family: 'JetBrains Mono', monospace; font-size: 0.68rem; color: #94a3b8; margin-bottom: 0.35rem; }
.lab-note     { font-size: 0.78rem; color: #64748b; line-height: 1.45; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 0.35rem; }

/* ══ RECOMMENDATIONS ══════════════════════════════════════ */
.recs { display: flex; flex-direction: column; gap: 0.85rem; }
.rec-item {
  display: flex; gap: 1rem;
  padding: 1.1rem 1.25rem;
  border-radius: 10px; border: 1px solid #e2e8f0;
  border-left: 4px solid;
}
.rec-urgent { border-left-color: #dc2626; background: #fef9f9; }
.rec-high   { border-left-color: #d97706; background: #fffdf5; }
.rec-medium { border-left-color: #2563eb; background: #f8fbff; }
.rec-left   { display: flex; flex-direction: column; align-items: center; gap: 0.4rem; flex-shrink: 0; padding-top: 2px; }
.rec-icon   { font-size: 1.4rem; }
.rec-urg    { font-size: 0.62rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; padding: 2px 6px; border-radius: 4px; white-space: nowrap; }
.urg-urgent { background: #fee2e2; color: #dc2626; }
.urg-high   { background: #fef3c7; color: #d97706; }
.urg-medium { background: #dbeafe; color: #1d4ed8; }
.rec-body   { flex: 1; }
.rec-title  { font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
.rec-cat    { font-family: 'JetBrains Mono', monospace; font-size: 0.7rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.5rem; }
.rec-text   { font-size: 0.88rem; font-weight: 500; color: #1e293b; margin-bottom: 0.4rem; line-height: 1.55; }
.rec-rationale { font-size: 0.83rem; color: #64748b; line-height: 1.6; margin-bottom: 0.5rem; }
.rec-ev     { font-family: 'JetBrains Mono', monospace; font-size: 0.68rem; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 4px; border: 1px solid #e2e8f0; }

/* ══ FOOTER ═══════════════════════════════════════════════ */
.page-footer {
  border-top: 1px solid #e2e8f0;
  padding: 1.5rem 2.5rem;
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 3rem;
  align-items: start;
  background: white;
}
.footer-sigs { display: flex; gap: 2.5rem; }
.sig         { display: flex; flex-direction: column; gap: 4px; }
.sig-line    { width: 150px; border-bottom: 1px solid #334155; margin-bottom: 6px; height: 28px; }
.sig span    { font-size: 0.78rem; color: #64748b; }
.footer-disc { font-size: 0.78rem; color: #94a3b8; line-height: 1.65; padding-top: 2px; }

/* ══ RESPONSIVE ═══════════════════════════════════════════ */
@media (max-width: 1100px) {
  .page-body { grid-template-columns: 1fr; }
  .page-footer { grid-template-columns: 1fr; }
}
@media (max-width: 700px) {
  .site-header { padding: 1rem 1.25rem; }
  .page-body   { padding: 1.25rem; }
}
@media print {
  :global(body) { background: white; }
  .page-body    { padding: 1rem; }
}
</style>