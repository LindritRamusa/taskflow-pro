import { defineStore } from 'pinia';
import { api } from '../services/api';

const storedUser = localStorage.getItem('taskflow_user');
let parsedUser = null;

try {
  parsedUser = storedUser ? JSON.parse(storedUser) : null;
} catch {
  parsedUser = null;
}

export const useAuthStore = defineStore('authStore', {
  state: () => ({ user: parsedUser, token: localStorage.getItem('taskflow_token') || '' }),
  getters: { isAuthenticated: (state) => Boolean(state.token) },
  actions: {
    async handleSubmitLogin(payload) {
      const { data } = await api.post('/auth/login', payload);
      this.user = data.user;
      this.token = data.token;
      localStorage.setItem('taskflow_token', data.token);
      localStorage.setItem('taskflow_user', JSON.stringify(data.user));
    },
    async handleSubmitRegister(payload) {
      const { data } = await api.post('/auth/register', payload);
      this.user = data.user;
      this.token = data.token;
      localStorage.setItem('taskflow_token', data.token);
      localStorage.setItem('taskflow_user', JSON.stringify(data.user));
    },
    async handlePressLogout() {
      await api.post('/auth/logout');
      this.user = null;
      this.token = '';
      localStorage.removeItem('taskflow_token');
      localStorage.removeItem('taskflow_user');
    },
  },
});
