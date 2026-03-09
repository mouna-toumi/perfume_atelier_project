<template>
    <div>
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-6 d-flex justify-content-center colProduct mb-5"
                v-for="(item, index) in products" :key="index">
                <div class="card cardProduct" :title="item.name">
                    <div class="card-header">
                        <img :src="item.image" alt="">
                    </div>
                    <div class="card-body">
                        <h3 :title="item.name">{{ item.name.length > 25
                            ? item.name.substring(0, 25) + '...'
                            : item.name
                            }}
                        </h3>
                        <div class="d-flex justify-content-between gap-2">
                            <p v-for="r in item.remplissage" :key="r">{{ r }}ml</p>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-center align-items-center gap-2 pt-0">
                        <p>{{ item.price }}€</p>
                    </div>
                    <div class="hoverBox">
                        <a href="" class="btn btn-secondary">
                            <i class="bi bi-eye"></i>
                        </a>
                        <button class="btn btn-secondary">
                            <i class="bi bi-cart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-4 d-flex justify-content-center">
                <a href="/shop" class="btn btn-primary">Voir plus</a>
            </div>
        </div>
    </div>
</template>
<script>
export default {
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
            ],
        }
    }
}
</script>