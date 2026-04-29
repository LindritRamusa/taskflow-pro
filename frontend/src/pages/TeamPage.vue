<template>
  <div class="flex h-full flex-col space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-text-strong">People</h1>
      <Button v-if="canManageTeams" variant="primary" @click="handlePressCreateTeam">Create Team</Button>
    </div>

    <div v-if="canManageTeams" class="grid gap-3 rounded-lg border border-border bg-surface p-4 md:grid-cols-2">
      <input
        v-model="teamForm.name"
        type="text"
        placeholder="Team name"
        class="h-10 rounded border border-border bg-background px-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
      />
      <input
        v-model="teamForm.description"
        type="text"
        placeholder="Team description"
        class="h-10 rounded border border-border bg-background px-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
      />
    </div>
    <p v-if="errorMessage" class="rounded border border-red-500/40 bg-red-500/10 p-3 text-sm text-red-300">
      {{ errorMessage }}
    </p>
    <p v-if="successMessage" class="rounded border border-emerald-500/40 bg-emerald-500/10 p-3 text-sm text-emerald-300">
      {{ successMessage }}
    </p>

    <div class="flex items-center space-x-3">
      <div class="relative flex-1 max-w-sm">
        <SearchIcon class="absolute left-2.5 top-2 h-4 w-4 text-text-subtle" />
        <input v-model="searchQuery" type="text" placeholder="Search people" class="h-8 w-full rounded border border-border bg-background pl-8 pr-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" />
      </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
      <article v-for="user in filteredUsers" :key="user.id" class="flex flex-col items-center rounded-lg border border-border bg-surface p-6 shadow-jira-sm hover:shadow-jira-overlay transition-shadow">
        <Avatar size="lg" :initials="user.name.charAt(0).toUpperCase()" class="mb-4 h-16 w-16 text-xl" />
        <h3 class="text-lg font-semibold text-text-strong">{{ user.name }}</h3>
        <p class="text-sm text-text-subtle">{{ user.email }}</p>
        <Badge :variant="user.role === 'admin' ? 'primary' : 'default'" class="mt-4">
          {{ user.role }}
        </Badge>
        <p class="mt-2 text-xs text-text-subtle">
          Team: {{ user.team?.name || 'Unassigned' }}
        </p>
        <p v-if="canManageTeams" class="mt-1 text-xs text-text-subtle">
          Projects: {{ user.projects?.length || 0 }}
        </p>

        <div v-if="canManageTeams" class="mt-4 grid w-full gap-2">
          <select
            v-model="selectedTeamByUser[user.id]"
            class="h-8 rounded border border-border bg-background px-2 text-xs text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
          >
            <option value="">Assign team...</option>
            <option v-for="team in userStore.teams" :key="team.id" :value="team.id">
              {{ team.name }}
            </option>
          </select>
          <Button variant="subtle" @click="handlePressAssignTeam(user.id)">Save Team</Button>

          <select
            v-model="selectedProjectByUser[user.id]"
            class="h-8 rounded border border-border bg-background px-2 text-xs text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
          >
            <option value="">Add to project...</option>
            <option v-for="project in projectStore.projects" :key="project.id" :value="project.id">
              {{ project.name }}
            </option>
          </select>
          <Button variant="subtle" @click="handlePressAssignProject(user.id)">Add To Project</Button>
        </div>
        
        <div v-if="canManageTeams" class="mt-6 flex w-full space-x-3 border-t border-border pt-4">
          <Button variant="subtle" class="flex-1">Profile</Button>
          <Button variant="subtle" class="flex-1">Message</Button>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import { useUserStore } from '../stores/userStore';
import { useProjectStore } from '../stores/projectStore';
import { useAuthStore } from '../stores/authStore';
import Avatar from '../components/ui/Avatar.vue';
import Button from '../components/ui/Button.vue';
import Badge from '../components/ui/Badge.vue';
import { SearchIcon } from 'lucide-vue-next';

const authStore = useAuthStore();
const userStore = useUserStore();
const projectStore = useProjectStore();
const searchQuery = ref('');
const teamForm = ref({ name: '', description: '' });
const selectedTeamByUser = ref({});
const selectedProjectByUser = ref({});
const errorMessage = ref('');
const successMessage = ref('');
const canManageTeams = computed(() => {
  const role = String(authStore.user?.role || '').toLowerCase().trim();
  return role === 'admin' || role === 'manager';
});

const filteredUsers = computed(() => {
  if (!searchQuery.value) return userStore.users;
  const q = searchQuery.value.toLowerCase();
  return userStore.users.filter(u => u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q));
});

const getErrorMessage = (error, fallbackMessage) => {
  const status = error?.response?.status;
  const message = error?.response?.data?.message;
  if (status === 403) return 'Only managers/admins can perform this action.';
  if (message) return message;
  return fallbackMessage;
};

const handlePressCreateTeam = async () => {
  errorMessage.value = '';
  successMessage.value = '';
  if (!teamForm.value.name.trim()) return;
  try {
    await userStore.createTeam({
      name: teamForm.value.name.trim(),
      description: teamForm.value.description.trim() || null,
    });
    teamForm.value = { name: '', description: '' };
    successMessage.value = 'Team created successfully.';
  } catch (error) {
    errorMessage.value = getErrorMessage(error, 'Failed to create team.');
  }
};

const handlePressAssignTeam = async (userId) => {
  errorMessage.value = '';
  successMessage.value = '';
  const teamId = Number(selectedTeamByUser.value[userId]);
  if (!teamId) return;
  try {
    await userStore.assignUserToTeam(userId, teamId);
    successMessage.value = 'Team assignment saved.';
  } catch (error) {
    errorMessage.value = getErrorMessage(error, 'Failed to assign user to team.');
  }
};

const handlePressAssignProject = async (userId) => {
  errorMessage.value = '';
  successMessage.value = '';
  const projectId = Number(selectedProjectByUser.value[userId]);
  if (!projectId) return;
  try {
    await userStore.assignUserToProject(userId, projectId);
    successMessage.value = 'User added to project.';
  } catch (error) {
    errorMessage.value = getErrorMessage(error, 'Failed to add user to project.');
  }
};

onMounted(async () => {
  await userStore.fetchUsers();
  if (!canManageTeams.value) return;
  await userStore.fetchTeams();
  await projectStore.fetchProjects();
});
</script>
