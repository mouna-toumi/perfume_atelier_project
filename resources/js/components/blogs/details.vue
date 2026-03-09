<template>
    <section>
        <div class="container-xxl">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="/blog">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ article.title }}</li>
                </ol>
            </nav>

            <!-- Section 1 : images à gauche, détails à droite (style page produit) -->
            <div class="card cardBlogDetail">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
                            <div class="blog-detail-images">
                                <img :src="mainImage" :alt="article.title" class="img-fluid w-100 blog-main-image" />
                                <div class="blog-thumbnails mt-3 d-flex gap-2 flex-wrap"
                                    v-if="article.images && article.images.length > 1">
                                    <img v-for="(thumb, index) in article.images" :key="index" :src="thumb"
                                        :alt="'Image ' + (index + 1)"
                                        :class="['thumbnail', { active: mainImage === thumb }]"
                                        @click="mainImage = thumb" />
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="blog-detail-meta">
                                <p class="page-label mb-2">{{ article.category }}</p>
                                <div class="page-divider mb-3"></div>
                                <h1 class="article-title mb-3">{{ article.title }}</h1>

                                <div class="article-meta-list mb-3">
                                    <div class="meta-item">
                                        <i class="bi bi-calendar3"></i>
                                        <span>Date de publication : {{ article.date }}</span>
                                    </div>
                                    <div class="meta-item" v-if="article.creator">
                                        <i class="bi bi-person"></i>
                                        <span>Créateur : {{ article.creator }}</span>
                                    </div>
                                    <div class="meta-item" v-if="article.readingTime">
                                        <i class="bi bi-clock"></i>
                                        <span>Lecture : {{ article.readingTime }}</span>
                                    </div>
                                    <div class="meta-item" v-if="article.updatedAt">
                                        <i class="bi bi-pencil"></i>
                                        <span>Dernière mise à jour : {{ article.updatedAt }}</span>
                                    </div>
                                </div>

                                <div class="article-tags mb-3" v-if="article.tags && article.tags.length">
                                    <span class="meta-label"><i class="bi bi-tags"></i> Tags :</span>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <span v-for="tag in article.tags" :key="tag"
                                            class="badge bg-primary text-dark border">{{ tag }}</span>
                                    </div>
                                </div>
                                <div class="cardBeige p-3">
                                    <p class="article-excerpt text-muted" v-if="article.excerpt">{{ article.excerpt }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Section 2 : contenu du blog en dessous -->
                    <article class="blog-article-content">
                        <div class="article-body" v-html="article.content"></div>
                    </article>
                </div>
            </div>

        </div>
    </section>

    <section class="" v-if="relatedArticles.length">
        <div class="container-xxl">
            <div class="mb-5">
                <p class="page-label text-center mb-2">Parfums Christian Dior</p>
                <div class="d-flex justify-content-center">
                    <div class="page-divider mb-3"></div>
                </div>
                <h2 class="section-title text-center mb-4">Articles similaires</h2>
            </div>
            <div class="row mt-5">
                <div v-for="related in relatedArticles" :key="related.id" class="col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card cardBlog h-100">
                        <div class="card-header px-0 pt-0">
                            <img :src="related.image" :alt="related.title" class="card-img-top" />
                        </div>
                        <div class="card-body">
                            <h2 class="h5">
                                <a :href="`/blog/${related.id}`">{{ related.title }}</a>
                            </h2>
                            <span class="text-muted small">{{ related.date }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
const ARTICLES = {
    1: {
        id: 1,
        title: 'Comment bien porter un parfum Christian Dior',
        date: '15 Mars 2024',
        updatedAt: '20 Mars 2024',
        category: 'Conseils',
        creator: 'L\'Atelier du Parfum',
        readingTime: '5 min',
        excerpt: 'Les bons gestes pour appliquer J\'adore, Sauvage ou Miss Dior. Préparation de la peau, quantité idéale et zones de vaporisation.',
        tags: ['Conseils', 'Application', 'Parfum', 'Dior'],
        image: '/assets/img/blogs/blog-1.png',
        images: [
            '/assets/img/blogs/blog-1.png',
            '/assets/img/blogs/blog-2.png',
            '/assets/img/blogs/blog-3.png',
            '/assets/img/blogs/blog-4.png',
        ],
        content: `
            <p>Porter un parfum Christian Dior, c'est bien plus qu'une simple vaporisation. Voici les bons gestes pour sublimer J'adore, Sauvage ou Miss Dior.</p>
            <h3>Préparer sa peau</h3>
            <p>Appliquez votre parfum sur une peau propre et légèrement hydratée. Évitez les zones trop sèches ou les résidus de savon. Le meilleur moment : juste après la douche, sur une peau encore tiède.</p>
            <h3>La quantité idéale</h3>
            <p>Deux à quatre pulvérisations suffisent pour la plupart des fragrances Dior. Commencez sobre : le sillage se diffuse au fil des heures. Pour les Eaux de Parfum de La Collection Privée, une à deux vaporisations peuvent suffire.</p>
            <h3>Où appliquer ?</h3>
            <p>Points chauds recommandés : poignets, pli des coudes, base du cou, derrière les oreilles. Évitez de frotter les poignets après application pour ne pas altérer les notes.</p>
        `,
    },
    2: {
        id: 2,
        title: 'Comprendre les collections de parfums Christian Dior',
        date: '10 Mars 2024',
        updatedAt: '12 Mars 2024',
        category: 'Collections',
        creator: 'L\'Atelier du Parfum',
        readingTime: '6 min',
        excerpt: 'Découvrez les différentes gammes Dior : classiques féminins, fragrances masculines et La Collection Privée.',
        tags: ['Collections', 'Dior', 'Parfumerie', 'Histoire'],
        image: '/assets/img/blogs/blog-2.png',
        images: [
            '/assets/img/blogs/blog-2.png',
            '/assets/img/blogs/blog-1.png',
            '/assets/img/blogs/blog-3.png',
            '/assets/img/blogs/blog-4.png',
        ],
        content: `
            <p>L'univers des parfums Dior s'organise en plusieurs collections, chacune portant une identité forte.</p>
            <h3>Les grands classiques féminins</h3>
            <p>J'adore, Miss Dior, Diorissimo : des icônes qui traversent les décennies. Ces fragrances incarnent l'élégance et la féminité de la maison.</p>
            <h3>Les fragrances masculines</h3>
            <p>Sauvage, Fahrenheit, Eau Sauvage : des parfums qui affirment un caractère. De l'épice au bois, chaque création raconte une facette de la masculinité Dior.</p>
            <h3>La Collection Privée</h3>
            <p>Gris Dior, Oud Ispahan, Bois d'Argent : des créations plus confidentielles, signées François Demachy. Des matières nobles pour les amateurs de parfumerie d'exception.</p>
        `,
    },
    3: {
        id: 3,
        title: 'Quel parfum Christian Dior pour votre personnalité ?',
        date: '5 Mars 2024',
        updatedAt: null,
        category: 'Conseils',
        creator: 'L\'Atelier du Parfum',
        readingTime: '4 min',
        excerpt: 'J\'adore, Miss Dior, Sauvage ou La Collection Privée : trouvez la fragrance qui vous ressemble.',
        tags: ['Conseils', 'Personnalité', 'Choix', 'Dior'],
        image: '/assets/img/blogs/blog-3.png',
        images: [
            '/assets/img/blogs/blog-3.png',
            '/assets/img/blogs/blog-1.png',
            '/assets/img/blogs/blog-2.png',
            '/assets/img/blogs/blog-4.png',
        ],
        content: `
            <p>Choisir son parfum Dior, c'est choisir une facette de soi. Voici une sélection selon votre personnalité et vos occasions.</p>
            <h3>L'audacieuse : J'adore</h3>
            <p>Pour celles qui aiment la lumière et l'éclat. Une fragrance solaire et florale, idéale au quotidien comme pour les moments de fête.</p>
            <h3>La romantique : Miss Dior</h3>
            <p>Rose et jasmin, fraîcheur et douceur. Miss Dior convient aux esprits délicats et aux occasions en amoureux.</p>
            <h3>L'intense : Sauvage</h3>
            <p>Pour un caractère affirmé. Bergamote, épices et bois : une signature masculine immédiatement reconnaissable.</p>
            <h3>L'esthète : La Collection Privée</h3>
            <p>Gris Dior, Oud Ispahan ou Bois d'Argent pour ceux qui cherchent une fragrance rare et travaillée.</p>
        `,
    },
    4: {
        id: 4,
        title: 'Comment bien conserver vos parfums Christian Dior',
        date: '28 Février 2024',
        updatedAt: '1 Mars 2024',
        category: 'Conseils',
        creator: 'L\'Atelier du Parfum',
        readingTime: '4 min',
        excerpt: 'Lumière, chaleur, humidité : les bons réflexes pour préserver la qualité de vos flacons Dior.',
        tags: ['Conservation', 'Conseils', 'Parfum', 'Entretien'],
        image: '/assets/img/blogs/blog-4.png',
        images: [
            '/assets/img/blogs/blog-4.png',
            '/assets/img/blogs/blog-1.png',
            '/assets/img/blogs/blog-2.png',
            '/assets/img/blogs/blog-3.png',
        ],
        content: `
            <p>La qualité de vos flacons Dior se préserve dans le temps à condition de respecter quelques règles simples.</p>
            <h3>Éviter la lumière</h3>
            <p>Conservez vos parfums à l'abri de la lumière directe. Une armoire ou un tiroir sont idéaux. Les coffrets d'origine protègent aussi les flacons.</p>
            <h3>Limiter la chaleur</h3>
            <p>Ne pas exposer les parfums à des températures élevées (salle de bain surchauffée, voiture en été). Une pièce fraîche (15–25 °C) est recommandée.</p>
            <h3>Humidité et bouchon</h3>
            <p>Gardez le bouchon bien fermé pour limiter l'oxydation. Une humidité modérée convient ; évitez les environnements trop secs ou trop humides.</p>
            <p>Avec ces réflexes, votre parfum Dior gardera son sillage et sa tenue plus longtemps.</p>
        `,
    },
};

const ALL_ARTICLES = Object.values(ARTICLES);

export default {
    name: 'DetailsBlog',
    props: {
        articleId: {
            type: [String, Number],
            default: null,
        },
    },
    data() {
        const id = this.articleId != null ? Number(this.articleId) : this.getIdFromUrl();
        const article = ARTICLES[id] || this.getDefaultArticle(id);
        const relatedArticles = ALL_ARTICLES.filter((a) => a.id !== article.id).slice(0, 3);
        const mainImage = (article.images && article.images[0]) || article.image || '';
        return {
            article,
            relatedArticles,
            mainImage,
        };
    },
    methods: {
        getIdFromUrl() {
            const match = window.location.pathname.match(/\/blog\/(\d+)/);
            return match ? Number(match[1]) : 1;
        },
        getDefaultArticle(id) {
            return {
                id,
                title: 'Article',
                date: '',
                category: 'Blog',
                creator: '',
                tags: [],
                image: '/assets/img/blogs/blog-4.png',
                images: [
                    '/assets/img/blogs/blog-4.png',
                    '/assets/img/blogs/blog-1.png',
                    '/assets/img/blogs/blog-2.png',
                ],
                content: '<p>Article non trouvé.</p>',
            };
        },
    },
};
</script>

<style scoped>
.blog-detail-images .thumbnail {
    width: 64px;
    height: 64px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    opacity: 0.75;
    border-radius: 4px;
}

.blog-detail-images .thumbnail.active,
.blog-detail-images .thumbnail:hover {
    opacity: 1;
    border-color: #333;
}
</style>
