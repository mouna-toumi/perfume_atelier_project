<template>
    <div>

        <Head :title="title" />
        <section class="about-hero hero text-white">
            <div class="container-xxl h-100">
                <div class="row justify-content-center ">
                    <div class="col-lg-10 col-12 text-center">
                        <p class="page-label text-white mb-2">Parfums Christian Dior</p>
                        <div class="d-flex justify-content-center">
                            <div class="page-divider bg-white mb-3"></div>
                        </div>
                        <h1 class="text-center mb-3">L'engagement au cœur de <strong>notre héritage</strong></h1>
                        <p><i>« Pour un monde plus beau et plus heureux »</i></p>
                        <p class="mb-4">Découvrez notre plateforme d'engagement, une immersion au cœur de notre parcours
                            et de nos actions.</p>
                        <a href="#nos-7-engagements" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
            </div>
        </section>
        <section id="nos-7-engagements" class="">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Nos engagements</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h2 class="section-title">Nos 7 engagements</h2>
                </div>
                <div class="row justify-content-center g-4">
                    <div class="col-lg-4 col-md-6 col-12" v-for="(c, i) in commitments" :key="i">
                        <div class="card cardCommitment h-100">
                            <div class="card-header text-center commitment-icon" v-html="c.icon"></div>
                            <div class="card-body text-center">
                                <h3>{{ c.title }}</h3>
                                <p>{{ c.text }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="history">
            <div class="container-xxl">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-11 col-12">
                        <div class="card cardAbout">
                            <div class="card-body d-flex align-items-center">
                                <div class="row align-items-center">
                                    <div class="col-lg-8 col-md-8 col-12">
                                        <h2 class="section-title text-start text-white mb-2">Notre
                                            <strong>savoir-faire</strong>
                                        </h2>
                                        <p>Nous décryptons les collections Parfums Christian Dior : les icônes comme
                                            J'adore et Sauvage, les variations Miss Dior, jusqu'à La Collection Privée.
                                        </p>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12 image">
                                        <img src="/assets/img/parfum-horizental.png" alt="" class="img-fluid" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="about">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Notre vision</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h2 class="section-title mb-4">L'essence de notre engagement</h2>
                    <p class="section-description">Découvrez le monde des parfums Christian Dior à travers nos vidéos et
                        analyses</p>
                </div>
                <video-about />
            </div>
        </section>
        <section class="values-section">
            <div class="container-xxl">
                <div class="text-center mb-5">
                    <p class="page-label mb-2">Durabilité</p>
                    <div class="d-flex justify-content-center">
                        <div class="page-divider mb-3"></div>
                    </div>
                    <h2 class="section-title">Notre ambition durable</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-12">
                        <blockquote class="about-quote text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 27 25" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M17.8409 1.15382C15.3506 5.63516 14.4437 5.92911 14.2901 5.94374L14.5165 5.94363C16.1503 5.52955 15.757 7.12713 15.757 7.12713C15.6994 8.42768 14.6288 7.54079 14.6288 7.54079L14.6856 7.95445C14.9929 8.15213 15.1199 8.90061 15.1693 9.61674C15.8561 9.14824 16.538 8.29133 16.538 8.29133C16.3125 7.89035 16.7071 7.68965 16.7071 7.68965L17.2712 7.75683C17.6206 6.69099 18.1464 6.62122 18.262 6.6192L18.2791 6.6194C18.2829 6.61959 18.285 6.6198 18.285 6.6198C18.5077 6.14608 19.184 5.13205 19.4609 4.72317L19.5395 4.60756C19.5661 4.56849 19.581 4.54687 19.581 4.54687C20.8211 4.01237 20.5964 4.74799 20.5964 4.74799C19.9647 5.05954 19.4316 6.1871 19.3633 6.33605L19.3559 6.35234C18.4545 8.02387 18.3417 7.62289 18.3417 7.62289C18.2717 7.73399 17.8737 8.08983 17.4325 8.46792L17.2841 8.59447L17.1184 8.73479C16.7075 9.08148 16.3164 9.40275 16.1675 9.52459C16.4357 9.46146 16.683 9.40346 16.8974 9.3532L17.0533 9.31666C17.4511 9.22342 17.7017 9.16479 17.7017 9.16479C18.3454 9.02954 19.0978 8.90363 19.8558 8.79164L20.1233 8.75269C21.795 8.51301 23.4345 8.34366 23.9345 8.29387L24.0273 8.28471C24.0677 8.28076 24.089 8.27874 24.089 8.27874C26.1344 8.44299 26.5301 8.83892 26.6067 8.986L26.615 9.00373C26.6228 9.02268 26.6246 9.03539 26.625 9.04015C26.061 11.2834 24.1457 11.5377 24.1457 11.5377C23.5631 12.0215 23.5257 12.1491 23.5257 12.1491C22.962 13.0145 18.5875 12.2543 18.5875 12.2543C18.3304 12.1305 18.0741 12.1791 17.7638 12.2505L18.7078 13.0137C19.6572 14.9574 19.7741 17.3938 19.7785 18.3949L19.7785 18.5125C19.7776 18.732 19.7715 18.8569 19.7715 18.8569C19.631 19.9964 19.4188 19.4209 19.4188 19.4209L19.4188 19.284L19.4184 18.2409L19.4184 18.1931L19.418 17.7377L19.418 17.7028L19.4176 17.4377C19.4176 17.4214 19.4176 17.4057 19.4176 17.3909L19.4172 17.1667L18.9461 16.909L18.8527 15.6714L18.4412 15.4682C18.4283 13.8081 18.1944 13.7088 18.1944 13.7088C17.7664 12.1627 16.2561 12.3971 16.0159 12.4448L15.9896 12.45L16.3494 12.3561C16.204 12.3371 16.0627 12.3119 15.925 12.2826L15.9937 13.9352L16.006 13.9328C18.1427 13.5409 17.87 16.3051 17.87 16.3051L17.8141 16.431L17.87 20.0504C17.6908 20.5216 17.5322 20.8989 17.4022 21.1879C17.1658 21.716 17.0245 21.9544 17.0245 21.9544C17.0089 22.0268 16.9932 22.1007 16.9775 22.1752L16.9308 22.3992C16.8306 22.884 16.74 23.3531 16.7105 23.5583C16.704 23.6001 16.6964 23.6567 16.6863 23.7315C16.5818 24.5613 16.0344 24.5061 15.9619 24.4951L15.9539 24.4938C15.6863 24.3427 15.8514 23.0584 16.0983 21.7524L16.1504 21.4823C16.4157 20.1337 16.7427 18.8441 16.7427 18.8441C17.1376 17.3843 17.25 15.1613 17.25 15.1613C17.25 15.1613 16.5559 14.9386 16.0511 15.3303L16.0519 15.3382C16.0519 15.3382 17.3438 18.3237 14.8449 21.9726L14.8488 21.971L14.7258 22.1421L14.7015 22.1769C14.3711 22.6228 13.9872 23.0756 13.5254 23.5428C13.5254 23.5428 12.582 22.5405 12.2128 21.9667L12.2031 21.953C9.80497 18.4348 10.9282 15.5373 11.0057 15.348C10.4997 14.9321 9.78497 15.1615 9.78497 15.1615C9.78497 15.1615 9.8973 17.384 10.2923 18.8438C10.2923 18.8438 10.3374 19.0217 10.4077 19.3145L10.4664 19.5613C10.5767 20.0292 10.7234 20.6759 10.8579 21.3475L10.911 21.6172C11.1718 22.9684 11.358 24.3374 11.081 24.4935C11.081 24.4935 10.4614 24.6206 10.3486 23.7316C10.337 23.6431 10.327 23.5721 10.3179 23.5161L10.3112 23.4769L10.3197 23.5491C10.2892 23.3292 10.1939 22.8293 10.0832 22.298L10.035 22.069L10.0104 21.9545C10.0104 21.9545 9.69342 21.4184 9.21202 20.1729L9.16493 20.0501L9.2221 16.4307L9.16493 16.3053C9.16493 16.3053 8.89264 13.541 11.0286 13.9329L11.0675 13.9407L11.1376 12.269C10.9803 12.3041 10.8184 12.3342 10.651 12.3561L11.0096 12.45C10.8816 12.4218 9.31964 12.1082 8.83514 13.6104L8.8057 13.7088C8.8057 13.7088 8.80222 13.7102 8.79609 13.7158L8.78751 13.7247C8.73394 13.7862 8.57934 14.0733 8.56028 15.346L8.55889 15.4682L8.14741 15.6714L8.054 16.909L7.58293 17.1667L7.58282 17.223L7.5828 17.2348L7.58242 17.4889L7.58238 17.5162L7.58205 17.8108C7.58202 17.8358 7.582 17.8617 7.58197 17.8882L7.58163 18.3399L7.5816 18.3909L7.58132 19.4209C7.58132 19.4209 7.36873 19.9964 7.22862 18.8569C7.22862 18.8569 7.22252 18.732 7.22159 18.5125L7.2216 18.3949C7.22587 17.4201 7.33681 15.0847 8.21911 13.1681L8.29236 13.0137L9.23669 12.2506C8.9262 12.1792 8.66986 12.1305 8.41262 12.2543C8.41262 12.2543 4.03809 13.0145 3.47441 12.1491C3.47441 12.1491 3.43697 12.0215 2.85437 11.5377C2.85437 11.5377 0.939079 11.2834 0.375 9.04225L0.37539 9.03757C0.382278 8.98329 0.510865 8.47149 2.91114 8.27874C2.91114 8.27874 4.3982 8.42014 6.10754 8.64671L6.3531 8.67965C6.39424 8.68524 6.43546 8.69087 6.47676 8.69655L6.74313 8.73367C6.78764 8.73996 6.83219 8.7463 6.87677 8.75269L7.14434 8.79164C7.23351 8.80481 7.3226 8.81818 7.41145 8.83174L7.67709 8.87294C8.25033 8.9634 8.80614 9.06136 9.2984 9.16479C9.2984 9.16479 9.95599 9.31866 10.8321 9.52429C10.4843 9.2395 8.80954 7.86241 8.65882 7.62289C8.65882 7.62289 8.54569 8.02387 7.64421 6.35234C7.64421 6.35234 7.08053 5.08179 6.40372 4.74799C6.40372 4.74799 6.17905 4.01237 7.41914 4.54687C7.41914 4.54687 8.43255 6.01854 8.71519 6.6198C8.71519 6.6198 8.71722 6.61959 8.7211 6.6194L8.7382 6.6192C8.85007 6.62116 9.34603 6.68656 9.69465 7.65676L9.729 7.75683L10.2931 7.68965C10.2931 7.68965 10.6877 7.89035 10.4622 8.29133C10.4622 8.29133 11.1587 9.16708 11.8533 9.63205C11.9409 9.13198 12.013 8.30365 12.3765 7.95445L12.4325 7.54079L12.4263 7.54578C12.3393 7.6153 11.359 8.36988 11.3059 7.12713C11.3059 7.12713 10.911 5.52955 12.5452 5.94363L12.7404 5.94346L12.735 5.94308C12.5707 5.92142 11.6814 5.58117 9.22033 1.15382C9.22033 1.15382 8.99486 0.443974 9.6145 0.503551L10.4036 2.21818C10.4036 2.21818 10.2909 1.56748 10.6859 2.09987L11.1364 3.34169L11.6429 3.28253C11.6429 3.28253 12.0943 4.52435 13.3348 5.58912C13.3348 5.58912 13.3543 5.71649 13.5042 5.7166L13.5304 5.71445L13.5572 5.7166C13.7075 5.71649 13.7281 5.58912 13.7281 5.58912C14.967 4.52435 15.4179 3.28253 15.4179 3.28253L15.9257 3.34169L16.3766 2.09987C16.7704 1.56748 16.6584 2.21818 16.6584 2.21818L17.4468 0.503551C18.0668 0.443974 17.8409 1.15382 17.8409 1.15382Z"
                                    fill="#6e6d6d"></path>
                            </svg>
                            <p class="about-quote-text mt-2">« Nos objectifs sont alignés avec la stratégie LVMH Life 360, et
                                notre rôle est de veiller à ce que ces ambitions soient atteintes tout en favorisant
                                l'innovation en matière de durabilité. »</p>
                            <footer class="about-quote-author mt-3">
                                <strong>Cécile Lochard</strong><br>
                                <span class="about-quote-role">Directrice Internationale développement durable Parfums
                                    Christian Dior</span>
                            </footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import videoAbout from '../components/about/video.vue';

const title = 'Nos engagements';
const commitments = [
    {
        title: 'Femmes',
        icon: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none"><path fill="currentColor" d="M9.5 17.75a.75.75 0 0 0 0 1.5zm5 1.5a.75.75 0 0 0 0-1.5zM11.25 22a.75.75 0 1 0 1.5 0zm0-6v2.5h1.5V16zm.75 1.75H9.5v1.5H12zm2.5 0H12v1.5h2.5zm-3.25.75V22h1.5v-3.5z"/><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M8.5 2.936A7 7 0 1 1 5.936 5.5"/></g></svg>`,
        text: 'Célébrer leur talent dans toute sa diversité.'
    },
    {
        title: 'Biodiversité',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path fill="currentColor" d="M1.4 1.7c.216.289.65.84 1.725 1.274c1.093.44 2.884.774 5.834.528l.37-.023c1.823-.06 3.117.598 3.956 1.579C14.16 6.082 14.5 7.41 14.5 8.5c0 .58-.032 1.285-.229 1.997q.198.248.382.54c.756 1.2 1.19 2.563 1.348 3.966a1 1 0 0 1-1.98.198c-.13-.97-.397-1.913-.868-2.77C12.173 13.386 10.565 14 8 14c-1.854 0-3.32-.544-4.45-1.435c-1.125-.887-1.89-2.095-2.391-3.383C.16 6.62.16 3.646.509 1.902L.73.806zm-.05 1.39c-.146 1.609-.008 3.809.74 5.728c.457 1.17 1.13 2.213 2.079 2.961c.942.744 2.185 1.22 3.83 1.221c2.588 0 3.91-.66 4.609-1.445c-1.789-2.46-4.121-1.213-6.342-2.68c-.74-.488-1.735-1.323-1.844-2.308c-.023-.214.237-.274.38-.112c1.4 1.6 3.573 1.757 5.59 2.045c1.227.215 2.21.526 3.033 1.158c.058-.39.075-.782.075-1.158c0-.91-.288-1.988-.975-2.792c-.626-.732-1.622-1.281-3.167-1.229l-.316.02c-3.05.253-5.01-.08-6.291-.598a5.3 5.3 0 0 1-1.4-.811"/></svg>',
        text: 'Restaurer les écosystèmes et participer à des projets de conservation.'
    },
    {
        title: 'Climat',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><path fill="currentColor" d="M26 40.031a2 2 0 1 1 0 4a2 2 0 0 1 0-4m-7-2a2 2 0 1 1 0 4a2 2 0 0 1 0-4m14 0a2 2 0 1 1 0 4a2 2 0 0 1 0-4M25.999 12.01c6.337 0 9.932 4.194 10.455 9.26h.16c4.078 0 7.384 3.297 7.384 7.365S40.692 36 36.614 36h-21.23C11.306 36 8 32.703 8 28.635s3.306-7.365 7.384-7.365h.16c.526-5.1 4.118-9.26 10.455-9.26m0 2.495c-4.261 0-7.975 3.448-7.975 8.21c0 .755-.656 1.347-1.408 1.347h-1.42c-2.594 0-4.697 2.114-4.697 4.721s2.103 4.722 4.697 4.722h21.606c2.594 0 4.697-2.114 4.697-4.722c0-2.607-2.103-4.72-4.697-4.72h-1.42c-.752 0-1.408-.593-1.408-1.348c0-4.823-3.714-8.21-7.975-8.21M13.178 4.002c1.59.086 3.134.544 4.526 1.348a10.1 10.1 0 0 1 4.418 5.193a12 12 0 0 0-2.189.855c-.64-1.741-2.06-3.156-3.992-4.262a6.4 6.4 0 0 0-1.425-.59c.364 3.04.247 5.108-1.057 7.578l-.268.479c-1.295 2.197-3.207 3.497-6.125 4.84c.322.318.812.692 1.212.974q.681.48 1.403.818a9.4 9.4 0 0 0-1.822 1.874l-.31-.172a10.1 10.1 0 0 1-3.284-3.028a1.5 1.5 0 0 1 .731-2.265c3.285-1.176 5.055-2.5 6.067-4.432c1.105-2.11 1.31-4.348.576-7.354a1.502 1.502 0 0 1 1.539-1.856"/></svg>',
        text: 'Prendre le climat en compte dans chaque décision.'
    },
    {
        title: 'Beauté responsable',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 16.5A4.5 4.5 0 1 1 7.5 12A4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 1 1 4.5 4.5a4.5 4.5 0 1 1-4.5 4.5m0-9V9m-4.5 3H9m7.5 0H15m-3 4.5V15M8 8l1.88 1.88m4.24 0L16 8m-8 8l1.88-1.88m4.24 0L16 16"/></g></svg>',
        text: 'Garantir la transparence et l\'excellence dans la formulation des produits.'
    },
    {
        title: 'Éco-conception',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="m29.508 22.255l-2.078-3.74l-1.748.97l2.078 3.742a1.85 1.85 0 0 1-.023 1.853c-.34.576-.941.92-1.61.92H18.83l2.58-2.59L20 22l-5 5l5 5l1.41-1.41L18.83 28h7.298a3.83 3.83 0 0 0 3.332-1.906a3.83 3.83 0 0 0 .048-3.84ZM5.873 26a1.85 1.85 0 0 1-1.61-.92a1.85 1.85 0 0 1-.022-1.853l4.11-7.4l1.049 3.52l1.912-.567L9.303 12l-6.78 2.008l.567 1.912l3.493-1.03l-4.09 7.365a3.83 3.83 0 0 0 .047 3.84A3.83 3.83 0 0 0 5.873 28H12v-2zM25.51 9.654l-1.048 3.519L19.35 3.97C18.664 2.737 17.412 2 16 2s-2.665.737-3.35 1.971L9.57 9.515l1.749.97l3.08-5.543C14.725 4.352 15.324 4 16 4s1.274.353 1.602.942l5.092 9.167l-3.494-1.03l-.566 1.913L25.414 17l2.008-6.78z"/></svg>',
        text: 'Concevoir de manière responsable en limitant notre impact.'
    },
    {
        title: 'Culture et savoir-faire',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M408.563 48H103.438L16 179.156v24.786L199.421 480h113.158L496 203.942v-24.786Zm-17.125 32l63.407 95.111H347.739L317.808 80Zm-163.7 0h56.524l29.93 95.111H197.808Zm-107.175 0h73.629l-29.931 95.111H57.155Zm96.016 368L56.525 207.111h106.793L219.813 448Zm36.1 0l-56.492-240.889h119.626L259.318 448Zm42.739 0h-3.234l56.5-240.889h106.791Z"/></svg>',
        text: 'Transmettre notre héritage culturel et valoriser le savoir-faire du monde.'
    },
    {
        title: 'Mobiliser et prendre soin des talents',
        icon: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path fill="currentColor" d="M8 2a1.5 1.5 0 1 0 0 3a1.5 1.5 0 0 0 0-3M5.5 3.5a2.5 2.5 0 1 1 5 0a2.5 2.5 0 0 1-5 0M4 8.5q.001-.274.056-.53l-1.944.52a1.5 1.5 0 0 0-1.06 1.838l.388 1.449a3 3 0 0 0 3.773 2.092a4 4 0 0 1-.683-.878a2 2 0 0 1-2.124-1.473l-.389-1.45a.5.5 0 0 1 .354-.612L4 9.02zm6.886 5.398l-.1-.028c.267-.26.498-.555.684-.879a2 2 0 0 0 2.124-1.473l.388-1.45a.5.5 0 0 0-.353-.612L12 9.02V8.5q-.001-.274-.056-.53l1.943.52a1.5 1.5 0 0 1 1.061 1.838l-.388 1.449a3 3 0 0 1-3.674 2.12M2 5a1 1 0 1 1 2 0a1 1 0 0 1-2 0m1-2a2 2 0 1 0 0 4a2 2 0 0 0 0-4m10 1a1 1 0 1 0 0 2a1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0a2 2 0 0 1-4 0M6.5 7A1.5 1.5 0 0 0 5 8.5V11a3 3 0 1 0 6 0V8.5A1.5 1.5 0 0 0 9.5 7zM6 8.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V11a2 2 0 1 1-4 0z"/></svg>',
        text: 'Impliquer nos talents et nos partenaires dans la mise en œuvre de notre raison d\'être collective.'
    },
];
</script>

<style>
@import '../../css/about.css';
</style>
