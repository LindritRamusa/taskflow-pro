<template>
  <div class="flex h-screen flex-col overflow-hidden bg-background text-text">
    <header class="flex h-14 shrink-0 items-center justify-between border-b border-border bg-surface px-4">
      <div class="flex items-center space-x-6">
        <div class="flex items-center space-x-2 font-bold text-text-strong">
          <div class="flex h-8 w-8 items-center justify-center rounded bg-primary text-[#1D2125]">
            <CheckSquareIcon class="h-5 w-5" />
          </div>
          <span class="text-xl tracking-tight">TaskFlow</span>
        </div>
        
        <nav class="hidden items-center space-x-1 md:flex">
          <RouterLink class="rounded px-3 py-1.5 text-sm font-medium text-text-subtle hover:bg-surface-raised hover:text-text-strong" to="/dashboard">Your work</RouterLink>
          <RouterLink class="rounded px-3 py-1.5 text-sm font-medium text-text-subtle hover:bg-surface-raised hover:text-text-strong" to="/projects">Projects</RouterLink>
          <RouterLink class="rounded px-3 py-1.5 text-sm font-medium text-text-subtle hover:bg-surface-raised hover:text-text-strong" to="/tasks">Filters</RouterLink>
          <RouterLink class="rounded px-3 py-1.5 text-sm font-medium text-text-subtle hover:bg-surface-raised hover:text-text-strong" to="/team">People</RouterLink>
          
          <RouterLink to="/tasks?create=1">
            <Button variant="primary" class="ml-4">Create</Button>
          </RouterLink>
        </nav>
      </div>

      <div class="relative flex items-center space-x-4">
        <div class="relative">
          <SearchIcon class="absolute left-2.5 top-2 h-4 w-4 text-text-subtle" />
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search"
            class="h-8 w-48 rounded border border-border bg-background pl-8 pr-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
            @focus="showSearchMenu = true"
            @keydown.enter.prevent="handlePressSearchEnter"
          />
          <div v-if="showSearchMenu && filteredSearchItems.length > 0" class="absolute right-0 top-10 z-30 w-64 rounded border border-border bg-surface p-2 shadow-jira-overlay">
            <button
              v-for="item in filteredSearchItems"
              :key="item.path"
              class="flex w-full items-center justify-between rounded px-2 py-2 text-left text-sm text-text-strong hover:bg-surface-raised"
              @mousedown.prevent="handlePressSearchItem(item.path)"
            >
              <span>{{ item.label }}</span>
              <span class="text-xs text-text-subtle">{{ item.hint }}</span>
            </button>
          </div>
        </div>
        <button class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-surface-raised text-text-subtle" @click="handlePressToggleNotifications">
          <BellIcon class="h-5 w-5" />
        </button>
        <button class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-surface-raised text-text-subtle" @click="showHelpPanel = !showHelpPanel">
          <HelpCircleIcon class="h-5 w-5" />
        </button>
        <button class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-surface-raised text-text-subtle" @click="handlePressLogout">
          <LogOutIcon class="h-5 w-5" />
        </button>
        <button class="rounded-full" @click="showUserMenu = !showUserMenu">
          <Avatar size="sm" :initials="userInitials" class="cursor-pointer" />
        </button>
        <div v-if="showNotifications" class="absolute right-0 top-12 z-30 w-80 rounded border border-border bg-surface p-3 shadow-jira-overlay">
          <p class="mb-2 text-sm font-semibold text-text-strong">Notifications</p>
          <p v-if="isNotificationsLoading" class="text-sm text-text-subtle">Loading...</p>
          <div v-else class="space-y-2">
            <p v-for="item in notifications" :key="item.id" class="rounded bg-surface-raised px-2 py-2 text-sm text-text-strong">
              {{ item.text }}
            </p>
            <p v-if="notifications.length === 0" class="text-sm text-text-subtle">No new notifications.</p>
          </div>
        </div>
        <div v-if="showHelpPanel" class="absolute right-0 top-12 z-30 w-80 rounded border border-border bg-surface p-3 shadow-jira-overlay">
          <p class="mb-2 text-sm font-semibold text-text-strong">Help</p>
          <ul class="space-y-1 text-sm text-text-subtle">
            <li>Use Search to jump between modules quickly.</li>
            <li>Create work items from the top "Create" button.</li>
            <li>Managers/admins can manage teams in People.</li>
            <li>Employees have read-only team visibility.</li>
          </ul>
        </div>
        <div v-if="showUserMenu" class="absolute right-0 top-12 z-30 w-56 rounded border border-border bg-surface p-2 shadow-jira-overlay">
          <p class="px-2 py-1 text-sm font-semibold text-text-strong">{{ authStore.user?.name || 'User' }}</p>
          <p class="px-2 pb-2 text-xs text-text-subtle">{{ authStore.user?.email || '' }}</p>
          <button class="w-full rounded px-2 py-2 text-left text-sm text-text-strong hover:bg-surface-raised" @click="handlePressOpenSettings">
            Open profile settings
          </button>
        </div>
      </div>
    </header>

    <div class="flex flex-1 overflow-hidden">
      <aside class="w-60 shrink-0 border-r border-border bg-surface-raised flex flex-col">
        <div class="p-4 flex items-center space-x-3">
           <div class="h-10 w-10 rounded bg-blue-900 flex items-center justify-center text-primary font-bold">
             TFP
           </div>
           <div>
             <div class="text-sm font-semibold text-text-strong">TaskFlow Pro</div>
             <div class="text-xs text-text-subtle">Software project</div>
           </div>
        </div>
        <div class="px-2 py-2 text-xs font-bold uppercase tracking-wider text-text-subtle mt-2">Planning</div>
        <nav class="flex-1 space-y-0.5 px-2">
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/dashboard">
            <LayoutDashboardIcon class="h-4 w-4" />
            <span>Dashboard</span>
          </RouterLink>
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/tasks">
            <ListTodoIcon class="h-4 w-4" />
            <span>Issues</span>
          </RouterLink>
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/projects">
            <FolderKanbanIcon class="h-4 w-4" />
            <span>Projects</span>
          </RouterLink>
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/team">
            <UsersIcon class="h-4 w-4" />
            <span>Team</span>
          </RouterLink>
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/reports">
            <LineChartIcon class="h-4 w-4" />
            <span>Reports</span>
          </RouterLink>
        </nav>
        <div class="p-4 border-t border-border">
          <RouterLink active-class="bg-surface-overlay text-primary" class="flex items-center space-x-3 rounded px-3 py-2 text-sm text-text-subtle hover:bg-surface-overlay hover:text-text-strong" to="/settings">
            <SettingsIcon class="h-4 w-4" />
            <span>Project settings</span>
          </RouterLink>
        </div>
      </aside>

      <main class="flex-1 overflow-y-auto bg-background p-8">
        <RouterView />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import { api } from '../services/api';
