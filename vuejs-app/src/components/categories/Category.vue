<script setup>
import { onMounted, reactive, ref } from 'vue'

import {
  apiGetCategories,
  apiCreateCategory,
  apiUpdateCategory,
  apiDeleteCategory,
} from '@/functions/api/category'

const categories = ref([])
const loading = ref(false)
const saving = ref(false)
const editingId = ref(null)
const errors = ref({})

const form = reactive({
  name: '',
  description: '',
})

const fetchCategories = async () => {
  loading.value = true

  try {
    const response = await apiGetCategories()

    categories.value = response.data.data
  } catch (error) {
    console.error('Failed to load categories:', error)
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  form.name = ''
  form.description = ''
  editingId.value = null
  errors.value = {}
}

const saveCategory = async () => {
  errors.value = {}
  saving.value = true

  const data = {
    name: form.name,
    description: form.description || null,
  }

  try {
    if (editingId.value !== null) {
      await apiUpdateCategory(editingId.value, data)
    } else {
      await apiCreateCategory(data)
    }

    resetForm()
    await fetchCategories()
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    } else {
      console.error('Failed to save category:', error)
    }
  } finally {
    saving.value = false
  }
}

const editCategory = (category) => {
  editingId.value = category.id

  form.name = category.name
  form.description = category.description ?? ''

  errors.value = {}
}

const deleteCategory = async (category) => {
  const confirmed = window.confirm(`Are you sure you want to delete "${category.name}"?`)

  if (!confirmed) {
    return
  }

  try {
    await apiDeleteCategory(category.id)

    if (editingId.value === category.id) {
      resetForm()
    }

    await fetchCategories()
  } catch (error) {
    console.error('Failed to delete category:', error)
  }
}

onMounted(fetchCategories)
</script>

<template>
  <main class="category-page">
    <div class="page-header">
      <div>
        <h1>Categories</h1>
        <p>Manage food categories for your restaurant menu.</p>
      </div>

      <div class="category-count">{{ categories.length }} Categories</div>
    </div>

    <div class="layout">
      <!-- Form -->
      <section class="card form-card">
        <div class="card-header">
          <h2>
            {{ editingId ? 'Edit Category' : 'Add Category' }}
          </h2>

          <p>
            {{ editingId ? 'Update category information.' : 'Create a new menu category.' }}
          </p>
        </div>

        <form @submit.prevent="saveCategory">
          <div class="form-group">
            <label for="name">
              Category Name
              <span class="required">*</span>
            </label>

            <input
              id="name"
              v-model="form.name"
              type="text"
              placeholder="e.g. Drinks"
              :class="{ invalid: errors.name }"
            />

            <p v-if="errors.name" class="error">
              {{ errors.name[0] }}
            </p>
          </div>

          <div class="form-group">
            <label for="description"> Description </label>

            <textarea
              id="description"
              v-model="form.description"
              placeholder="Enter a short description..."
              :class="{ invalid: errors.description }"
            ></textarea>

            <p v-if="errors.description" class="error">
              {{ errors.description[0] }}
            </p>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" :disabled="saving">
              {{ saving ? 'Saving...' : editingId ? 'Update Category' : 'Add Category' }}
            </button>

            <button v-if="editingId" class="btn btn-secondary" type="button" @click="resetForm">
              Cancel
            </button>
          </div>
        </form>
      </section>

      <!-- List -->
      <section class="card list-card">
        <div class="card-header">
          <h2>Category List</h2>
          <p>All menu categories currently available.</p>
        </div>

        <div v-if="loading" class="state">Loading categories...</div>

        <div v-else-if="categories.length === 0" class="empty-state">
          <div class="empty-icon">🍽️</div>

          <h3>No categories yet</h3>

          <p>Create your first category using the form.</p>
        </div>

        <div v-else class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th class="actions-heading">Actions</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="category in categories" :key="category.id">
                <td class="id">#{{ category.id }}</td>

                <td>
                  <strong>{{ category.name }}</strong>
                </td>

                <td class="description">
                  {{ category.description || 'No description' }}
                </td>

                <td>
                  <div class="action-buttons">
                    <button class="btn btn-edit" type="button" @click="editCategory(category)">
                      Edit
                    </button>

                    <button class="btn btn-delete" type="button" @click="deleteCategory(category)">
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>
</template>
<style scoped>
.category-page {
  width: 100%;
  max-width: 1250px;
  margin: 0 auto;
  padding: 40px 24px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 28px;
}

.page-header h1 {
  margin: 0 0 6px;
  font-size: 30px;
  color: #18212f;
}

.page-header p,
.card-header p {
  margin: 0;
  color: #718096;
}

.category-count {
  padding: 9px 14px;
  color: #166534;
  background: #dcfce7;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 600;
}

.layout {
  display: grid;
  grid-template-columns: 360px minmax(0, 1fr);
  gap: 24px;
  align-items: start;
}

.card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.form-card {
  padding: 24px;
}

.card-header {
  margin-bottom: 22px;
}

.card-header h2 {
  margin: 0 0 5px;
  font-size: 19px;
  color: #1f2937;
}

.card-header p {
  font-size: 14px;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 7px;
  color: #374151;
  font-size: 14px;
  font-weight: 600;
}

.required {
  color: #dc2626;
}

input,
textarea {
  width: 100%;
  padding: 11px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: #fff;
  outline: none;
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
}

textarea {
  min-height: 110px;
  resize: vertical;
}

input:focus,
textarea:focus {
  border-color: #16a34a;
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
}

input.invalid,
textarea.invalid {
  border-color: #dc2626;
}

.error {
  margin: 6px 0 0;
  color: #dc2626;
  font-size: 13px;
}

.form-actions,
.action-buttons {
  display: flex;
  gap: 8px;
}

.btn {
  border: 0;
  border-radius: 6px;
  padding: 9px 14px;
  font-weight: 600;
  cursor: pointer;
  transition:
    background 0.2s,
    opacity 0.2s;
}

.btn:disabled {
  cursor: not-allowed;
  opacity: 0.6;
}

.btn-primary {
  color: white;
  background: #16a34a;
}

.btn-primary:hover:not(:disabled) {
  background: #15803d;
}

.btn-secondary {
  color: #374151;
  background: #e5e7eb;
}

.list-card {
  overflow: hidden;
}

.list-card > .card-header {
  padding: 24px 24px 0;
}

.table-wrapper {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 15px 18px;
  border-top: 1px solid #e5e7eb;
  text-align: left;
}

th {
  color: #6b7280;
  background: #f9fafb;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
}

td {
  color: #374151;
  font-size: 14px;
}

.id {
  width: 70px;
  color: #9ca3af;
}

.description {
  color: #6b7280;
}

.actions-heading {
  width: 160px;
}

.btn-edit {
  color: #1d4ed8;
  background: #dbeafe;
}

.btn-edit:hover {
  background: #bfdbfe;
}

.btn-delete {
  color: #b91c1c;
  background: #fee2e2;
}

.btn-delete:hover {
  background: #fecaca;
}

.state,
.empty-state {
  padding: 60px 20px;
  color: #6b7280;
  text-align: center;
}

.empty-icon {
  margin-bottom: 10px;
  font-size: 38px;
}

.empty-state h3 {
  margin: 0 0 5px;
  color: #374151;
}

.empty-state p {
  margin: 0;
}

@media (max-width: 850px) {
  .layout {
    grid-template-columns: 1fr;
  }

  .page-header {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
