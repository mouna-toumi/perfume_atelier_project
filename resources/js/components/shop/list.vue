<template>
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 col-md-4 col-12 mb-4">
            <div class="shop-sidebar">
                <h3 class="section-subtitle">Filtres</h3>

                <!-- Perfume Type Filter -->
                <div class="filter-section mb-4">
                    <label class="form-label">Type de parfum</label>
                    <div class="filter-options">
                        <label v-for="opt in filterTypes" :key="opt.value" class="form-check mb-2">
                            <input type="checkbox" :value="opt.value" v-model="selectedTypes" class="form-check-input">
                            <span class="form-check-label">{{ opt.label }}</span>
                        </label>
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="filter-section mb-4">
                    <label class="form-label">Gamme de prix</label>
                    <div class="filter-options">
                        <label v-for="opt in filterPrices" :key="opt.value" class="form-check mb-2">
                            <input type="checkbox" :value="opt.value" v-model="selectedPrices" class="form-check-input">
                            <span class="form-check-label">{{ opt.label }}</span>
                        </label>
                    </div>
                </div>

                <!-- Collection Filter -->
                <div class="filter-section mb-4">
                    <label class="form-label">Collection</label>
                    <div class="filter-options">
                        <label v-for="opt in filterCollections" :key="opt.value" class="form-check mb-2">
                            <input type="checkbox" :value="opt.value" v-model="selectedCollections" class="form-check-input">
                            <span class="form-check-label">{{ opt.label }}</span>
                        </label>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-3" @click="resetFilters">
                    Réinitialiser
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9 col-md-8 col-12">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
                <h2 class="section-subtitle mb-3">Sélection de parfums Christian Dior</h2>
                 <select class="form-select mb-3" v-model="sortValue" style="width: fit-content;">
                        <option v-for="opt in sortOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
            </div>

            <div class="products-grid">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12 my-5" v-for="product in processedProducts" :key="product.id">
                        <div class="card cardProduct" :title="product.name">
                            <div class="card-header">
                                <img :src="product.image" alt="">
                            </div>
                            <div class="card-body">
                                <h3 :title="product.name">{{ product.name.length > 25
                                    ? product.name.substring(0, 25) + '...'
                                    : product.name
                                    }}
                                </h3>
                                <div class="d-flex justify-content-between gap-2">
                                    <p v-for="r in product.remplissage" :key="r">{{ r }}ml</p>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-center align-items-center gap-2 pt-0">
                                <p>{{ product.price.toFixed(2) }}€</p>
                            </div>
                            <div class="hoverBox">
                                <a :href="`/product/${product.id}`" class="btn btn-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button @click="addToCart(product)" class="btn btn-secondary">
                                    <i class="bi bi-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination (static for now) -->
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-end gap-2">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                             <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ShopPage',
    data() {
        return {
            products: [
                {
                    id: 1,
                    name: 'Lucky - Christian Dior',
                    price: 265.0,
                    type: 'mixte',
                    collection: 'collection-privee',
                    image: '/assets/img/products/lucky.png',
                    remplissage: [50, 100, 250],
                },
                {
                    id: 2,
                    name: 'Gris Dior - Christian Dior',
                    price: 265.0,
                    type: 'mixte',
                    collection: 'collection-privee',
                    image: '/assets/img/products/gris-dior.png',
                    remplissage: [50, 100, 250],
                },
                {
                    id: 3,
                    name: 'Sakura - Christian Dior',
                    price: 265.0, type: 'mixte',
                    collection: 'collection-privee',
                    image: '/assets/img/products/sakura.png',
                    remplissage: [50, 100, 250],
                },
                {
                    id: 4,
                    name: 'Oud Ispahan - Christian Dior',
                    price: 290.0, type: 'mixte',
                    collection: 'collection-privee',
                    image: '/assets/img/products/oud.png',
                    remplissage: [50, 100, 250],
                },

                {
                    id: 5,
                    name: "Bois d'Argent - Christian Dior",
                    price: 290.0,
                    type: 'mixte',
                    collection: 'collection-privee',
                    image: '/assets/img/products/bois-argent.png',
                    remplissage: [50, 100, 250],
                },
                {
                    id: 6,
                    name: 'Ambre nuit - Christian Dior',
                    price: 125.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/ambre_nuit.png',
                    remplissage: [30, 50, 100],
                },
                {
                    id: 7,
                    name: 'Bois talisman - Christian Dior',
                    price: 98.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/bois_talisman.png',
                    remplissage: [30, 50, 100],
                },
                {
                    id: 8,
                    name: 'Dioriviera - Christian Dior',
                    price: 99.0,
                    type: 'homme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/dioriviera.png',
                    remplissage: [60, 100, 200],
                },
                {
                    id: 9,
                    name: 'Gris dior - Christian Dior',
                    price: 89.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/gris_dior.png',
                    remplissage: [30, 50, 100],
                },
                {
                    id: 10,
                    name: 'La coule noir - Christian Dior',
                    price: 145.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/la_coule_noir.png',
                    remplissage: [50, 100],
                },
                {
                    id: 11,
                    name: 'New look - Christian Dior',
                    price: 175.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/new_look.png',
                    remplissage: [50, 100],
                },
                {
                    id: 12,
                    name: 'Rouge travalgar - Christian Dior',
                    price: 85.0,
                    type: 'homme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/rouge_travalgar.png',
                    remplissage: [50, 100],
                },
            ],
            selectedTypes: [],
            selectedPrices: [],
            selectedCollections: [],
            sortValue: 'default',
            filterTypes: [
                { value: 'femme', label: 'Parfum femme' },
                { value: 'homme', label: 'Parfum homme' },
                { value: 'mixte', label: 'Parfum mixte' },
                { value: 'coffret', label: 'Coffrets' },
            ],
            filterPrices: [
                { value: '0-20', label: 'Moins de 20€' },
                { value: '20-50', label: '20€ - 50€' },
                { value: '50-100', label: '50€ - 100€' },
                { value: '100+', label: 'Plus de 100€' },
            ],
            filterCollections: [
                { value: 'classique', label: 'Collection Classique' },
                { value: 'signature', label: 'Collection Signature' },
                { value: 'nocturne', label: 'Collection Nocturne' },
                { value: 'edition-limitee', label: 'Éditions limitées' },
                { value: 'collection-privee', label: 'Collection Privée' },
            ],
            sortOptions: [
                { value: 'default', label: 'Trier par défaut' },
                { value: 'price-asc', label: 'Prix croissant' },
                { value: 'price-desc', label: 'Prix décroissant' },
                { value: 'name-asc', label: 'Nom A-Z' },
                { value: 'name-desc', label: 'Nom Z-A' },
            ],
        };
    },
    computed: {
        processedProducts() {
            let result = [...this.products];

            if (this.selectedTypes.length > 0) {
                result = result.filter(p => this.selectedTypes.includes(p.type));
            }

            if (this.selectedCollections.length > 0) {
                result = result.filter(p => this.selectedCollections.includes(p.collection));
            }

            if (this.selectedPrices.length > 0) {
                result = result.filter(p => {
                    return this.selectedPrices.some(range => {
                        switch (range) {
                            case '0-20':
                                return p.price < 20;
                            case '20-50':
                                return p.price >= 20 && p.price <= 50;
                            case '50-100':
                                return p.price > 50 && p.price <= 100;
                            case '100+':
                                return p.price > 100;
                            default:
                                return true;
                        }
                    });
                });
            }

            switch (this.sortValue) {
                case 'price-asc':
                    result.sort((a, b) => a.price - b.price);
                    break;
                case 'price-desc':
                    result.sort((a, b) => b.price - a.price);
                    break;
                case 'name-asc':
                    result.sort((a, b) => a.name.localeCompare(b.name));
                    break;
                case 'name-desc':
                    result.sort((a, b) => b.name.localeCompare(a.name));
                    break;
                default:
                    break;
            }

            return result;
        }
    },
    methods: {
        resetFilters() {
            this.selectedTypes = [];
            this.selectedPrices = [];
            this.selectedCollections = [];
            this.sortValue = 'default';
        },
        addToCart(product) {
            const event = new CustomEvent('addToCart', {
                detail: {
                    productId: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                }
            });
            document.dispatchEvent(event);
        }
    }
};
</script>
<style scoped>
.shop-sidebar h3 {
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
     border-bottom: 1px solid #211e1e;
}
</style>