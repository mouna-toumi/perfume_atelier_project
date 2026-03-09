<template>
    <div class="row align-items-start">
        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
            <div class="product-image-container">
                <img :src="mainImage" :alt="product.title + ' - ' + product.brand" class="product-main-image"
                    id="mainImage" />
                <div class="product-thumbnails mt-3">
                    <img v-for="(thumb, index) in product.images" :key="index" :src="thumb" :alt="'Vue ' + (index + 1)"
                        :class="['thumbnail', { active: mainImage === thumb }]" @click="changeImage(thumb)" />
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-12">
            <div class="product-info">
                <p class="page-label mb-2">{{ product.collection }}</p>
                <div class="page-divider mb-3"></div>
                <h1 class="product-title">{{ product.title }}</h1>
                <div class="product-meta">
                    <span class="product-vintage">Collection : {{ product.collection }}</span>
                    <span class="product-region">Origine : {{ product.origin }}</span>
                </div>
                <div class="product-price-section">
                    <span class="product-price">{{ product.priceFormatted }}</span>
                    <span class="product-tax">TTC</span>
                </div>

                <div class="product-description mb-4">
                    <p>{{ product.description }}</p>
                </div>

                <div class="tasting-notes" v-if="product.notes && product.notes.length">
                    <h3 class="form-label">Notes olfactives</h3>
                    <ul>
                        <li v-for="(note, index) in product.notes" :key="index">
                            <strong>{{ note.label }} :</strong> {{ note.text }}
                        </li>
                    </ul>
                </div>

                <div class="quantity-section mb-4">
                    <label for="quantity" class="form-label">Quantité</label>
                    <div class="input-group" style="width: fit-content;">
                        <button type="button" class="input-group-text text-dark" @click="decreaseQuantity">−</button>
                        <input type="number" id="quantity" v-model.number="quantity" min="1" max="10"
                            class="form-control text-center" />
                        <button type="button" class="input-group-text text-dark" @click="increaseQuantity">+</button>
                    </div>
                </div>

                <div class="product-actions">
                    <button type="button" class="btn btn-primary btn-lg w-100 mb-3" @click="addToCart">
                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                    </button>
                    <button type="button" class="btn btn-secondary btn-lg w-100" @click="addToFavorites">
                        <i class="bi bi-heart"></i> Ajouter aux favoris
                    </button>
                </div>

                <div class="product-details-tabs mt-4">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#details"
                                type="button">
                                Détails
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#shipping" type="button">
                                Livraison
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content mt-3">
                        <div class="tab-pane fade show active" id="details" role="tabpanel">
                            <div class="details-content">
                                <p v-for="(detail, key) in product.details" :key="key">
                                    <strong>{{ detail.label }} :</strong> {{ detail.value }}
                                </p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="shipping" role="tabpanel">
                            <div class="details-content">
                                <p><strong>Livraison :</strong> 2-3 jours ouvrés</p>
                                <p><strong>Frais de port :</strong> Gratuits à partir de 100 € d'achat</p>
                                <p><strong>Retrait en magasin :</strong> Disponible</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'DetailsProduct',
    props: {
        /** Product object from Laravel (optional). Shape: { id, title, brand, collection, origin, price, priceFormatted, description, images[], notes[], details[] } */
        initialProduct: {
            type: Object,
            default: null,
        },
    },
    data() {
        const defaultProduct = {
            title: 'Gris Dior',
            brand: 'Christian Dior',
            collection: 'La Collection Privée Christian Dior',
            origin: 'Paris, France',
            priceFormatted: '265,00 €',
            price: 265,
            description:
                "Gris Dior est une interprétation moderne des codes de la maison : un parfum au caractère affirmé, lumineux et enveloppant. Son sillage élégant habille la peau comme un tailleur couture, tout en laissant une empreinte subtilement mystérieuse.",
            images: [
                '/assets/img/details/image-1.jpg',
                '/assets/img/details/image-2.jpg',
                '/assets/img/details/image-3.jpg',
                '/assets/img/details/image-4.jpg',
            ],
            notes: [
                { label: 'Notes de tête', text: "Agrumes lumineux, touches d'épices douces" },
                { label: 'Notes de cœur', text: 'Bouquet de fleurs blanches et de rose' },
                { label: 'Notes de fond', text: 'Bois modernes, muscs enveloppants' },
            ],
            details: [
                { label: 'Famille olfactive', value: 'Chypré moderne' },
                { label: 'Concentration', value: 'Eau de Parfum' },
                { label: 'Tenue', value: '6 à 8 heures selon la peau' },
                { label: 'Contenance', value: '125 ml (format Collection Privée)' },
            ],
            id: 1,
        };
        return {
            quantity: 1,
            product: this.initialProduct ? { ...defaultProduct, ...this.initialProduct } : defaultProduct,
            mainImage: (this.initialProduct?.images?.[0]) ?? defaultProduct.images[0],
        };
    },
    methods: {
        changeImage(src) {
            this.mainImage = src;
        },
        increaseQuantity() {
            if (this.quantity < 10) this.quantity++;
        },
        decreaseQuantity() {
            if (this.quantity > 1) this.quantity--;
        },
        addToCart() {
            document.dispatchEvent(
                new CustomEvent('addToCart', {
                    detail: {
                        productId: this.product.id,
                        quantity: this.quantity,
                        name: `${this.product.title} - ${this.product.brand}`,
                        price: this.product.price,
                        image: this.mainImage,
                    },
                })
            );
        },
        addToFavorites() {
            // À brancher sur votre logique favoris si besoin
        },
    },
};
</script>
