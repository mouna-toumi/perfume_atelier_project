<template>
    <footer class="footer">
        <div class="container-xxl">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                    <div class="footer-brand gap-2 mb-3">
                        <img :src="logoUrl" alt="L'Atelier du Parfum" class="footer-logo" />
                    </div>
                    <p class="footer-description">
                        Un voyage olfactif au cœur des parfums Christian Dior. L'Atelier du Parfum est un guide dédié pour mieux comprendre et choisir vos fragrances Dior.
                    </p>
                </div>
                <div class="col-lg-2 col-md-6 col-12 mb-4 mb-lg-0">
                    <h5 class="footer-heading">Liens rapides</h5>
                    <ul class="footer-links">
                        <li><Link href="/" class="footer-link">Accueil</Link></li>
                        <li><Link href="/shop" class="footer-link">Boutique</Link></li>
                        <li><Link href="/blog" class="footer-link">Blog</Link></li>
                        <li><Link href="/about" class="footer-link">Nos engagements</Link></li>
                        <li><Link href="/contact" class="footer-link">Contact</Link></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0">
                    <h5 class="footer-heading">Contact</h5>
                    <ul class="footer-contact">
                        <li class="footer-contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>123 Boulevard des Parfums, 75000 Paris, France</span>
                        </li>
                        <li class="footer-contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:+33123456789">+33 1 23 45 67 89</a>
                        </li>
                        <li class="footer-contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:contact@atelierduparfum.fr">contact@atelierduparfum.fr</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <h5 class="footer-heading">Suivez-nous</h5>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-12">
                        <div class="footer-copyright">
                            <p>&copy; {{ new Date().getFullYear() }} L'Atelier du Parfum. Tous droits réservés.</p>
                            <div class="footer-legal">
                                <Link href="/mentions-legales" class="footer-legal-link">Mentions légales</Link>
                                <span class="separator">|</span>
                                <Link href="/politique-confidentialite" class="footer-legal-link">Politique de confidentialité</Link>
                                <span class="separator">|</span>
                                <Link href="/cgv" class="footer-legal-link">CGV</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

const logoUrl = '/assets/img/logo.svg';
</script>

<style>
@import '../../../css/footer.css';
</style>
