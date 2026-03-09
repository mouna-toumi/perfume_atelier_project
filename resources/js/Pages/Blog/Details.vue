<template>
    <div>
        <Head :title="title" />
        <section class="blog-detail-section mt-5">
            <div class="container-xxl">
                <details-blog :article-id="id" />
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import detailsBlog from '../../components/blogs/details.vue';

const props = defineProps({
    id: { type: [String, Number], required: true },
    title: { type: String, default: 'Article' },
});
</script>

<style>
@import '../../../css/blog.css';
@import '../../../css/blog-detail.css';
</style>
