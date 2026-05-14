<template>
  <div class="page">

    <!-- HEADER ACTION -->
    <button class="btn" @click="openCreate">
      + Add Product
    </button>
    <button class="btn toggle" @click="isSpecialCustomer = !isSpecialCustomer">
  Special Customer:
  {{ isSpecialCustomer ? "ON (10% OFF)" : "OFF" }}
</button>

    <!-- FORM -->
    <ProductForm
      v-if="showForm"
      :modelValue="selectedProduct"
      @submit="saveProduct"
    />

    <!-- DETAIL VIEW -->
    <ProductDetailView
      v-if="selectedProduct && viewMode === 'detail'"
      :product="selectedProduct"
      @back="closeView"
    />

    <!-- PRODUCT GRID -->
    <div v-else class="grid">

      <div v-for="p in products" :key="p.id" class="card">

        <div class="card-header">
          <h3>{{ p.title }}</h3>
          <span class="badge">{{ p.category }}</span>
        </div>

        <p class="desc">{{ p.description }}</p>

        <div class="price">
          <span class="old">£{{ p.price }}</span>
          <span class="final">£{{ getFinalPrice(p) }}</span>
          <!-- <span class="final">£{{ p.final_price }}</span> -->
        </div>

        <div class="actions">

          <button class="btn view" @click="viewProduct(p)">
            View
          </button>

          <button class="btn edit" @click="editProduct(p)">
            Edit
          </button>

          <button class="btn delete" @click="removeProduct(p.id)">
            Delete
          </button>

        </div>

      </div>

    </div>

  </div>
</template>
<!-- <script setup>
import { ref, onMounted } from "vue"
import ProductForm from "../js/components/ProductForm.vue"

import {
  getProducts,
  createProduct,
  updateProduct,
  deleteProduct
} from "../js/api/productApi"

const products = ref([])
const showForm = ref(false)
const selectedProduct = ref(null)

async function load() {
  const res = await getProducts()
  products.value = res.data
}

onMounted(load)

function openCreate() {
  selectedProduct.value = null
  showForm.value = true
}

function editProduct(product) {
  selectedProduct.value = product
  showForm.value = true
}

async function saveProduct(data) {
  if (data.id) {
    await updateProduct(data.id, data)
  } else {
    await createProduct(data)
  }

  showForm.value = false
  await load()
}

async function removeProduct(id) {
  await deleteProduct(id)
  await load()
}

</script> -->
<script setup>
import { ref, onMounted } from "vue"

import ProductForm from "../js/components/ProductForm.vue"
import ProductDetailView from "../views/ProductDetailView.vue"

import {
  getProducts,
  createProduct,
  updateProduct,
  deleteProduct
} from "../js/api/productApi"

const products = ref([])
const showForm = ref(false)
const selectedProduct = ref(null)
const viewMode = ref(null) // 'detail' or null
const isSpecialCustomer = ref(false)

async function load() {
  const res = await getProducts()
  products.value = res.data
}

onMounted(load)
function getFinalPrice(product) {
  let price = product.final_price ?? product.price

  if (isSpecialCustomer.value) {
    price = price - (price * 0.10)
  }

  return price.toFixed(2)
}

// CREATE
function openCreate() {
  selectedProduct.value = null
  showForm.value = true
}

// EDIT
function editProduct(product) {
  selectedProduct.value = product
  showForm.value = true
}

// VIEW
function viewProduct(product) {
  selectedProduct.value = product
  viewMode.value = "detail"
}

// CLOSE DETAIL
function closeView() {
  selectedProduct.value = null
  viewMode.value = null
}

// SAVE (create/update)
async function saveProduct(data) {
  if (data.id) {
    await updateProduct(data.id, data)
  } else {
    await createProduct(data)
  }

  showForm.value = false
  await load()
}

// DELETE
async function removeProduct(id) {
  await deleteProduct(id)
  await load()
}
</script>