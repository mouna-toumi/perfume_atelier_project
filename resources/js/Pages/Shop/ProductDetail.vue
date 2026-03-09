<template>
    <div>
        <Head :title="title" />
        <section class="product-detail-page mt-5">
            <div class="container-xxl">
                <details-product :initial-product="product" />
            </div>
        </section>
        <section>
            <div class="container-xxl">
                <div class="mb-5">
                    <p class="page-label text-center mb-2">Parfums Christian Dior</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h2 class="section-title text-center mb-4">Parfums similaires</h2>
                </div>
                <related-products />
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import detailsProduct from '../../components/shop/details.vue';
import relatedProducts from '../../components/shop/related.vue';

const props = defineProps({
    id: [String, Number],
    product: Object,
    title: { type: String, default: 'Détails du parfum' },
});
</script>

<style>
@import '../../../css/product-detail.css';
</style>
