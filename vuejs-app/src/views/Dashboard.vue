<template>
  <main class="dashboard">
    <div class="heading">
      <h1>Dashboard</h1>
      <p>Welcome to MHOB Restaurant Management System.</p>
    </div>

    <div class="cards">
      <div class="stat-card green">
        <div>
          <span>Categories</span>
          <strong>Manage</strong>
        </div>

        <div class="icon">🍽️</div>
      </div>

      <div class="stat-card blue">
        <div>
          <span>Menu Items</span>
          <strong>Coming Soon</strong>
        </div>

        <div class="icon">📋</div>
      </div>

      <div class="stat-card orange">
        <div>
          <span>Tables</span>
          <strong>Coming Soon</strong>
        </div>

        <div class="icon">🪑</div>
      </div>

      <div class="stat-card purple">
        <div>
          <span>Orders</span>
          <strong>Coming Soon</strong>
        </div>

        <div class="icon">🧾</div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.dashboard {
  padding: 35px;
}

.heading {
  margin-bottom: 28px;
}

.heading h1 {
  margin: 0 0 6px;
  color: #18212f;
}

.heading p {
  margin: 0;
  color: #718096;
}

.cards {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 20px;
}

.stat-card {
  display: flex;
  justify-content: space-between;
  min-height: 120px;
  padding: 22px;
  color: white;
  border-radius: 10px;
}

.stat-card span,
.stat-card strong {
  display: block;
}

.stat-card span {
  margin-bottom: 14px;
  font-size: 14px;
  opacity: 0.9;
}

.stat-card strong {
  font-size: 18px;
}

.icon {
  font-size: 32px;
}

.green {
  background: #16a34a;
}

.blue {
  background: #2563eb;
}

.orange {
  background: #ea580c;
}

.purple {
  background: #7c3aed;
}

@media (max-width: 1000px) {
  .cards {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .cards {
    grid-template-columns: 1fr;
  }
}
</style>