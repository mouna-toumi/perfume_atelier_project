<template>
    <div class="mt-5 pt-5">
        <div class="row mt-3">
            <div v-for="product in products" :key="product.id" class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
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
</template>

<script>
export default {
    name: 'RelatedProducts',
    data() {
        return {
            products: [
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
                    id: 7,
                    name: 'Bois talisman - Christian Dior',
                    price: 98.0,
                    type: 'femme',
                    collection: 'collection-privee',
                    image: '/assets/img/products/bois_talisman.png',
                    remplissage: [30, 50, 100],
                },
            ],
        };
    },
    methods: {
        addToCart(product) {
            document.dispatchEvent(
                new CustomEvent('addToCart', {
                    detail: {
                        productId: product.id,
                        name: product.name,
                        price: product.price,
                        image: product.image,
                        quantity: 1
                    }
                })
            );
        },
    },
};
</script>
