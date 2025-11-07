<script setup>
import { defineProps, defineEmits } from 'vue';

defineProps({
    items: {
        type: Array,
        required: true
    },
    showModal: {
        type: Boolean,
        required: true,
        default: false
    }
});

const emit = defineEmits('closeModal');

function closeModal() {
    emit('closeModal');
}
</script>

<template>
    <div v-if="showModal" id="paymentMethodModal" class="modal fade show" style="display: block;">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Pay Now</h1>
                    <button type="button" data-bs-dismiss="modal" class="btn-close" aria-label="Close"
                        @click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <p>Total: {{ items.total.toFixed(2) }}</p>
                    <p>VAT: {{ items.vat.toFixed(2) }}</p>
                    <p>Payable: {{ items.payable.toFixed(2) }}</p>
                    <a class="btn btn-danger btn-sm" :href="items.payment_url" >Pay with Stripe</a>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>