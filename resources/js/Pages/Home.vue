<template>
    <div>
        <Head :title="title" :description="description" />
        <section id="hero" class="hero pt-5">
            <div class="content container-xxl h-100 d-flex align-items-center">
                <div class="row align-items-center mt-5">
                    <div class="col-lg-6 col-md-6 col-12 text">
                        <div class="card">
                            <div class="card-body">
                                <h1 class="mb-4">Un voyage olfactif au cœur des parfums <strong>Christian Dior</strong></h1>
                                <p>L'Atelier du Parfum vous guide dans l'univers des créations Christian Dior : de J'adore à Sauvage, en passant par La Collection Privée.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-12 images">
                        <img src="/assets/img/image-hero.png" alt="" class="plante" />
                        <div class="parfumBox">
                            <img src="/assets/img/parfum-hero.svg" alt="" class="parfum-hero" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="products" class="products">
            <div class="container-xxl">
                <favorite-products />
            </div>
        </section>
        <section id="history" class="history">
            <div class="container-xxl">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-11 col-12">
                        <div class="card cardAbout">
                            <div class="card-body d-flex align-items-center">
                                <div class="row align-items-center">
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <h2 class="section-title text-white">Notre <br> <strong>histoire</strong></h2>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <p>Plongez dans l'histoire fascinante de Christian Dior, de ses débuts à sa renommée mondiale, en découvrant les moments clés qui ont façonné la maison de parfum emblématique.</p>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12 image">
                                        <img src="/assets/img/parfum-horizental.png" alt="" class="img-fluid" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="newsletter" class="newsletter pb-0">
            <div class="container-xxl">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                        <div class="card cardNewsletter">
                            <div class="card-header">
                                <h2 class="section-title text-center mb-4">Notre newsletter</h2>
                                <p class="section-description">Recevez nos dernières actualités et offres exclusives directement dans votre boîte de réception.</p>
                            </div>
                            <div class="card-body text-center">
                                <img src="/assets/img/parfums.png" alt="Parfums" class="img-fluid" />
                            </div>
                            <div class="card-footer d-flex justify-content-center align-items-center gap-2">
                                <input type="email" class="form-control" placeholder="Votre Email ..." />
                                <button class="btn btn-primary">Envoyer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import favoriteProducts from '../components/home/fav-products.vue';

const title = "Accueil";
</script>

<style>
@import '../../css/style.css';
</style>
