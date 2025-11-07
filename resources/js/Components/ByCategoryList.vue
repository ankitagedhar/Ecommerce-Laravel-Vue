<script setup>
import { ref, onMounted } from 'vue';

const categorylistItem = ref([]);
const CategoryTitle = ref('');

async function ByCategroy() {
    let query = new URLSearchParams(window.location.search);
    let id = query.get('id');

    let response = await axios.get(`/api/products/?category_id=${id}`);
    categorylistItem.value = response.data[0];
}

onMounted(async () => {
    await ByCategroy();
    CategoryTitle.value = categorylistItem.value[0].category.name;
})
</script>


<template>
    <!-- START SECTION BREADCRUMB -->
    <div class="breadcrumb_section page-title-mini">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-title">
                        <h1>Category: <span id="CategoryTitle">{{ CategoryTitle }}</span></h1>
                    </div>
                </div>
                <div class="col-md-6">
                    <ol class="breadcrumb justify-content-md-end">
                        <li class="breadcrumb-item">
                            <Link href="">Home</Link>
                        </li>
                        <li class="breadcrumb-item">
                            <Link href="#">Current Page</Link>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTAINER-->

    <div class="mt-5">
        <div class="container my-5">
            <div class="row" id="byCategoryList">

                <div class="col-lg-3 col-md-4 col-6" v-for="(item, index) in categorylistItem" :key="index">
                    <div class="product">
                        <div class="product_img">
                            <a href="#">
                                <img :src="item.image" alt="product_img9">
                            </a>
                            <div class="product_action_box">
                                <ul class="list_none pr_action_btn">

                                    <li>
                                        <Link v-if="item.product_overview && item.product_overview.id != null"
                                            :href="`/product-overviews?id=${item.product_overview.id}`" class="popup-ajax">
                                        <i class="icon-magnifier-add"></i></Link>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="product_info">
                            <h6 class="product_title">
                                <Link v-if="item.product_overview && item.product_overview.id != null"
                                    :href="`/product-overviews?id=${item.product_overview.id}`">{{ item.title }}
                                </Link>
                            </h6>
                            <div class="product_price">
                                <span class="price">$ {{ item.price }}</span>
                            </div>
                            <div class="rating_wrap">
                                <div class="rating">
                                    <div class="product_rate" :style="{ width: `${item.star}%` }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped></style>