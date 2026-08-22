<template>
  <main class="page">
    <div class="heading">
      <h1>Menu Items</h1>
      <p>Manage food and beverage items available in your restaurant.</p>
    </div>

    <div class="empty-card">
      <div class="icon">📋</div>
      <h2>Menu Items</h2>
      <p>Menu Item management will be implemented after Category CRUD.</p>
    </div>
  </main>
</template>

<style scoped>
.page {
  padding: 35px;
}

.heading h1 {
  margin: 0 0 6px;
  color: #18212f;
}

.heading p {
  margin: 0;
  color: #718096;
}

.empty-card {
  margin-top: 28px;
  padding: 70px 30px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  background: white;
  text-align: center;
}

.icon {
  font-size: 45px;
}

.empty-card h2 {
  color: #1f2937;
}

.empty-card p {
  color: #718096;
}
</style>
