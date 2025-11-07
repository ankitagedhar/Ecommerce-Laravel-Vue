<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios'

const brandsList = ref([]);

async function TopBrands() {
    let response = await axios.get("/api/brands");
    brandsList.value = response.data[0];
}

onMounted(() => {
    TopBrands();
})
</script>

<template>
    <div class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="heading_s4 text-center">
                        <h2>FEATURED BRANDS</h2>
                    </div>
                    <p class="leads text-center">
                        Featured Brands
                    </p>
                </div>
            </div>
            <div class="row align-items-center" id="TopBrandItem">
                <div class="p-2 col-2" v-for="brand in brandsList.slice(0, 6)" :key="brand.id">
                    <div class="item">
                        <div class="categories_box">
                            <Link :href="`/product-by-brand?id=${brand.id}`">
                            <img :src="brand.image" alt="brand-image" />
                            <span>{{ brand.name }}</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>