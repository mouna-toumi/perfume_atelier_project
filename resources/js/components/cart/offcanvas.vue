<template>
    <div class="offcanvas cartOffcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartOffcanvasLabel">
                Mon Panier
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div v-if="cartItems.length === 0" class="card cardEmpty">
                <div class="card-body text-center">
                    <i class="bi bi-cart-x"></i>
                    <p>Votre panier est vide</p>
                    <Link href="/shop" class="btn btn-primary" @click="closeCart">Découvrir les parfums Christian Dior
                    </Link>
                </div>
            </div>

            <div v-else>
                <div class="cart-items">
                    <div v-for="(item, index) in cartItems" :key="index" class="card cardItem">
                        <div class="card-body p-2">
                            <div class="d-flex gap-2">
                                <img :src="item.image || '/assets/img/logo.svg'" :alt="item.name" @error="onImageError($event)">
                                <div>
                                    <h6>{{ item.name }}</h6>
                                    <p>{{ item.price.toFixed(2) }}€</p>
                                    <div class="input-group">
                                        <button class="input-group-text" @click="decreaseQuantity(index)">-</button>
                                        <span class="form-control">{{ item.quantity }}</span>
                                        <button class="input-group-text" @click="increaseQuantity(index)">+</button>
                                    </div>
                                </div>
                            </div>
                            <button class="btn remove-item" @click="removeItem(index)" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Sous-total:</span>
                        <span>{{ subtotal.toFixed(2) }}€</span>
                    </div>
                    <div class="summary-row">
                        <span>Livraison:</span>
                        <span>{{ shippingCost.toFixed(2) }}€</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>{{ total.toFixed(2) }}€</span>
                    </div>
                </div>

                <div class="cart-actions">
                    <Link href="/checkout" class="btn btn-secondary w-100 mb-2" @click="closeCart">
                    <i class="bi bi-credit-card"></i> Passer la commande
                    </Link>
                    <button class="btn btn-primary w-100" data-bs-dismiss="offcanvas">
                        Continuer les achats
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { Link } from '@inertiajs/vue3'

export default {
    components: { Link },
    name: 'CartOffcanvas',
    setup() {
        const cartItems = ref([])
        const shippingCost = ref(5.00)

        const subtotal = computed(() => {
            return cartItems.value.reduce((sum, item) => sum + (item.price * item.quantity), 0)
        })

        const total = computed(() => {
            return subtotal.value + shippingCost.value
        })

        const totalQuantity = computed(() => {
            return cartItems.value.reduce((sum, item) => sum + item.quantity, 0)
        })

        function emitCartCount() {
            document.dispatchEvent(new CustomEvent('cartCountUpdated', { detail: { count: totalQuantity.value } }))
        }

        watch(totalQuantity, () => emitCartCount(), { immediate: true })

        const addToCart = (product) => {
            const existingItem = cartItems.value.find(item => item.productId === product.productId)

            if (existingItem) {
                existingItem.quantity += product.quantity || 1
            } else {
                cartItems.value.push({
                    productId: product.productId,
                    name: product.name || 'Produit',
                    price: product.price || 0,
                    image: product.image || '/assets/img/logo.svg',
                    quantity: product.quantity || 1
                })
            }

            // Show cart offcanvas
            setTimeout(() => {
                const offcanvasElement = document.getElementById('cartOffcanvas')
                if (offcanvasElement) {
                    const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasElement)
                    offcanvas.show()
                }
            }, 100)
        }

        const increaseQuantity = (index) => {
            if (cartItems.value[index].quantity < 10) {
                cartItems.value[index].quantity++
            }
        }

        const decreaseQuantity = (index) => {
            if (cartItems.value[index].quantity > 1) {
                cartItems.value[index].quantity--
            } else {
                removeItem(index)
            }
        }

        const removeItem = (index) => {
            cartItems.value.splice(index, 1)
        }

        const onImageError = (e) => {
            e.target.src = '/assets/img/logo.svg'
        }

        const closeCart = () => {
            const offcanvasElement = document.getElementById('cartOffcanvas')
            if (offcanvasElement) {
                const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement)
                if (offcanvas) {
                    offcanvas.hide()
                }
            }
        }

        const handleAddToCart = (event) => {
            addToCart(event.detail)
        }

        onMounted(() => {
            document.addEventListener('addToCart', handleAddToCart)
        })

        onUnmounted(() => {
            document.removeEventListener('addToCart', handleAddToCart)
        })

        return {
            cartItems,
            subtotal,
            total,
            shippingCost,
            increaseQuantity,
            decreaseQuantity,
            removeItem,
            closeCart,
            onImageError
        }
    }
}
</script>
<style>
@import '../../../css/cart.css';
</style>