import { 
  CheckSquareIcon, SearchIcon, BellIcon, HelpCircleIcon, LogOutIcon,
  LayoutDashboardIcon, ListTodoIcon, FolderKanbanIcon, UsersIcon, LineChartIcon, SettingsIcon
} from 'lucide-vue-next';
import Button from '../components/ui/Button.vue';
import Avatar from '../components/ui/Avatar.vue';

const router = useRouter();
const authStore = useAuthStore();
const searchQuery = ref('');
const showSearchMenu = ref(false);
const showNotifications = ref(false);
const showHelpPanel = ref(false);
const showUserMenu = ref(false);
const isNotificationsLoading = ref(false);
const notifications = ref([]);
const searchItems = [
  { label: 'Dashboard', path: '/dashboard', hint: 'Overview', keywords: 'dashboard home activity' },
  { label: 'Issues', path: '/tasks', hint: 'Tasks board', keywords: 'issues tasks board list' },
  { label: 'Projects', path: '/projects', hint: 'Projects', keywords: 'projects plans' },
  { label: 'People', path: '/team', hint: 'Teams', keywords: 'team people users' },
  { label: 'Reports', path: '/reports', hint: 'Analytics', keywords: 'reports analytics charts' },
  { label: 'Settings', path: '/settings', hint: 'Configuration', keywords: 'settings profile account' },
];

const filteredSearchItems = computed(() => {
  const query = searchQuery.value.trim().toLowerCase();
  if (!query) return searchItems;
  return searchItems.filter((item) => `${item.label} ${item.keywords}`.toLowerCase().includes(query));
});
const userInitials = computed(() => {
  const name = String(authStore.user?.name || '').trim();
  if (!name) return 'U';
  const parts = name.split(/\s+/).filter(Boolean);
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return `${parts[0][0] || ''}${parts[1][0] || ''}`.toUpperCase();
});

const handlePressLogout = async () => {
  await authStore.handlePressLogout();
  router.push('/login');
};

const handlePressSearchItem = (path) => {
  showSearchMenu.value = false;
  searchQuery.value = '';
  router.push(path);
};

const handlePressSearchEnter = () => {
  const firstItem = filteredSearchItems.value[0];
  if (!firstItem) return;
  handlePressSearchItem(firstItem.path);
};

const handlePressOpenSettings = () => {
  showUserMenu.value = false;
  router.push('/settings');
};

const handlePressToggleNotifications = async () => {
  showNotifications.value = !showNotifications.value;
  showHelpPanel.value = false;
  showUserMenu.value = false;
  if (!showNotifications.value) return;

  isNotificationsLoading.value = true;
  try {
    const [dashboardRes, tasksRes] = await Promise.all([
      api.get('/dashboard'),
      api.get('/tasks', { params: { status: 'todo' } }),
    ]);
    const totalOpenTasks = Number(tasksRes.data?.data?.length || 0);
    const doneTasks = Number(dashboardRes.data?.completed_tasks || 0);
    const productivity = Number(dashboardRes.data?.team_productivity_percent || 0);
    notifications.value = [
      { id: 'todo', text: `${totalOpenTasks} open tasks need attention.` },
      { id: 'done', text: `${doneTasks} tasks completed so far.` },
      { id: 'productivity', text: `Team productivity is currently ${productivity}%.` },
    ];
  } catch {
    notifications.value = [{ id: 'error', text: 'Unable to load notifications right now.' }];
  } finally {
    isNotificationsLoading.value = false;
  }
};
</script>

