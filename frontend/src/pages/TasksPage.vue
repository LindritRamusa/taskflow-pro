<template>
  <section class="space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold">Tasks</h2>
      <button class="rounded bg-blue-600 px-4 py-2" @click="handlePressCreate">Add Task</button>
    </div>

    <div class="grid gap-3 rounded-xl border border-slate-800 bg-slate-900 p-4 md:grid-cols-5">
      <input v-model="newTask.title" class="rounded bg-slate-800 p-2" type="text" placeholder="Task title" />
      <select v-model="newTask.priority" class="rounded bg-slate-800 p-2">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
      </select>
      <select v-model="newTask.status" class="rounded bg-slate-800 p-2">
        <option value="todo">Todo</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>
      <select v-model="newTask.projectId" class="rounded bg-slate-800 p-2">
        <option value="">Select project</option>
        <option v-for="project in projectStore.projects" :key="project.id" :value="project.id">
          {{ project.name }}
        </option>
      </select>
      <select v-model="newTask.assignedUserId" class="rounded bg-slate-800 p-2">
        <option value="">Select assignee</option>
        <option v-for="user in userStore.users" :key="user.id" :value="user.id">
          {{ user.name }}
        </option>
      </select>
    </div>

    <p v-if="errorMessage" class="rounded border border-red-500/40 bg-red-500/10 p-3 text-sm text-red-300">
      {{ errorMessage }}
    </p>

    <div class="grid gap-3 md:grid-cols-2">
      <select v-model="taskStore.filters.status" class="rounded bg-slate-900 p-2" @change="taskStore.fetchTasks()">
        <option value="">All status</option>
        <option value="todo">Todo</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>
      <select v-model="taskStore.filters.priority" class="rounded bg-slate-900 p-2" @change="taskStore.fetchTasks()">
        <option value="">All priority</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
      </select>
    </div>

    <article v-for="task in taskStore.tasks" :key="task.id" class="rounded-xl border border-slate-800 bg-slate-900 p-4">
      <div class="flex items-center justify-between">
        <p class="font-medium">{{ task.title }}</p>
        <button class="text-red-400" @click="handlePressDelete(task.id)">Delete</button>
      </div>
      <p class="text-sm text-slate-400">{{ task.status }} ù {{ task.priority }}</p>
    </article>
  </section>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { useProjectStore } from '../stores/projectStore';
import { useTaskStore } from '../stores/taskStore';
import { useUserStore } from '../stores/userStore';

const taskStore = useTaskStore();
const projectStore = useProjectStore();
const userStore = useUserStore();
const errorMessage = ref('');
const newTask = reactive({
  title: '',
  status: 'todo',
  priority: 'medium',
  projectId: '',
  assignedUserId: '',
});

const handlePressCreate = async () => {
  errorMessage.value = '';

  const selectedProjectId = Number(newTask.projectId);
  if (!newTask.title.trim()) {
    errorMessage.value = 'Task title is required.';
    return;
  }

  if (!selectedProjectId || !newTask.assignedUserId) {
    errorMessage.value = 'Select a project and assignee before adding tasks.';
    return;
  }

  try {
    await taskStore.createTask({
      title: newTask.title.trim(),
      description: 'Created from UI',
      status: newTask.status,
      priority: newTask.priority,
      due_date: null,
      project_id: selectedProjectId,
      assigned_user_id: Number(newTask.assignedUserId),
    });
    newTask.title = '';
    newTask.assignedUserId = '';
  } catch (error) {
    errorMessage.value = error?.response?.data?.message || 'Failed to create task.';
  }
};

const handlePressDelete = async (taskId) => {
  await taskStore.deleteTask(taskId);
};

onMounted(() => {
  taskStore.fetchTasks();
  projectStore.fetchProjects();
  userStore.fetchUsers().catch(() => {
    userStore.users = [];
  });
});
</script>
