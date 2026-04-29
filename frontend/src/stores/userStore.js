import { defineStore } from 'pinia';
import { api } from '../services/api';

export const useUserStore = defineStore('userStore', {
  state: () => ({ users: [], teams: [], isLoading: false }),
  actions: {
    async fetchUsers() {
      this.isLoading = true;
      try {
        const { data } = await api.get('/users');
        this.users = data.data || [];
      } finally {
        this.isLoading = false;
      }
    },
    async fetchTeams() {
      const { data } = await api.get('/teams');
      this.teams = data.data || [];
    },
    async createTeam(payload) {
      const { data } = await api.post('/teams', payload);
      this.teams.unshift({ ...data, users: [] });
    },
    async assignUserToTeam(userId, teamId) {
      await api.post(`/teams/${teamId}/members`, { user_id: userId });
      await this.fetchUsers();
      await this.fetchTeams();
    },
    async assignUserToProject(userId, projectId) {
      await api.post(`/projects/${projectId}/members`, { user_id: userId });
      await this.fetchUsers();
    },
  },
});
