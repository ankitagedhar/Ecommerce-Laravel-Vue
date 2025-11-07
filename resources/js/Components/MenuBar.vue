<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3'
const categories = ref([]);

async function Category() {
    let response = await axios.get('/api/categories');
    categories.value = response.data[0];
}

function logout() {
    axios.post('/api/auth/logout')
        .then(res => {
            router.visit('/login')
            sessionStorage.removeItem('is_auth');
        })
}

function isLoggedIn() {
    return sessionStorage.getItem('is_auth');
}

console.log(isLoggedIn());

onMounted(async () => {
    await Category();
})
</script>
<template>
    <header class="w-full">
        <div class="bg-black">
            <div class="bottom_header dark_skin main_menu_uppercase">
                <div class="container">
                    <div class="row align-items-center p-2">
                        <div class="col-md-4">
                            <Link class="navbar-brand" href="/">
                                <img class="logo_dark w-[100px] h-auto" width="100px" alt="logo" src="/public/user/assets/images/dream_design_logo.png" />
                            </Link>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                <ul class="contact_detail text-lg-start text-center">
                                    <li class="text-white"><i class="ti-mobile"></i><span>444-444-4444</span></li>
                                    <li class="text-white"><i class="ti-email"></i><span>test@gmail.com</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-md-end text-center">
                                <ul class="header_list">
                                    <li>
                                        <Link href="/policy?type=about" class="text-white">About</Link>
                                    </li>

                                    <li v-if="isLoggedIn()" >
                                        <Link href="/profile" class="text-white"> <i class="linearicons-user"></i> Account</Link>
                                    </li>
                                    <li v-if="isLoggedIn()">
                                        <Link class="btn btn-danger btn-sm" @click="logout">
                                        Logout</Link>
                                    </li>
                                    <li v-else>
                                        <Link class="btn btn-danger btn-sm" href="/login">Login</Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </div>

        <div class="bottom_header dark_skin main_menu_uppercase">
            <div class="container">
                <nav class="navbar navbar-expand-lg">
                    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        type="button" aria-expanded="false">
                        <span class="ion-android-menu"></span>
                    </button>
                    <div class="navbar-collapse justify-content-end collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav">
                            <li>
                                <Link class="nav-link nav_item" href="/">Home</Link>
                            </li>
                            <li class="dropdown">
                                <Link class="dropdown-toggle nav-link" data-bs-toggle="dropdown" href="#">Products
                                </Link>
                                <div class="dropdown-menu">
                                    <ul id="CategoryItem">
                                        <li v-for="cat in categories" :key="cat.id">
                                            <Link class="dropdown-item nav-link nav_item"
                                                :href="`/product-by-category?id=${cat.id}`">{{ cat.name }}
                                            </Link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <Link href="/wish-list" class="nav-link nav_item">
                                Wishlist</Link>
                            </li>
                            <li>
                                <Link href="/cart-list" class="nav-link nav_item"> Cart
                                </Link>
                            </li>
                            <li>
                                <Link class="nav-link search_trigger" href="javascript:void(0);"><i
                                    class="linearicons-magnifier"></i> Search</Link>
                                <div class="search_wrap">
                                    <span class="close-search"><i class="ion-ios-close-empty"></i></span>
                                    <form>
                                        <input class="form-control" id="search_input" type="text" placeholder="Search">
                                        <button class="search_icon" type="submit"><i
                                                class="ion-ios-search-strong"></i></button>
                                    </form>
                                </div>
                                <div class="search_overlay"></div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>
</template>

<style scoped></style>