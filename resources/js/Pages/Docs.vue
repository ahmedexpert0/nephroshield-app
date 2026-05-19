<script setup>
import { Head, Link } from "@inertiajs/vue3";
</script>

<template>
    <Head title="NephroShield Docs" />

    <div class="docs-shell">
        <section class="docs-hero">
            <div class="docs-inner">
                <span class="docs-eyebrow">Documentation</span>
                <h1>NephroShield technical documentation</h1>
                <p>
                    Explore our AI architecture, explainable predictions,
                    deployment details, and future API reference.
                </p>
                <div class="docs-actions">
                    <Link href="/" class="btn-docs-back">Back to homepage</Link>
                </div>
            </div>
        </section>

        <section class="docs-grid">
            <article class="docs-card">
                <h2>AI model architecture</h2>
                <p>
                    Learn how our explainable CKD model combines biomarkers,
                    clinical variables, and patient history.
                </p>
            </article>
            <article class="docs-card">
                <h2>Explainable AI</h2>
                <p>
                    Read how feature importance and transparency are designed
                    into every prediction.
                </p>
            </article>
            <article class="docs-card">
                <h2>Technologies</h2>
                <p>
                    Overview of the stack powering NephroShield from data
                    ingestion to model inference.
                </p>
            </article>
            <article class="docs-card">
                <h2>Deployment & API</h2>
                <p>
                    Guidance for clinics, hospitals, and integration teams on
                    deployment and API usage.
                </p>
            </article>
        </section>
    </div>
</template>

<style scoped>
.docs-shell {
    min-height: 100vh;
    background: #f8fafc;
    color: #0f172a;
    padding: 4rem 1.5rem 3rem;
    font-family: "Plus Jakarta Sans", system-ui, sans-serif;
}
.docs-hero {
    max-width: 900px;
    margin: 0 auto 3rem;
    padding: 3rem 2rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 28px;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
}
.docs-eyebrow {
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.16em;
    color: #0f766e;
    font-weight: 700;
    font-size: 0.8rem;
    margin-bottom: 1rem;
}
.docs-hero h1 {
    font-size: clamp(2rem, 4vw, 3.4rem);
    margin-bottom: 1rem;
    line-height: 1.05;
}
.docs-hero p {
    font-size: 1rem;
    line-height: 1.8;
    color: #475569;
    max-width: 680px;
}
.docs-actions {
    margin-top: 1.75rem;
}
.btn-docs-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.95rem 1.6rem;
    border-radius: 999px;
    background: #0d9488;
    color: white;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s;
}
.btn-docs-back:hover {
    background: #0f766e;
}
.docs-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    gap: 1.5rem;
}
@media (min-width: 768px) {
    .docs-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
.docs-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    padding: 2rem;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.06);
}
.docs-card h2 {
    font-size: 1.1rem;
    margin-bottom: 0.85rem;
    color: #0f172a;
}
.docs-card p {
    color: #475569;
    line-height: 1.75;
}
</style>
