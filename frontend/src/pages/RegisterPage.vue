<template>
  <div class="flex min-h-screen items-center justify-center bg-background px-4 py-12 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8 rounded-lg border border-border bg-surface p-10 shadow-jira-overlay">
      <div class="flex flex-col items-center">
        <div class="flex h-12 w-12 items-center justify-center rounded bg-primary text-[#1D2125] mb-4">
          <CheckSquareIcon class="h-8 w-8" />
        </div>
        <h2 class="text-center text-2xl font-bold tracking-tight text-text-strong">
          Sign up for your account
        </h2>
        <p class="mt-2 text-center text-sm text-text-subtle">
          TaskFlow Pro
        </p>
      </div>

      <form class="mt-8 space-y-6" @submit.prevent="handleSubmit">
        <div class="space-y-4">
          <div>
            <label for="name" class="sr-only">Full Name</label>
            <input id="name" v-model="form.name" type="text" required class="relative block w-full rounded border border-border bg-background p-3 text-text-strong placeholder-text-subtle focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:text-sm" placeholder="Full name" />
          </div>
          <div>
            <label for="email" class="sr-only">Email address</label>
            <input id="email" v-model="form.email" type="email" required class="relative block w-full rounded border border-border bg-background p-3 text-text-strong placeholder-text-subtle focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:text-sm" placeholder="Enter email address" />
          </div>
          <div>
            <label for="password" class="sr-only">Password</label>
            <input id="password" v-model="form.password" type="password" required class="relative block w-full rounded border border-border bg-background p-3 text-text-strong placeholder-text-subtle focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:text-sm" placeholder="Create password" />
          </div>
          <div>
            <label for="role" class="sr-only">Role</label>
            <select id="role" v-model="form.role" class="relative block w-full rounded border border-border bg-background p-3 text-text-strong placeholder-text-subtle focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:text-sm">
              <option value="employee">Employee</option>
              <option value="manager">Manager</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>

        <p v-if="errorMessage" class="text-sm text-danger text-center">{{ errorMessage }}</p>

        <div>
          <Button variant="primary" class="w-full py-2.5 text-base">Sign up</Button>
        </div>
      </form>
      
      <div class="mt-6 border-t border-border pt-6 text-center text-sm">
         <p class="text-text-subtle">Already have an account?</p>
         <RouterLink to="/login" class="font-medium text-primary hover:text-primary-hover hover:underline mt-1 block">Log in</RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import Button from '../components/ui/Button.vue';
import { CheckSquareIcon } from 'lucide-vue-next';

const router = useRouter();
const authStore = useAuthStore();
const form = reactive({ name: '', email: '', password: '', role: 'employee' });
const errorMessage = ref('');

const handleSubmit = async () => {
  errorMessage.value = '';

  try {
    await authStore.handleSubmitRegister(form);
    router.push('/dashboard');
  } catch (error) {
    const apiMessage = error?.response?.data?.message;
    const validationErrors = error?.response?.data?.errors;

    if (apiMessage) {
      errorMessage.value = apiMessage;
      return;
    }

    if (validationErrors && typeof validationErrors === 'object') {
      const firstError = Object.values(validationErrors)[0];
      if (Array.isArray(firstError) && firstError[0]) {
        errorMessage.value = firstError[0];
        return;
      }
    }

    errorMessage.value = 'Registration failed. Please check backend server and try again.';
  }
};
</script>
