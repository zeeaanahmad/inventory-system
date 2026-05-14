<template>
  <div class="page">

    <Header />

    <ProductListView
      v-if="!selectedProduct"
      :products="products"
      @view="openProduct"
    />

    <ProductDetailView
      v-else
      :product="selectedProduct"
      @back="selectedProduct = null"
    />

  </div>
</template>

<script setup>
import { onMounted, ref } from "vue"
import Header from "./Header.vue"
import ProductListView from "../../views/ProductListView.vue"
import ProductDetailView from "../../views/ProductDetailView.vue"
import { getProducts } from "../api/productApi"

const products = ref([])
const selectedProduct = ref(null)

onMounted(async () => {
  const res = await getProducts()
  products.value = res.data
})

function openProduct(product) {
  selectedProduct.value = product
}
</script>