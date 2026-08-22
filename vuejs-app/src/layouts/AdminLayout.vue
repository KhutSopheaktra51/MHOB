<script setup>
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <div class="admin-layout">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-icon">M</div>

        <div>
          <strong>MHOB</strong>
          <span>Restaurant</span>
        </div>
      </div>

      <nav>
        <RouterLink to="/dashboard">
          <span></span>
          Dashboard
        </RouterLink>

        <RouterLink to="/categories">
          <span></span>
          Categories
        </RouterLink>

        <RouterLink to="/menu-items">
          <span></span>
          Menu Items
        </RouterLink>

        <RouterLink to="/tables">
          <span></span>
          Tables
        </RouterLink>

        <RouterLink to="/orders">
          <span></span>
          Orders
        </RouterLink>
      </nav>
    </aside>

    <div class="main">
      <header class="navbar">
        <div>MHOB Restaurant Management</div>

        <div class="admin">Admin</div>
      </header>

      <div class="content">
        <RouterView />
      </div>
    </div>
  </div>
</template>

<style scoped>
.admin-layout {
  min-height: 100vh;
  display: flex;
  background: #f4f6f9;
}

.sidebar {
  position: fixed;
  width: 240px;
  height: 100vh;
  padding: 22px 14px;
  color: white;
  background: #18212f;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0 8px 25px;
}

.brand-icon {
  width: 38px;
  height: 38px;
  display: grid;
  place-items: center;
  border-radius: 8px;
  background: #16a34a;
  font-weight: bold;
}

.brand strong,
.brand span {
  display: block;
}

.brand span {
  margin-top: 2px;
  color: #9ca3af;
  font-size: 12px;
}

nav {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

nav a,
.disabled-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px 12px;
  color: #d1d5db;
  border-radius: 7px;
  text-decoration: none;
}

nav a:hover {
  color: white;
  background: #253244;
}

nav a.router-link-active {
  color: white;
  background: #16a34a;
}

.disabled-link {
  cursor: not-allowed;
  opacity: 0.4;
}

.main {
  width: calc(100% - 240px);
  min-height: 100vh;
  margin-left: 240px;
}

.navbar {
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 28px;
  border-bottom: 1px solid #e5e7eb;
  background: white;
}

.admin {
  padding: 7px 12px;
  color: #166534;
  background: #dcfce7;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 600;
}

.content {
  min-height: calc(100vh - 64px);
}

@media (max-width: 700px) {
  .sidebar {
    width: 70px;
  }

  .brand > div:last-child,
  nav a:not(.router-link-active) {
    font-size: 0;
  }

  .main {
    width: calc(100% - 70px);
    margin-left: 70px;
  }
}
</style>
