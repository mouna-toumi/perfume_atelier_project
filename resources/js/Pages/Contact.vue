<template>
    <div>

        <Head :title="title" />
        <section class="mt-5">
            <div class="container">
                <div class="contact-header text-center">
                    <p class="page-label mb-2">Parfums Christian Dior</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h1 class="section-title text-center">Nous <strong>Contacter</strong></h1>
                </div>



            </div>
        </section>

        <section>
            <div class="container">
                <div class="row g-4 mb-5">
                    <!-- Nous appeler -->
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card contact-info-card contact-info-sticky mb-4">
                            <div class="card-body">
                                <p class="mb-4">
                                    Nos Ambassadeurs vous réservent un accueil personnalisé et auront le plaisir de vous
                                    accompagner dans votre découverte de la Maison Dior et de ses produits.
                                </p>
                                <h2 class="section-subtitle mb-3">Nous appeler</h2>
                                <p class="mb-2">
                                    Nos Ambassadeurs sont à votre écoute et vous apportent un conseil personnalisé par
                                    téléphone.
                                </p>
                                <p class="mb-1">
                                    <strong>Parfums Christian Dior</strong> et ses collections de fragrances, maquillage
                                    et soins :<br>
                                    <a href="tel:+33149538888" class="contact-tel">+33 (0)1 49 53 88 88</a>
                                </p>
                                <p class="text-muted small mb-0">
                                    Service disponible du lundi au samedi de 9h à 19h.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Nous adresser un email -->
                    <div class="col-lg-8 col-12 mx-auto">
                        <div class="card contact-form-card">
                            <div class="card-body">
                                <h2 class="section-subtitle mb-4">Nous adresser un email</h2>
                                <p class="form-required-note small text-muted mb-4">(*) Les champs marqués d'un
                                    astérisque sont obligatoires.</p>
                                <form class="contact-form" @submit.prevent="submit">
                                    <p class="form-group-label mb-2">Vos informations</p>
                                    <div class="row mb-3">
                                        <div class="col-12 mb-2">
                                            <label class="form-label">Civilité *</label>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input"
                                                        id="civM" value="M." required>
                                                    <label class="form-check-label" for="civM">M.</label>
                                                </div>
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input"
                                                        id="civMme" value="Mme">
                                                    <label class="form-check-label" for="civMme">Mme</label>
                                                </div>
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input"
                                                        id="civMlle" value="Mlle">
                                                    <label class="form-check-label" for="civMlle">Mlle</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-12 mb-3">
                                            <label for="firstName" class="form-label">Prénom *</label>
                                            <input v-model="form.firstName" type="text" class="form-control"
                                                id="firstName" placeholder="Votre prénom" required>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label for="lastName" class="form-label">Nom *</label>
                                            <input v-model="form.lastName" type="text" class="form-control"
                                                id="lastName" placeholder="Votre nom" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-12 mb-3">
                                            <label for="country" class="form-label">Pays / Région</label>
                                            <select v-model="form.country" class="form-select" id="country">
                                                <option value="France">France</option>
                                                <option value="Belgique">Belgique</option>
                                                <option value="Suisse">Suisse</option>
                                                <option value="Canada">Canada</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label for="langue" class="form-label">Langue</label>
                                            <select v-model="form.langue" class="form-select" id="langue">
                                                <option value="Français">Français</option>
                                                <option value="English">English</option>
                                                <option value="Español">Español</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">E-mail *</label>
                                        <input v-model="form.email" type="email" class="form-control" id="email"
                                            placeholder="exemple@email.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Téléphone mobile</label>
                                        <input v-model="form.phone" type="tel" class="form-control" id="phone"
                                            placeholder="+33 6 12 34 56 78">
                                    </div>

                                    <p class="form-group-label mb-2 mt-4">Votre demande</p>
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Objet *</label>
                                        <select v-model="form.subject" class="form-select" id="subject" required>
                                            <option value="">Sélectionnez un objet</option>
                                            <option value="information-produits">Information sur les produits</option>
                                            <option value="experience-apres-vente">Expérience après-vente</option>
                                            <option value="boutique-en-ligne">Boutique en ligne</option>
                                            <option value="site-internet">Site internet & E-services</option>
                                            <option value="maison-dior">La Maison Dior</option>
                                            <option value="donnees-personnelles">Données personnelles - exercice de
                                                droits</option>
                                            <option value="programme-fidelite">Programme de fidélité</option>
                                            <option value="autre">Autre demande</option>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label for="message" class="form-label">Votre message *</label>
                                        <textarea v-model="form.message" class="form-control" id="message" rows="4"
                                            maxlength="360" placeholder="Décrivez votre demande en quelques mots..." required></textarea>
                                        <div class="form-text">{{ form.message.length }} / 360 caractères</div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">ENVOYER</button>
                                </form>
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
import { reactive } from 'vue';

const title = 'Nous contacter';
const form = reactive({
    civilite: 'Mme',
    firstName: '',
    lastName: '',
    country: 'France',
    langue: 'Français',
    email: '',
    phone: '',
    subject: '',
    message: '',
});

function submit() {
    // TODO: router.post('/contact', form)
}
</script>

<style>
@import '../../css/contact.css';
</style>
