<template>
    <div>
        <Head :title="title" />
        <section id="blog" class="hero blog-page mt-5">
            <div class="content container-xxl h-100 d-flex align-items-center">
                <div class="row align-items-center mt-5">
                    <div class="col-lg-6 col-md-6 col-12 text">
                        <div class="card">
                            <div class="card-body">
                                <h1 class="mb-4">Autour des parfums <strong>Christian Dior</strong></h1>
                                <p>Collections, icônes et conseils pour choisir votre parfum Dior</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-12 images">
                        <img src="/assets/img/image-hero.png" alt="" class="plante" />
                        <div class="parfumBox">
                            <img src="/assets/img/products/lucky.png" alt="" class="parfum-hero" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container-xxl">
                <list-blogs />
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import listBlogs from '../../components/blogs/list.vue';

const title = 'Blog';
</script>

<style>
@import '../../../css/blog.css';
</style>
