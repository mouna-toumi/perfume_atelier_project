<template>
    <div class="row">
        <div class="col-lg-8 col-12">
            <div class="blog-articles">
                <article v-for="article in articles" :key="article.id" class="card cardBlog blog-article mb-5">
                    <div class="card-header px-0 pt-0">
                        <img :src="article.image" :alt="article.title" class="img-fluid" />
                    </div>
                    <div class="card-body">
                        <div class="info">
                            <span class="article-date"><i class="bi bi-calendar"></i> {{ article.date }}</span>
                            <span class="badge bg-primary">{{ article.category }}</span>
                        </div>
                        <h2>
                            <a :href="`/blog/${article.id}`">{{ article.title }}</a>
                        </h2>
                        <p>{{ article.excerpt }}</p>

                    </div>
                    <div class="card-footer pb-3 pt-0">
                        <a :href="`/blog/${article.id}`">
                            Lire la suite <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>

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

        <div class="col-lg-4 col-12">
            <div class="blog-sidebar">
                <div class="sidebar-widget mb-4">
                    <h3 class="section-subtitle">Catégories</h3>
                    <ul class="category-list">
                        <li v-for="cat in categories" :key="cat.slug">
                            <a href="#">{{ cat.name }} <span>({{ cat.count }})</span></a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-widget mb-4">
                    <h3 class="section-subtitle">Articles récents</h3>
                    <div class="recent-articles">
                        <div v-for="recent in recentArticles" :key="recent.id" class="card cardBlogRecent">
                            <div class="card-body">
                                <img :src="recent.image" :alt="recent.title" class="img-fluid" />
                                <div>
                                    <h4>
                                        <a :href="`/blog/${recent.id}`">{{ recent.title }}</a>
                                    </h4>
                                    <span>{{ recent.date }}</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="sidebar-widget">
                    <h3 class="section-subtitle">Newsletter</h3>
                    <p class="sidebar-desc">Recevez nos derniers articles par email.</p>
                    <form class="newsletter-form" @submit.prevent="subscribeNewsletter">
                        <input v-model="newsletterEmail" type="email" class="form-control mb-2"
                            placeholder="Votre email" required />
                        <button type="submit" class="btn btn-primary w-100">S'abonner</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ListBlogs',
    data() {
        return {
            newsletterEmail: '',
            articles: [
                {
                    id: 1,
                    title: 'Comment bien porter un parfum Christian Dior',
                    excerpt:
                        "Découvrez les bons gestes pour appliquer J'adore, Sauvage ou Miss Dior. Préparation de la peau, quantité idéale, zones de vaporisation : apprenez à sublimer le sillage de votre parfum Dior préféré.",
                    date: '15 Mars 2024',
                    category: 'Conseils',
                    image: '/assets/img/blogs/blog-1.png',
                    images:[
                        '/assets/img/blogs/blog-1.png',
                        '/assets/img/blogs/blog-2.png',
                    ]
                },
                {
                    id: 2,
                    title: 'Comprendre les collections de parfums Christian Dior',
                    excerpt:
                        "Plongez dans les différentes gammes : grands classiques féminins, fragrances masculines emblématiques et La Collection Privée. Chaque collection exprime une facette de l'univers Dior.",
                    date: '10 Mars 2024',
                    category: 'Collections',
                    image: '/assets/img/blogs/blog-2.png',
                },
                {
                    id: 3,
                    title: 'Quel parfum Christian Dior pour votre personnalité ?',
                    excerpt:
                        "J'adore, Miss Dior, Sauvage ou La Collection Privée : une sélection selon votre personnalité et vos occasions pour trouver la fragrance qui vous ressemble.",
                    date: '5 Mars 2024',
                    category: 'Conseils',
                    image: '/assets/img/blogs/blog-3.png',
                },
                {
                    id: 4,
                    title: 'Comment bien conserver vos parfums Christian Dior',
                    excerpt:
                        "Les conditions de conservation sont essentielles pour préserver la qualité de vos flacons Dior. Lumière, chaleur, humidité : les bons réflexes pour garder leur sillage plus longtemps.",
                    date: '28 Février 2024',
                    category: 'Conseils',
                    image: '/assets/img/blogs/blog-4.png',
                },
            ],
            categories: [
                { slug: 'collections-dior', name: 'Collections Dior', count: 12 },
                { slug: 'icones-feminines', name: 'Icônes féminines', count: 8 },
                { slug: 'parfums-masculins', name: 'Parfums masculins', count: 15 },
                { slug: 'conseils-parfum', name: 'Conseils parfum', count: 10 },
                { slug: 'actualites-dior', name: 'Actualités maison Dior', count: 6 },
            ],
            recentArticles: [
                {
                    id: 5,
                    title: "Explorer La Collection Privée Christian Dior",
                    date: '12 Mars 2024',
                    image: '/assets/img/blogs/blog-5.jpg',
                },
                {
                    id: 6,
                    title: "Bien choisir entre J'adore, Miss Dior et Sauvage",
                    date: '8 Mars 2024',
                    image: '/assets/img/blogs/blog-6.png',
                },
            ],
        };
    },
    methods: {
        subscribeNewsletter() {
            if (this.newsletterEmail) {
                // À brancher sur votre API newsletter
                console.log('Newsletter:', this.newsletterEmail);
                this.newsletterEmail = '';
            }
        },
    },
};
</script>
