<template>
    <nav id="mainNavbar" class="navbar bg-white fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
            <Link href="/" class="navbar-brand">
                <img :src="logoUrl" alt="L'Atelier du Parfum" />
            </Link>
            <div class="d-flex align-items-center justify-content-end gap-3">
                <Link href="/login" class="btn btn-link nav-link">
                    <i class="bi bi-person-plus"></i>
                </Link>
                <button class="btn btn-link nav-link position-relative" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
                    <i class="bi bi-bag"></i>
                    <span v-show="cartCount > 0" class="badge bg-danger cart-badge rounded-pill">{{ cartCount }}</span>
                </button>
            </div>
            <div class="offcanvas menu-nav offcanvas-start h-100" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <img :src="logoUrl" alt="" />
                    <button type="button" class="btn btnClose" data-bs-dismiss="offcanvas" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="offcanvas-body h-100">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <Link href="/" class="nav-link" :class="{ active: page.url === '/' }">Accueil</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/shop" class="nav-link" :class="{ active: page.url.startsWith('/shop') }">Boutique</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/blog" class="nav-link" :class="{ active: page.url.startsWith('/blog') }">Blog</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/about" class="nav-link" :class="{ active: page.url === '/about' }">Nos engagements</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/contact" class="nav-link" :class="{ active: page.url === '/contact' }">Contact</Link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted } from 'vue';

const page = usePage();
const logoUrl = computed(() => '/assets/img/logo.svg');
const cartCount = ref(0);

function onCartCountUpdated(e) {
    cartCount.value = e.detail?.count ?? 0;
}

onMounted(() => {
    document.addEventListener('cartCountUpdated', onCartCountUpdated);
});
onUnmounted(() => {
    document.removeEventListener('cartCountUpdated', onCartCountUpdated);
});
</script>

<style>
@import '../../../css/header.css';
</style>
