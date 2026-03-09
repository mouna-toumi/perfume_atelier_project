<template>
    <div>
        <AppHeader />
        <main id="app">
            <slot />
        </main>
        <AppFooter />
        <cart-offcanvas />
    </div>
</template>

<script setup>
import AppHeader from '../components/layout/AppHeader.vue';
import AppFooter from '../components/layout/AppFooter.vue';
import cartOffcanvas from '../components/cart/offcanvas.vue';
import { onMounted } from 'vue';

onMounted(() => {
    const nav = document.getElementById('mainNavbar');
    if (!nav) return;
    let lastScroll = 0;
    const threshold = 60;
    function onScroll() {
        const current = window.pageYOffset || document.documentElement.scrollTop;
        if (current <= 0) {
            nav.classList.remove('navbar-scroll-hidden');
            lastScroll = current;
            return;
        }
        if (current > lastScroll && current > threshold) {
            nav.classList.add('navbar-scroll-hidden');
        } else {
            nav.classList.remove('navbar-scroll-hidden');
        }
        lastScroll = current;
    }
    window.addEventListener('scroll', onScroll, { passive: true });
});
</script>

<style>
@import '../../css/style.css';
</style>
