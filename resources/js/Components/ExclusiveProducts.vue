<script setup>
import { ref, onMounted } from 'vue';
import ExclusiveProductItems from './ExclusiveProductItems.vue';

const popularItems = ref([]);
const newItems = ref([]);
const topItems = ref([]);
const specialItems = ref([]);
const trendingItems = ref([]);

async function Popular() {
    let response = await axios.get('/api/products/?remark=popular');
    popularItems.value = response.data[0];
}


async function New() {
    let response = await axios.get('/api/products/?remark=new');
    newItems.value = response.data[0];
}


async function Top() {
    let response = await axios.get('/api/products/?remark=top');
    topItems.value = response.data[0];
}



async function Special() {
    let response = await axios.get('/api/products/?remark=special');
    specialItems.value = response.data[0];
}


async function Trending() {
    let response = await axios.get('/api/products/?remark=trending');
    trendingItems.value = response.data[0];
}

onMounted(async () => {
    await Popular();
    await New();
    await Top();
    await Special();
    await Trending();
})

</script>
<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="heading_s1 text-center">
                    <h2>The Latest Trends</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="tab-style1">
                    <ul class="nav nav-tabs justify-content-center" role="tablist">
                        <li class="nav-item">
                            <Link id="arrival-tab" class="nav-link active" data-bs-toggle="tab" href="#Popular"
                                role="tab" aria-selected="true" aria-controls="arrival">Popular</Link>
                        </li>
                        <li class="nav-item">
                            <Link class="nav-link" id="sellers-tab" href="#New" data-bs-toggle="tab" role="tab"
                                aria-selected="false" aria-controls="sellers">New</Link>
                        </li>
                        <li class="nav-item">
                            <Link class="nav-link" data-bs-toggle="tab" id="featured-tab" href="#Top" role="tab"
                                aria-selected="false" aria-controls="featured">Top</Link>
                        </li>
                        <li class="nav-item">
                            <Link class="nav-link" data-bs-toggle="tab" id="special-tab" href="#Special" role="tab"
                                aria-selected="false" aria-controls="special">Special</Link>
                        </li>
                        <li class="nav-item">
                            <Link class="nav-link" data-bs-toggle="tab" id="special-tab" href="#Trending" role="tab"
                                aria-selected="false" aria-controls="special">Trending</Link>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" role="tabpanel" id="Popular" aria-labelledby="arrival-tab">
                        <div id="PopularItem" class="row shop_container">
                            <ExclusiveProductItems :items="popularItems" />
                        </div>
                    </div>
                    <div class="tab-pane fade" id="New" role="tabpanel" aria-labelledby="sellers-tab">
                        <div class="row shop_container" id="NewItem">
                            <ExclusiveProductItems :items="newItems" />
                        </div>
                    </div>
                    <div class="tab-pane fade" id="Top" role="tabpanel" aria-labelledby="featured-tab">
                        <div class="row shop_container" id="TopItem">
                            <ExclusiveProductItems :items="topItems" />
                        </div>
                    </div>
                    <div class="tab-pane fade" id="Special" role="tabpanel" aria-labelledby="special-tab">
                        <div class="row shop_container" id="SpecialItem">
                            <ExclusiveProductItems :items="specialItems" />
                        </div>
                    </div>
                    <div class="tab-pane fade" id="Trending" role="tabpanel" aria-labelledby="special-tab">
                        <div class="row shop_container" id="TrendingItem">
                            <ExclusiveProductItems :items="trendingItems" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>