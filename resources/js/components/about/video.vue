<template>
    <div class="row">
        <div class="col-12 d-flex justify-content-center">
            <div class="video-container">
                <!-- Thumbnail shown when video is closed -->
                <div v-if="!isVideoOpen" class="video-thumbnail-wrapper">
                    <img :src="thumbnailSrc" alt="thumbnailAlt" class="video-thumbnail" @click="openVideo" />
                    <button class="play-button" @click="openVideo" aria-label="Play video">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </button>
                </div>

                <!-- Video shown when opened -->
                <div v-if="isVideoOpen" class="video-wrapper">
                    <video ref="videoPlayer" :src="videoSrc" controls class="video-player" @ended="closeVideo">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, nextTick } from 'vue'

export default {
    name: 'VideoComponent',
    data() {
        return {
            videoSrc: "/assets/videos/histoire.mp4",
            thumbnailSrc: "/assets/img/about/thumbnail.jpg",
        }
    },
    setup() {
        const isVideoOpen = ref(false)
        const videoPlayer = ref(null)

        const openVideo = () => {
            isVideoOpen.value = true
            nextTick(() => {
                const video = videoPlayer.value
                if (video) {
                    video.play().catch(() => {})
                }
            })
        }

        const closeVideo = () => {
            if (videoPlayer.value) {
                videoPlayer.value.pause()
                videoPlayer.value.currentTime = 0
            }
            isVideoOpen.value = false
        }

        return {
            isVideoOpen,
            videoPlayer,
            openVideo,
            closeVideo
        }
    }
}
</script>

<style scoped></style>