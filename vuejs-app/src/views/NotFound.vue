<template>
  <div class="not-found">
    <h1>404</h1>
    <p>Page not found.</p>

    <RouterLink to="/dashboard"> Back to Dashboard </RouterLink>
  </div>
</template>

<style scoped>
.not-found {
  padding: 80px 30px;
  text-align: center;
}

.not-found h1 {
  margin: 0;
  color: #16a34a;
  font-size: 80px;
}

.not-found a {
  color: #16a34a;
}
</style>
