<template>
    <div>
        <Head :title="title" />
        <section id="shop-hero" class="hero shop-page mt-5">
            <div class="container-xxl">
                <div class="row">
                    <div class="col-12 text mb-5">
                        <div class="card">
                            <div class="card-body text-center">
                                <p class="page-label text-center mb-2">Parfums Christian Dior</p>
                                <div class="d-flex justify-content-center">
                                    <div class="page-divider mb-3"></div>
                                </div>
                                <h1 class="text-center mb-4">Notre <strong>Boutique</strong></h1>
                                <p class="text-center">Découvrez les créations Christian Dior : J'adore, Miss Dior, Sauvage, La Collection Privée et bien plus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <img src="/assets/img/hero-boutique.png" alt="Parfums Christian Dior" class="img-fluid w-100" />
                    </div>
                </div>
            </div>
        </section>
        <section id="products" class="products">
            <div class="container-xxl">
                <list-products />
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import listProducts from '../../components/shop/list.vue';

const title = 'Boutique';
</script>

<style>
@import '../../../css/shop.css';
</style>
