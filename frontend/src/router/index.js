import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import AppLayout from '../layouts/AppLayout.vue';
import LoginPage from '../pages/LoginPage.vue';
import RegisterPage from '../pages/RegisterPage.vue';
import DashboardPage from '../pages/DashboardPage.vue';
import IssuesPage from '../pages/IssuesPage.vue';
import ProjectsPage from '../pages/ProjectsPage.vue';
import TeamPage from '../pages/TeamPage.vue';
import ReportsPage from '../pages/ReportsPage.vue';
import SettingsPage from '../pages/SettingsPage.vue';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: LoginPage },
    { path: '/register', name: 'register', component: RegisterPage },
    {
      path: '/',
      component: AppLayout,
      meta: { requiresAuth: true },
      children: [
        { path: '', redirect: '/dashboard' },
        { path: 'dashboard', name: 'dashboard', component: DashboardPage },
        { path: 'tasks', name: 'tasks', component: IssuesPage },
        { path: 'projects', name: 'projects', component: ProjectsPage },
        { path: 'team', name: 'team', component: TeamPage },
        { path: 'reports', name: 'reports', component: ReportsPage },
        { path: 'settings', name: 'settings', component: SettingsPage },
      ],
    },
  ],
});

router.beforeEach((to) => {
  const authStore = useAuthStore();
  if (to.meta.requiresAuth && !authStore.isAuthenticated) return '/login';
  if ((to.path === '/login' || to.path === '/register') && authStore.isAuthenticated) return '/dashboard';
  return true;
});

export default router;
