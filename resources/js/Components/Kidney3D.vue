<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import * as THREE from 'three';

const props = defineProps({
    scrollStage: {
        type: Number,
        default: 0
    }
});

const container = ref(null);
let scene, camera, renderer, kidneyGroup, mainMaterial;
let animationId;

// Get color based on CKD stage (0 = Stage 1 healthy, 1 = Stage 5 severe)
const getStageColor = (stage) => {
    // Stage 1: healthy pink/beige (#d4b48c)
    // Stage 5: dark red/crimson (#8b2c2c)
    const r = 212 - Math.min(212, stage * 100);
    const g = 180 - Math.min(180, stage * 140);
    const b = 140 - Math.min(140, stage * 90);
    return new THREE.Color(r / 255, g / 255, b / 255);
};

const updateKidneyMaterial = (stage) => {
    if (!mainMaterial) return;
    const color = getStageColor(stage);
    mainMaterial.color = color;
    // Increase emissive intensity as disease progresses
    mainMaterial.emissiveIntensity = stage * 0.3;
    // Rougher texture for damaged tissue
    mainMaterial.roughness = 0.3 + stage * 0.5;
};

const initThree = () => {
    if (!container.value) return;
    
    const width = container.value.clientWidth;
    const height = 400;
    
    scene = new THREE.Scene();
    scene.background = new THREE.Color(0xf0f6ff);
    scene.fog = new THREE.FogExp2(0xf0f6ff, 0.01);
    
    camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
    camera.position.set(0, 1, 3.5);
    camera.lookAt(0, 0.2, 0);
    
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(width, height);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.value.appendChild(renderer.domElement);
    
    // Lighting
    const ambientLight = new THREE.AmbientLight(0x404060);
    scene.add(ambientLight);
    
    const mainLight = new THREE.DirectionalLight(0xffffff, 1);
    mainLight.position.set(2, 3, 2);
    scene.add(mainLight);
    
    const fillLight = new THREE.PointLight(0xccaa88, 0.5);
    fillLight.position.set(-1, 1, 2);
    scene.add(fillLight);
    
    const backLight = new THREE.PointLight(0x88aaff, 0.4);
    backLight.position.set(0, 1, -2);
    scene.add(backLight);
    
    // Create kidney group
    kidneyGroup = new THREE.Group();
    
    // Main body (elongated sphere)
    const mainGeo = new THREE.SphereGeometry(0.7, 64, 64);
    mainMaterial = new THREE.MeshStandardMaterial({
        color: 0xd4b48c,
        roughness: 0.3,
        metalness: 0.1,
        emissive: 0x221100,
        emissiveIntensity: 0.05
    });
    const mainBody = new THREE.Mesh(mainGeo, mainMaterial);
    mainBody.scale.set(1.2, 0.8, 0.9);
    mainBody.position.set(0, 0, 0);
    kidneyGroup.add(mainBody);
    
    // Upper lobe
    const upperLobeGeo = new THREE.SphereGeometry(0.55, 64, 64);
    const upperLobe = new THREE.Mesh(upperLobeGeo, mainMaterial);
    upperLobe.position.set(-0.4, 0.3, 0.2);
    upperLobe.scale.set(0.85, 0.7, 0.7);
    kidneyGroup.add(upperLobe);
    
    // Lower lobe
    const lowerLobeGeo = new THREE.SphereGeometry(0.55, 64, 64);
    const lowerLobe = new THREE.Mesh(lowerLobeGeo, mainMaterial);
    lowerLobe.position.set(0.45, -0.2, 0.15);
    lowerLobe.scale.set(0.9, 0.75, 0.7);
    kidneyGroup.add(lowerLobe);
    
    // Hilum/renal pelvis detail
    const hilumGeo = new THREE.CylinderGeometry(0.15, 0.18, 0.4, 24);
    const hilumMat = new THREE.MeshStandardMaterial({ color: 0xb87c4f, roughness: 0.5 });
    const hilum = new THREE.Mesh(hilumGeo, hilumMat);
    hilum.position.set(0, 0.4, 0.55);
    hilum.rotation.x = 0.6;
    kidneyGroup.add(hilum);
    
    // Blood vessels (cylinders)
    const vesselMat = new THREE.MeshStandardMaterial({ color: 0xaa6f4c });
    for (let i = 0; i < 6; i++) {
        const vesselGeo = new THREE.CylinderGeometry(0.04, 0.06, 0.25, 6);
        const vessel = new THREE.Mesh(vesselGeo, vesselMat);
        const angle = (i / 6) * Math.PI * 2;
        const rad = 0.65;
        vessel.position.set(Math.cos(angle) * rad, -0.1 + Math.sin(angle) * 0.1, Math.sin(angle) * rad * 0.5);
        vessel.rotation.z = angle;
        kidneyGroup.add(vessel);
    }
    
    scene.add(kidneyGroup);
    
    // Floating particles for medical/tech feel
    const particleCount = 300;
    const particlesGeo = new THREE.BufferGeometry();
    const particlePositions = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount; i++) {
        particlePositions[i * 3] = (Math.random() - 0.5) * 6;
        particlePositions[i * 3 + 1] = (Math.random() - 0.5) * 3;
        particlePositions[i * 3 + 2] = (Math.random() - 0.5) * 4 - 1;
    }
    particlesGeo.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particleMat = new THREE.PointsMaterial({ color: 0x4b7bec, size: 0.015, transparent: true, opacity: 0.3 });
    const particles = new THREE.Points(particlesGeo, particleMat);
    scene.add(particles);
    
    // Animation loop
    const animate = () => {
        animationId = requestAnimationFrame(animate);
        
        // Gentle floating rotation
        kidneyGroup.rotation.y += 0.003;
        kidneyGroup.rotation.x = Math.sin(Date.now() * 0.0005) * 0.03;
        kidneyGroup.rotation.z = Math.cos(Date.now() * 0.0004) * 0.02;
        
        particles.rotation.y += 0.0005;
        
        renderer.render(scene, camera);
    };
    
    animate();
    
    // Handle resize
    const handleResize = () => {
        if (!container.value) return;
        const w = container.value.clientWidth;
        const h = 400;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    
    window.addEventListener('resize', handleResize);
    
    onUnmounted(() => {
        window.removeEventListener('resize', handleResize);
        if (animationId) cancelAnimationFrame(animationId);
        if (renderer) renderer.dispose();
    });
};

// Watch scroll stage to update material
watch(() => props.scrollStage, (newStage) => {
    updateKidneyMaterial(newStage);
}, { immediate: true });

onMounted(() => {
    initThree();
});
</script>

<template>
    <div ref="container" class="kidney-3d-container"></div>
</template>

<style scoped>
.kidney-3d-container {
    width: 100%;
    height: 400px;
    border-radius: 24px;
    overflow: hidden;
    background: linear-gradient(135deg, #eef2ff, #ffffff);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}
</style>