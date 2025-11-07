                    
<script setup>
import { ref, onMounted } from 'vue';
import { preloader_hide, preloader_show } from '../config';

const wishlists = ref([]);

async function WishList() {
    let response = await axios.get(`/api/wishlists`);
    wishlists.value = response.data[0];
}

async function RemoveWishList(id) {
    preloader_show();
    let response = await axios.delete("/api/wishlists/" + id);
    preloader_hide();
    if (response.status === 200) {
        await WishList();
    } else {
        alert("Request Fail")
    }
}
onMounted(async () => {
    await WishList();
    console.log(wishlists.value);
})
</script>
<template>
    <div class="breadcrumb_section page-title-mini">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-title">
                        <h1>Wish List</h1>
                    </div>
                </div>
                <div class="col-md-6">
                    <ol class="breadcrumb justify-content-md-end">
                        <li class="breadcrumb-item">
                            <Link href="/">Home</Link>
                        </li>
                        <li class="breadcrumb-item">
                            <Link href="#">Current Page</Link>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <div class="container my-5">
            <div class="row" id="byList">

                <div class="col-lg-3 col-md-4 col-6" v-for="(wishlistItem, index) in wishlists" :key="index">
                    <div class="product">
                        <div class="product_img">
                            <a href="#">
                                <img alt="product_img9" :src="wishlistItem['product']['image']">
                            </a>
                            <div class="product_action_box">
                                <ul class="list_none pr_action_btn">
                                    <li>
                                        <Link class="popup-ajax" :href="`/product-overviews?id=${wishlistItem['product']['product_overview']['id']}`"
                                            >
                                        <i class="icon-magnifier-add"></i></Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="product_info">
                            <h6 class="product_title">
                                <Link :href="`/product-overviews?id=${wishlistItem['product']['product_overview']['id']}`">
                                {{ wishlistItem['product']['title'] }}
                                </Link>
                            </h6>
                            <div class="product_price">
                                <span class="price">$ {{ wishlistItem['product']['price'] }}</span>
                            </div>
                            <div class="rating_wrap">
                                <div class="rating">
                                    <div class="product_rate" :style="{ width: `${wishlistItem['product']['star']}%` }"></div>
                                </div>
                            </div>
                            <button class="btn remove btn-sm my-2 btn-danger"
                                v-on:click="RemoveWishList(wishlistItem['product']['id'])">Remove</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped></style>