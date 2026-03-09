<template>
    <div>
        <Head :title="title" />
        <section class="checkout-page mt-4 pb-5">
            <div class="container-xxl">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <Link href="/">Accueil</Link>
                        </li>
                        <li class="breadcrumb-item">
                            <Link href="/shop">Boutique</Link>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Commande</li>
                    </ol>
                </nav>

                <h1 class="section-title mb-4">Finaliser la <strong>commande</strong></h1>

                <form @submit.prevent="submitOrder">
                    <div class="row">
                        <!-- Colonne gauche : formulaires -->
                        <div class="col-lg-8 col-12 mb-4 mb-lg-0">
                            <!-- 1. Informations personnelles -->
                            <div class="card cardCheckout mb-4">
                                <div class="card-header pt-3">
                                    <h2 class="section-subtitle mb-0"><i class="bi bi-person"></i> Informations personnelles</h2>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Civilité *</label>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input" id="civM" value="M." required>
                                                    <label class="form-check-label" for="civM">M.</label>
                                                </div>
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input" id="civMme" value="Mme">
                                                    <label class="form-check-label" for="civMme">Mme</label>
                                                </div>
                                                <div class="form-check">
                                                    <input v-model="form.civilite" type="radio" class="form-check-input" id="civMlle" value="Mlle">
                                                    <label class="form-check-label" for="civMlle">Mlle</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label class="form-label">Prénom *</label>
                                            <input v-model="form.firstName" type="text" class="form-control" placeholder="Votre prénom" required>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label class="form-label">Nom *</label>
                                            <input v-model="form.lastName" type="text" class="form-control" placeholder="Votre nom" required>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label class="form-label">E-mail *</label>
                                            <input v-model="form.email" type="email" class="form-control" placeholder="exemple@email.com" required>
                                        </div>
                                        <div class="col-md-6 col-12 mb-3">
                                            <label class="form-label">Téléphone *</label>
                                            <input v-model="form.phone" type="tel" class="form-control" placeholder="+33 6 12 34 56 78" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Informations de livraison -->
                            <div class="card cardCheckout mb-4">
                                <div class="card-header pt-3">
                                    <h2 class="section-subtitle mb-0"><i class="bi bi-truck"></i> Informations de livraison</h2>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Adresse *</label>
                                            <input v-model="form.address" type="text" class="form-control" placeholder="Numéro et nom de rue" required>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Complément d'adresse</label>
                                            <input v-model="form.address2" type="text" class="form-control" placeholder="Bâtiment, étage, code d'accès...">
                                        </div>
                                        <div class="col-md-4 col-12 mb-3">
                                            <label class="form-label">Code postal *</label>
                                            <input v-model="form.zipCode" type="text" class="form-control" placeholder="75000" required>
                                        </div>
                                        <div class="col-md-4 col-12 mb-3">
                                            <label class="form-label">Ville *</label>
                                            <input v-model="form.city" type="text" class="form-control" placeholder="Paris" required>
                                        </div>
                                        <div class="col-md-4 col-12 mb-3">
                                            <label class="form-label">Pays *</label>
                                            <select v-model="form.country" class="form-select" required>
                                                <option value="France">France</option>
                                                <option value="Belgique">Belgique</option>
                                                <option value="Suisse">Suisse</option>
                                                <option value="Luxembourg">Luxembourg</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Mode de paiement -->
                            <div class="card cardCheckout mb-4">
                                <div class="card-header pt-3">
                                    <h2 class="section-subtitle mb-0"><i class="bi bi-credit-card"></i> Mode de paiement</h2>
                                </div>
                                <div class="card-body">
                                    <div class="payment-methods">
                                        <div class="form-check">
                                            <input v-model="form.paymentMethod" type="radio" class="form-check-input" id="payCard" value="card" required>
                                            <label class="form-check-label" for="payCard">
                                                <i class="bi bi-credit-card-2-front"></i> Carte bancaire (CB, Visa, Mastercard)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input v-model="form.paymentMethod" type="radio" class="form-check-input" id="payPaypal" value="paypal">
                                            <label class="form-check-label" for="payPaypal">
                                                <i class="bi bi-paypal"></i> PayPal
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Confirmation et boutons -->
                            <div class="card cardCheckout mb-4">
                                <div class="card-body">
                                    <div class="form-check mb-4">
                                        <input v-model="form.acceptTerms" type="checkbox" class="form-check-input" id="acceptTerms" required>
                                        <label class="form-check-label" for="acceptTerms">
                                            J'accepte les <Link href="/cgv" class="checkout-link">Conditions générales de vente</Link> et la <Link href="/politique-confidentialite" class="checkout-link">Politique de confidentialité</Link>. *
                                        </label>
                                    </div>
                                    <div class="d-flex flex-column flex-sm-row gap-2">
                                        <Link href="/shop" class="btn btn-secondary">Retour à la boutique</Link>
                                        <button type="submit" class="btn btn-primary flex-grow-1">
                                            <i class="bi bi-lock-fill"></i> Confirmer la commande
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite : récapitulatif -->
                        <div class="col-lg-4 col-12">
                            <div class="card checkout-summary order-summary">
                                <div class="card-body">
                                    <h3 class="section-subtitle">Récapitulatif</h3>
                                    <div class="summary-items">
                                        <div v-for="(item, index) in summaryItems" :key="index" class="summary-item">
                                            <div class="item-info">
                                                <img :src="item.image || '/assets/img/logo.svg'" :alt="item.name" @error="($e) => $e.target.src = '/assets/img/logo.svg'">
                                                <div>
                                                    <h6>{{ item.name }}</h6>
                                                    <span>Qté : {{ item.quantity }} × {{ item.price.toFixed(2) }} €</span>
                                                </div>
                                            </div>
                                            <span class="item-price">{{ (item.quantity * item.price).toFixed(2) }} €</span>
                                        </div>
                                        <p v-if="summaryItems.length === 0" class="text-muted small mb-0">Votre panier est vide.</p>
                                    </div>
                                    <div class="summary-totals">
                                        <div class="total-row">
                                            <span>Sous-total</span>
                                            <span>{{ subtotal.toFixed(2) }} €</span>
                                        </div>
                                        <div class="total-row">
                                            <span>Livraison</span>
                                            <span>{{ shippingCost.toFixed(2) }} €</span>
                                        </div>
                                        <div class="total-row final">
                                            <span>Total TTC</span>
                                            <span>{{ total.toFixed(2) }} €</span>
                                        </div>
                                    </div>
                                    <p class="security-info small mb-0">
                                        <i class="bi bi-shield-lock"></i> Paiement sécurisé
                                    </p>
                                    <button type="submit" class="btn btn-primary w-100 mt-3">
                                        <i class="bi bi-lock-fill"></i> Confirmer la commande
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { reactive, computed } from 'vue';

const title = 'Commande';

// Données récapitulatif (à connecter au panier global plus tard)
const summaryItems = reactive([
    { name: 'Gris Dior - Christian Dior', price: 265, quantity: 1, image: '/assets/img/products/gris-dior.png' },
    { name: 'Sakura - Christian Dior', price: 265, quantity: 2, image: '/assets/img/products/sakura.png' },
]);
const shippingCost = 5.0;

const subtotal = computed(() =>
    summaryItems.reduce((sum, item) => sum + item.price * item.quantity, 0)
);
const total = computed(() => subtotal.value + shippingCost);

const form = reactive({
    civilite: 'Mme',
    firstName: '',
    lastName: '',
    email: '',
    phone: '',
    address: '',
    address2: '',
    zipCode: '',
    city: '',
    country: 'France',
    paymentMethod: 'card',
    acceptTerms: false,
});

function submitOrder() {
    // TODO: envoyer la commande au backend
}
</script>

<style>
@import '../../css/checkout.css';
.checkout-link {
    color: #b6836e;
    text-decoration: none;
    font-weight: 600;
}
.checkout-link:hover {
    color: #211e1e;
}
</style>
