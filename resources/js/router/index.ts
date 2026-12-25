import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginView.vue'),
    },
    {
      path: '/signup',
      name: 'signup',
      component: () => import('@/views/SignupView.vue'),
    },
    {
      path: '/forgot-password',
      name: 'forgot-password',
      component: () => import('@/views/ForgotPasswordView.vue'),
    },
    {
      path: '/reset-password',
      name: 'reset-password',
      component: () => import('@/views/ResetPasswordView.vue'),
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('@/views/DashboardView.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/admin-dashboard',
      name: 'admin-dashboard',
      component: () => import('@/views/AdminDashboardView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/schedule',
      name: 'admin-schedule',
      component: () => import('@/views/admin/AdminScheduleView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/schedule/:id/edit',
      name: 'admin-schedule-edit',
      component: () => import('@/views/admin/AdminEditOccurrenceView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/livestream',
      name: 'admin-livestream',
      component: () => import('@/views/admin/AdminLivestreamView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/sermons',
      name: 'admin-sermons',
      component: () => import('@/views/admin/AdminSermonsView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/blog',
      name: 'admin-blog',
      component: () => import('@/views/admin/AdminBlogView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/visitors',
      name: 'admin-visitors',
      component: () => import('@/views/admin/AdminVisitorsView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin-dashboard/settings',
      name: 'admin-settings',
      component: () => import('@/views/admin/AdminSettingsView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
  ],
})

router.beforeEach(async to => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth) {
    if (!auth.token) {
      return { name: 'login' }
    }
    if (!auth.user) {
      await auth.fetchUser()
    }
    if (!auth.user) {
      return { name: 'login' }
    }
    if (to.meta.requiresAdmin && !auth.user.is_admin) {
      return { name: 'dashboard' }
    }
  }
})

export default router
