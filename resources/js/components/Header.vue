<template>
  <header class="header">
    
    <div class="brand">
      <img src="../assets/softvize-logo.png" alt="Softvitz Logo" class="logo" />

      <div class="text">
        <h1>Softvitz</h1>
        <p>Product Inventory Assignment</p>
      </div>
    </div>

  </header>
</template>

<script setup>
</script>

<style scoped>
.header {
  background: white;
  padding: 15px 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  margin-bottom: 20px;
}

.brand {
  display: flex;
  align-items: center;
  gap: 15px;
}

.logo {
  width: 45px;
  height: 45px;
  object-fit: contain;
}

.text h1 {
  margin: 0;
  font-size: 20px;
}

.text p {
  margin: 0;
  font-size: 13px;
  color: #666;
}
</style>