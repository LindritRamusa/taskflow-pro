import { defineStore } from 'pinia';
import { api } from '../services/api';

export const useTaskStore = defineStore('taskStore', {
  state: () => ({ tasks: [], isLoading: false, filters: { status: '', priority: '' } }),
  actions: {
    async fetchTasks() {
      this.isLoading = true;
      try {
        const { data } = await api.get('/tasks', { params: this.filters });
        this.tasks = data.data || [];
      } finally {
        this.isLoading = false;
      }
    },
    async createTask(payload) {
      const { data } = await api.post('/tasks', payload);
      this.tasks.unshift(data);
    },
    async updateTask(id, payload) {
      const { data } = await api.put(`/tasks/${id}`, payload);
      this.tasks = this.tasks.map((item) => (item.id === id ? data : item));
    },
    async deleteTask(id) {
      await api.delete(`/tasks/${id}`);
      this.tasks = this.tasks.filter((item) => item.id !== id);
    },
  },
});
