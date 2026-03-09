<template>
    <div>
        <Head :title="title" />
        <section class="legal-page mt-5 py-4">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Informations légales</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h1 class="section-title">Mentions <strong>légales</strong></h1>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12">
                        <div class="legal-content">
                            <h2>Éditeur du site</h2>
                            <p>L'Atelier du Parfum – Site dédié à l'univers des parfums Christian Dior.</p>

                            <h2>Hébergement</h2>
                            <p>Ce site est hébergé par [indiquer l'hébergeur et son adresse].</p>

                            <h2>Propriété intellectuelle</h2>
                            <p>L'ensemble du contenu de ce site (textes, images, vidéos, logos) est protégé par le droit d'auteur et les marques déposées. Parfums Christian Dior et les marques mentionnées sont des marques de Christian Dior Couture. Toute reproduction ou utilisation non autorisée est interdite.</p>

                            <h2>Crédits</h2>
                            <p>Conception et réalisation : L'Atelier du Parfum. Contenus et univers visuel inspirés de l'univers Parfums Christian Dior.</p>

                            <h2>Contact</h2>
                            <p>Pour toute question relative aux mentions légales : <Link href="/contact" class="legal-link">Nous contacter</Link>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

const title = 'Mentions légales';
</script>

<style scoped>
.legal-content {
    font-family: "Open Sans", sans-serif;
    color: #211e1e;
    line-height: 1.8;
}
.legal-content h2 {
    font-family: "Poppins", sans-serif;
    font-size: 1.25rem;
    font-weight: 600;
    color: #211e1e;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
}
.legal-content h2:first-of-type {
    margin-top: 0;
}
.legal-content p {
    margin-bottom: 1rem;
}
.legal-link {
    color: #b6836e;
    font-weight: 600;
    text-decoration: none;
}
.legal-link:hover {
    color: #211e1e;
}
</style>
