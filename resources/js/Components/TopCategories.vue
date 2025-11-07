<script setup>
import { ref, onMounted } from 'vue';

const categories = ref([]);

async function TopCategory() {
    let response = await axios.get('/api/categories');
    categories.value = response.data[0];
}

onMounted(() => {
    TopCategory();
})
</script>
<template>
    <div class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="heading_s4 text-center">
                        <h2>Top Categories</h2>
                    </div>
                    <p class="leads text-center">Top categories.</p>
                </div>
            </div>
            <div class="row align-items-center" id="TopCategoryItem">
                <div class="p-2 col-2" v-for="cat in categories.slice(0, 6)" :key="cat.id">
                    <div class="item">
                        <div class="categories_box">
                            <Link :href="`/product-by-category?id=${cat.id}`">
                            <img :src="cat.image" alt="cat-image" />
                            <span>{{ cat.name }}</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>