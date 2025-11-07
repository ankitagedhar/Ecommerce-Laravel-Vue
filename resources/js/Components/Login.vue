<script setup>
import { router } from '@inertiajs/vue3'
import axios from 'axios'
import { preloader_hide, preloader_show } from '../config';

async function Login() {
    let email = document.getElementById('email').value

  if (email.length === 0) {
    alert("Email Required!")
    return
  }

  try {
    preloader_show()

    let res = await axios.post("/api/auth/login", { email })

    if (res.data.success === true) {
      console.log('success')
      sessionStorage.setItem('email', email)
      router.visit('/otp-check')
    } else {
    alert("Something Went Wrong")
    }
    } catch (err) {
        console.error("Login error:", err)
        alert("Login failed: " + (err.response?.data?.message || "Server error"))
    } finally {
        preloader_hide()
    }

}
</script>

<template>
    <div class="login_register_wrap section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-md-10">
                    <div class="login_wrap">
                        <div class="padding_eight_all bg-white">
                            <div class="heading_s1">
                                <h3>Login</h3>
                            </div>
                            <div class="form-group mb-3">
                                <input class="form-control" id="email" name="email" type="text" required=""
                                    placeholder="Your Email">
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-fill-out btn-block" name="login" type="submit"
                                    v-on:click="Login">Next</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>

<style scoped></style>