<template>
    <div>
        <Head :title="title" />
        <section class="legal-page mt-5 py-4">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Conditions</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h1 class="section-title">Conditions générales <strong>de vente</strong></h1>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12">
                        <div class="legal-content">
                            <h2>Objet</h2>
                            <p>Les présentes Conditions Générales de Vente (CGV) s'appliquent aux ventes de produits réalisées via le site L'Atelier du Parfum, dans le cadre de la découverte et de la commande de produits inspirés de l'univers Parfums Christian Dior.</p>

                            <h2>Produits et prix</h2>
                            <p>Les produits proposés sont présentés avec leurs caractéristiques et prix en euros TTC. Les prix peuvent être modifiés à tout moment ; le prix applicable est celui affiché au moment de la validation de la commande.</p>

                            <h2>Commande et paiement</h2>
                            <p>La commande est validée après confirmation du paiement. Les moyens de paiement acceptés sont indiqués sur le site au moment du règlement. Les transactions sont sécurisées.</p>

                            <h2>Livraison</h2>
                            <p>Les délais et frais de livraison sont communiqués avant la validation définitive de la commande. Les livraisons sont effectuées à l'adresse indiquée par le client.</p>

                            <h2>Droit de rétractation</h2>
                            <p>Conformément à la réglementation en vigueur, vous disposez d'un délai de 14 jours à compter de la réception du produit pour exercer votre droit de rétractation, sous réserve des conditions légales.</p>

                            <h2>Contact</h2>
                            <p>Pour toute question relative aux CGV : <Link href="/contact" class="legal-link">Nous contacter</Link>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

const title = 'Conditions générales de vente';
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
