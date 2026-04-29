import { defineStore } from 'pinia';
import { api } from '../services/api';

export const useProjectStore = defineStore('projectStore', {
  state: () => ({ projects: [], isLoading: false }),
  actions: {
    async fetchProjects() {
      this.isLoading = true;
      try {
        const { data } = await api.get('/projects');
        this.projects = data.data || [];
      } finally {
        this.isLoading = false;
      }
    },
    async createProject(payload) {
      const { data } = await api.post('/projects', payload);
      this.projects.unshift(data);
    },
    async updateProject(id, payload) {
      const { data } = await api.put(`/projects/${id}`, payload);
      this.projects = this.projects.map((project) => (project.id === id ? { ...project, ...data } : project));
    },
    async deleteProject(id) {
      await api.delete(`/projects/${id}`);
      this.projects = this.projects.filter((project) => project.id !== id);
    },
  },
});
