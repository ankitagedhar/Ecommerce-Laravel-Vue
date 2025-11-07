<script setup>
import {ref, onMounted} from 'vue';

const heroSlider = ref([]);
    async function Hero() {
        let response = await axios.get('/api/slider-images');
        heroSlider.value = response.data;
    }

    onMounted(async () => {
        await Hero();
        console.log(heroSlider.value);
    })
</script>

<template>
<div class="banner_section slide_medium shop_banner_slider staggered-animation-wrap">
    <div class="carousel slide carousel-fade light_arrow" id="carouselExampleControls" data-bs-ride="carousel">
        <div class="carousel-inner" id="carouselSection">

            <div v-for="(item, index) in heroSlider" :key="index" :class="['carousel-item', 'background_bg', { active: index === 0 }]" :style="{backgroundImage: `url(${item.image})`}">
                <div class="banner_slide_content">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-7 col-9">
                                <div class="banner_content overflow-hidden">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <Link class="carousel-control-prev" href="#carouselExampleControls" data-bs-slide="prev" role="button"><i class="ion-chevron-left"></i></Link>
        <Link class="carousel-control-next" href="#carouselExampleControls" data-bs-slide="next" role="button"><i class="ion-chevron-right"></i></Link>
    </div>
</div>
</template>

<style scoped></style>