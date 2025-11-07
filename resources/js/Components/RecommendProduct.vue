<script setup>
import axios from 'axios';
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const recommendations = ref([]);
const showScore = false; // set to true for debugging

const page = usePage(); // if using Inertia and product is passed via props
// assume product id comes from page.props.product.id or route param
let productId = page.props?.product?.id || null;

if (!productId) {
  // fallback: try extracting from URL
  const match = window.location.pathname.match(/\/products\/(\d+)/);
  if (match) productId = match[1];
}

function assetUrl(path) {
  if (!path) return '';
  // adjust depending how you serve images (storage link, absolute URL, etc.)
  if (path.startsWith('http')) return path;
  return `/storage/${path.replace(/^\/storage\//,'')}`; // adjust if you have 'products/...'
}

async function fetchRecommendations() {
  if (!productId) return;
  try {
    const res = await axios.get(`/api/products/${productId}/recommendations?limit=5`);
    recommendations.value = res.data.data;
  } catch (err) {
    console.error('Failed to load recommendations', err);
  }
}

onMounted(() => {
  fetchRecommendations();
});
</script>

<template>
  <div class="product-page">
    <!-- your existing product display here -->
    <div v-if="recommendations.length" class="recommendations mt-6">
      <h3>Recommended for you</h3>
      <div class="recommendation-list">
        <div v-for="rec in recommendations" :key="rec.id" class="rec-card">
          <img :src="assetUrl(rec.image)" alt="" style="width:120px;height:80px;object-fit:cover;">
          <div>
            <h4>{{ rec.title }}</h4>
            <p>Price: {{ rec.price }}</p>
            <p v-if="showScore">Score: {{ rec.score.toFixed(3) }}</p>
            <inertia-link :href="`/products/${rec.id}`" class="btn btn-sm">View</inertia-link>
          </div>
        </div>
      </div>
    </div>
    <div v-else class="mt-6">
      <p>No recommendations available yet.</p>
    </div>
  </div>
</template>

<style scoped>
.recommendation-list {
  display:flex;
  gap:12px;
}
.rec-card {
  border:1px solid #eee;
  padding:8px;
  width:220px;
}
</style>