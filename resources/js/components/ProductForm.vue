<template>
  <div class="overlay">

    <div class="form-card">

      <h2>
        {{ form.id ? "Edit Product" : "Create Product" }}
      </h2>

      <input v-model="form.title" placeholder="Product Title" />
      <textarea v-model="form.description" placeholder="Product Description"></textarea>

      <div class="row">
        <input v-model="form.price" type="number" placeholder="Price (£)" />
        <input v-model="form.category" placeholder="Category" />
      </div>

      <div class="actions">

        <button class="btn save" @click="$emit('submit', form)">
          Save Product
        </button>

        <button class="btn cancel" @click="$emit('submit', null)">
          Cancel
        </button>

      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, watch } from "vue"

const props = defineProps({
  modelValue: Object
})

const form = ref({
  id: null,
  title: "",
  description: "",
  price: "",
  category: ""
})

watch(
  () => props.modelValue,
  (val) => {
    if (val) form.value = { ...val }
    else form.value = { id: null, title: "", description: "", price: "", category: "" }
  },
  { immediate: true }
)
</script>