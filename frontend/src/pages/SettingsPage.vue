<template>
  <section class="mx-auto max-w-3xl space-y-6">
    <div>
      <h2 class="text-2xl font-semibold text-text-strong">Settings</h2>
      <p class="mt-2 text-text-subtle">Manage your profile and notification preferences.</p>
    </div>

    <form class="space-y-4 rounded border border-border bg-surface p-5" @submit.prevent="handleSubmitProfile">
      <h3 class="text-lg font-semibold text-text-strong">Profile</h3>
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm text-text-subtle">Name</label>
          <input v-model="profileForm.name" type="text" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" required />
        </div>
        <div>
          <label class="mb-1 block text-sm text-text-subtle">Email</label>
          <input v-model="profileForm.email" type="email" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" required />
        </div>
      </div>
      <div>
        <label class="mb-1 block text-sm text-text-subtle">New password (optional)</label>
        <input v-model="profileForm.password" type="password" minlength="8" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" />
      </div>
      <div class="flex justify-end">
        <button class="rounded bg-primary px-4 py-2 text-sm font-medium text-[#1D2125]">Save profile</button>
      </div>
    </form>

    <form class="space-y-4 rounded border border-border bg-surface p-5" @submit.prevent="handleSubmitPreferences">
      <h3 class="text-lg font-semibold text-text-strong">Notifications</h3>
      <label class="flex items-center justify-between rounded border border-border bg-background p-3">
        <span class="text-sm text-text-strong">Task assignment updates</span>
        <input v-model="preferences.taskUpdates" type="checkbox" />
      </label>
      <label class="flex items-center justify-between rounded border border-border bg-background p-3">
        <span class="text-sm text-text-strong">Project progress alerts</span>
        <input v-model="preferences.projectAlerts" type="checkbox" />
      </label>
      <label class="flex items-center justify-between rounded border border-border bg-background p-3">
        <span class="text-sm text-text-strong">Weekly summary email</span>
        <input v-model="preferences.weeklyDigest" type="checkbox" />
      </label>
      <div class="flex justify-end">
        <button class="rounded bg-primary px-4 py-2 text-sm font-medium text-[#1D2125]">Save preferences</button>
      </div>
    </form>

    <p v-if="feedbackMessage" class="rounded border border-emerald-500/40 bg-emerald-500/10 p-3 text-sm text-emerald-300">
      {{ feedbackMessage }}
    </p>
    <p v-if="errorMessage" class="rounded border border-red-500/40 bg-red-500/10 p-3 text-sm text-red-300">
      {{ errorMessage }}
    </p>
  </section>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { useAuthStore } from '../stores/authStore';
import { api } from '../services/api';

const authStore = useAuthStore();
const feedbackMessage = ref('');
const errorMessage = ref('');
const profileForm = reactive({
  name: '',
  email: '',
  password: '',
});
const preferences = reactive({
  taskUpdates: true,
  projectAlerts: true,
  weeklyDigest: false,
});

const handleSubmitProfile = async () => {
  feedbackMessage.value = '';
  errorMessage.value = '';

  try {
    const payload = {
      name: profileForm.name.trim(),
      email: profileForm.email.trim(),
    };
    if (profileForm.password.trim()) {
      payload.password = profileForm.password.trim();
    }

    const { data } = await api.put('/auth/me', payload);
    authStore.user = data.user;
    localStorage.setItem('taskflow_user', JSON.stringify(data.user));
    profileForm.password = '';
    feedbackMessage.value = 'Profile updated successfully.';
  } catch (error) {
    errorMessage.value = error?.response?.data?.message || 'Failed to update profile.';
  }
};

const handleSubmitPreferences = () => {
  feedbackMessage.value = '';
  errorMessage.value = '';
  localStorage.setItem('taskflow_preferences', JSON.stringify(preferences));
  feedbackMessage.value = 'Notification preferences saved.';
};

onMounted(async () => {
  const storedPreferences = localStorage.getItem('taskflow_preferences');
  if (storedPreferences) {
    try {
      const parsed = JSON.parse(storedPreferences);
      preferences.taskUpdates = Boolean(parsed.taskUpdates);
      preferences.projectAlerts = Boolean(parsed.projectAlerts);
      preferences.weeklyDigest = Boolean(parsed.weeklyDigest);
    } catch {
    }
  }

  try {
    const { data } = await api.get('/auth/me');
    authStore.user = data.user;
    localStorage.setItem('taskflow_user', JSON.stringify(data.user));
  } catch {
  }

  profileForm.name = authStore.user?.name || '';
  profileForm.email = authStore.user?.email || '';
});
</script>
