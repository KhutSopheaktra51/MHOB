import { createRouter, createWebHistory } from 'vue-router'

import AdminLayout from '@/layouts/AdminLayout.vue'
import Dashboard from '@/views/Dashboard.vue'
import Category from '@/components/categories/Category.vue'
import NotFound from '@/views/NotFound.vue'
import MenuItems from '@/views/menu-items/MenuItems.vue'
import Tables from '@/views/tables/Tables.vue'
import Orders from '@/views/orders/Orders.vue'

const routes = [
  {
    path: '/',
    component: AdminLayout,
    children: [
      {
        path: '',
        redirect: '/dashboard',
      },
      {
        path: 'dashboard',
        name: 'dashboard',
        component: Dashboard,
      },
      {
        path: 'categories',
        name: 'categories',
        component: Category,
      },
      {
        path: 'menu-items',
        name: 'menu-items',
        component: MenuItems,
      },
      {
        path: 'tables',
        name: 'tables',
        component: Tables,
      },
      {
        path: 'orders',
        name: 'orders',
        component: Orders,
      },
    ],
  },

  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: NotFound,
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
