<template>
    <div>
        <Head :title="title" />
        <section class="legal-page mt-5 py-4">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Vos données</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h1 class="section-title">Politique de <strong>confidentialité</strong></h1>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12">
                        <div class="legal-content">
                            <h2>Responsable du traitement</h2>
                            <p>Parfums Christian Dior / L'Atelier du Parfum est le responsable du traitement des données personnelles collectées via ce site.</p>

                            <h2>Données collectées</h2>
                            <p>Nous pouvons collecter les données que vous nous communiquez volontairement (nom, prénom, adresse e-mail, téléphone, message) lorsque vous nous contactez ou vous abonnez à notre newsletter.</p>

                            <h2>Finalités</h2>
                            <p>Vos données sont utilisées pour traiter vos demandes de contact, vous envoyer des informations sur nos produits et services (avec votre accord), et améliorer notre site et nos offres.</p>

                            <h2>Vos droits</h2>
                            <p>Conformément au RGPD, vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation du traitement et de portabilité de vos données. Vous pouvez exercer ces droits en nous contactant via le <Link href="/contact" class="legal-link">formulaire de contact</Link>.</p>

                            <h2>Cookies</h2>
                            <p>Ce site peut utiliser des cookies pour le bon fonctionnement des services et l'analyse de la navigation. Vous pouvez gérer vos préférences dans les paramètres de votre navigateur.</p>

                            <h2>Contact</h2>
                            <p>Pour toute question relative à vos données personnelles : <Link href="/contact" class="legal-link">Nous contacter</Link>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

const title = 'Politique de confidentialité';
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
