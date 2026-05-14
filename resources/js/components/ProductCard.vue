<template>
  <div class="card">

    <div class="card-header">
      <h3>{{ product.title }}</h3>
      <span class="badge">{{ product.category }}</span>
    </div>

    <p>{{ product.description }}</p>

    <p>
      <strong>£{{ product.final_price }}</strong>
      <span class="old">£{{ product.price }}</span>
    </p>

    <div class="actions">

      <button class="btn edit" @click="$emit('edit', product)">
        Edit
      </button>

      <button class="btn delete" @click="$emit('delete', product.id)">
        Delete
      </button>

    </div>

  </div>
</template>

<script setup>
defineProps({
  product: Object
})

defineEmits(['edit', 'delete'])
</script>

<style scoped>
.card {
  background: white;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.card-header {
  display: flex;
  justify-content: space-between;
}

.badge {
  background: #eef2ff;
  padding: 3px 8px;
  border-radius: 10px;
  font-size: 12px;
}

.old {
  text-decoration: line-through;
  margin-left: 8px;
  color: #999;
}

.actions {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.btn {
  padding: 6px 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.edit {
  background: #4f46e5;
  color: white;
}

.delete {
  background: #dc2626;
  color: white;
}
</style>