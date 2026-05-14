<template>
  <div class="detail">
    <button class="back" @click="$emit('back')">
      ← Back
    </button>

    <h1>{{ product.title }}</h1>
    <p>{{ product.description }}</p>

    <div class="box">
      <p>Original: £{{ product.price }}</p>
      <p>Final: £{{ product.final_price }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  product: Object
})
</script>
