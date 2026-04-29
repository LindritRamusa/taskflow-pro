<template>
  <div class="flex h-full flex-col space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-text-strong">Projects</h1>
      <Button variant="primary" @click="showCreateForm = !showCreateForm">Create project</Button>
    </div>

    <div v-if="showCreateForm" class="rounded border border-border bg-surface p-4 shadow-jira-sm">
      <h3 class="mb-3 font-semibold text-text-strong">New Project</h3>
      <form class="grid gap-4 md:grid-cols-2" @submit.prevent="handleSubmitProject">
        <div>
          <label class="mb-1 block text-sm font-medium text-text-subtle">Name <span class="text-danger">*</span></label>
          <input v-model="form.name" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" type="text" placeholder="e.g. Website Redesign" required />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-text-subtle">Deadline</label>
          <input v-model="form.deadline" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none" type="date" />
        </div>
        <div class="md:col-span-2">
          <label class="mb-1 block text-sm font-medium text-text-subtle">Description</label>
          <textarea v-model="form.description" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none" rows="2" placeholder="What is this project about?"></textarea>
        </div>
        <div class="md:col-span-2 flex items-center justify-between">
          <p v-if="errorMessage" class="text-sm text-danger">{{ errorMessage }}</p>
          <div class="ml-auto flex space-x-2">
            <Button variant="subtle" type="button" @click="showCreateForm = false">Cancel</Button>
            <Button variant="primary" type="submit">Create</Button>
          </div>
        </div>
      </form>
    </div>

    <div v-if="editingProjectId" class="rounded border border-border bg-surface p-4 shadow-jira-sm">
      <h3 class="mb-3 font-semibold text-text-strong">Edit Project</h3>
      <form class="grid gap-4 md:grid-cols-2" @submit.prevent="handleSubmitProjectEdit">
        <div>
          <label class="mb-1 block text-sm font-medium text-text-subtle">Name <span class="text-danger">*</span></label>
          <input v-model="editForm.name" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" type="text" required />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-text-subtle">Deadline</label>
          <input v-model="editForm.deadline" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none" type="date" />
        </div>
        <div class="md:col-span-2">
          <label class="mb-1 block text-sm font-medium text-text-subtle">Description</label>
          <textarea v-model="editForm.description" class="w-full rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none" rows="2"></textarea>
        </div>
        <div class="md:col-span-2 flex items-center justify-between">
          <p v-if="editErrorMessage" class="text-sm text-danger">{{ editErrorMessage }}</p>
          <div class="ml-auto flex space-x-2">
            <Button variant="subtle" type="button" @click="handlePressCancelEdit">Cancel</Button>
            <Button variant="primary" type="submit">Save changes</Button>
          </div>
        </div>
      </form>
    </div>

    <div class="flex items-center space-x-3">
      <div class="relative flex-1 max-w-sm">
        <SearchIcon class="absolute left-2.5 top-2 h-4 w-4 text-text-subtle" />
        <input v-model="searchQuery" type="text" placeholder="Search projects" class="h-8 w-full rounded border border-border bg-background pl-8 pr-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" />
      </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <article v-for="project in filteredProjects" :key="project.id" class="flex flex-col rounded-lg border border-border bg-surface p-5 shadow-jira-sm hover:bg-surface-raised transition-colors group cursor-pointer">
        <div class="flex items-start space-x-4">
          <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded bg-[#09326C] text-primary text-xl font-bold shadow-sm">
            {{ project.name.substring(0, 2).toUpperCase() }}
          </div>
          <div class="flex-1 min-w-0">
            <h3 class="truncate text-base font-semibold text-text-strong group-hover:text-primary transition-colors" :title="project.name">
              {{ project.name }}
            </h3>
            <p class="text-xs text-text-subtle mt-0.5">Software project • PROJ-{{ project.id }}</p>
          </div>
          <div class="flex items-center gap-2">
            <Button variant="subtle" size="sm" @click.stop="handlePressStartEdit(project)">Edit</Button>
            <Button variant="subtle" size="sm" class="text-danger" @click.stop="handlePressDeleteProject(project)">
              Delete
            </Button>
          </div>
        </div>
        
        <p class="mt-4 text-sm text-text-strong line-clamp-2 min-h-[40px]">
          {{ project.description || 'No description provided.' }}
        </p>
        
        <div class="mt-auto pt-4">
          <div class="flex items-center justify-between text-xs text-text-subtle mb-1">
            <span>Progress</span>
            <span>{{ projectProgress(project) }}%</span>
          </div>
          <div class="h-1.5 w-full rounded-full bg-background overflow-hidden">
            <div class="h-full bg-success rounded-full" :style="{ width: `${projectProgress(project)}%` }"></div>
          </div>
          
          <div class="mt-4 flex items-center justify-between">
             <div class="flex items-center space-x-2">
               <span class="text-xs text-text-subtle">Lead:</span>
               <Avatar size="sm" :initials="projectLeadInitials(project)" />
               <span class="text-xs text-text-subtle">{{ projectLeadName(project) }}</span>
             </div>
             <span v-if="project.deadline" class="text-xs text-text-subtle flex items-center space-x-1">
               <CalendarIcon class="h-3 w-3" />
               <span>{{ new Date(project.deadline).toLocaleDateString() }}</span>
             </span>
          </div>
        </div>
      </article>
    </div>
    
    <div v-if="filteredProjects.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
       <div class="h-16 w-16 rounded-full bg-surface-raised flex items-center justify-center mb-4 text-text-subtle">
         <FolderKanbanIcon class="h-8 w-8" />
       </div>
       <h3 class="text-lg font-medium text-text-strong">No projects found</h3>
       <p class="mt-1 text-sm text-text-subtle">We couldn't find any projects matching your search.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref, computed } from 'vue';
import { useProjectStore } from '../stores/projectStore';
import Button from '../components/ui/Button.vue';
import Avatar from '../components/ui/Avatar.vue';
import { SearchIcon, CalendarIcon, FolderKanbanIcon } from 'lucide-vue-next';

const projectStore = useProjectStore();
const form = reactive({ name: '', description: '', deadline: '' });
const errorMessage = ref('');
const editErrorMessage = ref('');
const showCreateForm = ref(false);
const editingProjectId = ref(null);
const searchQuery = ref('');
const editForm = reactive({ name: '', description: '', deadline: '' });

const filteredProjects = computed(() => {
  if (!searchQuery.value) return projectStore.projects;
  const q = searchQuery.value.toLowerCase();
  return projectStore.projects.filter(p => p.name.toLowerCase().includes(q) || (p.description && p.description.toLowerCase().includes(q)));
});

const projectLeadName = (project) => {
  if (!Array.isArray(project.users) || project.users.length === 0) return 'Unassigned';
  return project.users[0].name || 'Unassigned';
};

const projectProgress = (project) => {
  if (typeof project.progress_percent === 'number') return project.progress_percent;
  return Number(project.progress || 0);
};

const projectLeadInitials = (project) => {
  const leadName = projectLeadName(project);
  if (leadName === 'Unassigned') return '--';
  const parts = leadName.split(/\s+/).filter(Boolean);
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return `${parts[0][0] || ''}${parts[1][0] || ''}`.toUpperCase();
};

const handleSubmitProject = async () => {
  errorMessage.value = '';

  try {
    await projectStore.createProject({
      name: form.name,
      description: form.description || null,
      deadline: form.deadline || null,
    });
    form.name = '';
    form.description = '';
    form.deadline = '';
    showCreateForm.value = false;
  } catch (error) {
    errorMessage.value = error?.response?.data?.message || 'Failed to create project.';
  }
};

const handlePressStartEdit = (project) => {
  showCreateForm.value = false;
  editErrorMessage.value = '';
  editingProjectId.value = project.id;
  editForm.name = project.name || '';
  editForm.description = project.description || '';
  editForm.deadline = project.deadline ? String(project.deadline).slice(0, 10) : '';
};

const handlePressCancelEdit = () => {
  editingProjectId.value = null;
  editErrorMessage.value = '';
};

const handleSubmitProjectEdit = async () => {
  if (!editingProjectId.value) return;
  editErrorMessage.value = '';

  try {
    await projectStore.updateProject(editingProjectId.value, {
      name: editForm.name,
      description: editForm.description || null,
      deadline: editForm.deadline || null,
    });
    editingProjectId.value = null;
  } catch (error) {
    editErrorMessage.value = error?.response?.data?.message || 'Failed to update project.';
  }
};

const handlePressDeleteProject = async (project) => {
  const shouldDelete = window.confirm(`Delete project "${project.name}"? This action cannot be undone.`);
  if (!shouldDelete) return;

  errorMessage.value = '';
  editErrorMessage.value = '';

  try {
    await projectStore.deleteProject(project.id);
    if (editingProjectId.value === project.id) {
      editingProjectId.value = null;
    }
  } catch (error) {
    errorMessage.value = error?.response?.data?.message || 'Failed to delete project.';
  }
};

onMounted(() => {
  projectStore.fetchProjects();
});
</script>
