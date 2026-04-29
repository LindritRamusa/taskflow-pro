<template>
  <div class="flex h-full flex-col space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-text-strong">Issues</h1>
      <div class="flex items-center space-x-4">
        <div class="flex items-center space-x-1 bg-surface-raised rounded p-1 border border-border">
          <button :class="['flex items-center space-x-1 px-3 py-1 rounded text-sm font-medium transition-colors', viewMode === 'list' ? 'bg-surface text-text-strong shadow-sm' : 'text-text-subtle hover:text-text-strong hover:bg-surface-overlay']" @click="viewMode = 'list'">
            <ListIcon class="h-4 w-4" />
            <span>List</span>
          </button>
          <button :class="['flex items-center space-x-1 px-3 py-1 rounded text-sm font-medium transition-colors', viewMode === 'board' ? 'bg-surface text-text-strong shadow-sm' : 'text-text-subtle hover:text-text-strong hover:bg-surface-overlay']" @click="viewMode = 'board'">
            <KanbanSquareIcon class="h-4 w-4" />
            <span>Board</span>
          </button>
        </div>
        <Button variant="primary" @click="showCreateForm = !showCreateForm">Create issue</Button>
      </div>
    </div>

    <div v-if="showCreateForm" class="rounded border border-border bg-surface p-4 shadow-jira-sm">
      <h3 class="mb-3 font-semibold text-text-strong">New Issue</h3>
      <div class="grid gap-3 md:grid-cols-5">
        <input v-model="newTask.title" class="rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary md:col-span-2" type="text" placeholder="Summary" />
        <select v-model="newTask.priority" class="rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none">
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
        <select v-model="newTask.status" class="rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none">
          <option value="todo">To Do</option>
          <option value="in_progress">In Progress</option>
          <option value="done">Done</option>
        </select>
        <select v-model="newTask.projectId" class="rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none">
          <option value="">Select project</option>
          <option v-for="project in projectStore.projects" :key="project.id" :value="project.id">
            {{ project.name }}
          </option>
        </select>
        <select v-model="newTask.assignedUserId" class="rounded border border-border bg-background p-2 text-sm text-text-strong focus:border-primary focus:outline-none">
          <option value="">Select assignee</option>
          <option v-for="user in userStore.users" :key="user.id" :value="user.id">
            {{ user.name }}
          </option>
        </select>
      </div>
      <div class="mt-3 flex items-center justify-between">
        <p v-if="errorMessage" class="text-sm text-danger">{{ errorMessage }}</p>
        <div class="ml-auto flex space-x-2">
          <Button variant="subtle" @click="showCreateForm = false">Cancel</Button>
          <Button variant="primary" @click="handlePressCreate">Create</Button>
        </div>
      </div>
    </div>

    <div class="flex items-center space-x-3">
      <div class="relative">
        <SearchIcon class="absolute left-2.5 top-2 h-4 w-4 text-text-subtle" />
        <input v-model="searchQuery" type="text" placeholder="Search issues" class="h-8 w-48 rounded border border-border bg-background pl-8 pr-3 text-sm text-text-strong placeholder-text-subtle focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" />
      </div>
      <select v-model="taskStore.filters.status" class="h-8 rounded border border-border bg-surface px-2 text-sm text-text-strong focus:border-primary focus:outline-none hover:bg-surface-raised cursor-pointer" @change="taskStore.fetchTasks()">
        <option value="">Status: All</option>
        <option value="todo">To Do</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>
      <select v-model="taskStore.filters.priority" class="h-8 rounded border border-border bg-surface px-2 text-sm text-text-strong focus:border-primary focus:outline-none hover:bg-surface-raised cursor-pointer" @change="taskStore.fetchTasks()">
        <option value="">Priority: All</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
      </select>
      <Button variant="subtle" size="sm" class="h-8 text-text-subtle" @click="clearFilters">Clear filters</Button>
    </div>

    <div v-if="viewMode === 'list'" class="flex-1 overflow-hidden rounded border border-border bg-surface shadow-jira-sm flex flex-col">
      <div class="flex-1 overflow-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
          <thead class="sticky top-0 bg-surface border-b border-border text-text-subtle shadow-sm z-10">
            <tr>
              <th class="w-10 px-4 py-2"><input type="checkbox" class="rounded border-border bg-background focus:ring-primary focus:ring-offset-background" /></th>
              <th class="w-10 px-2 py-2 font-semibold">T</th>
              <th class="px-4 py-2 font-semibold">Key</th>
              <th class="w-full px-4 py-2 font-semibold">Summary</th>
              <th class="px-4 py-2 font-semibold">Assignee</th>
              <th class="px-4 py-2 font-semibold">P</th>
              <th class="px-4 py-2 font-semibold">Status</th>
              <th class="px-4 py-2 font-semibold">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <tr v-for="task in filteredTasks" :key="task.id" class="hover:bg-surface-raised group">
              <td class="px-4 py-2"><input type="checkbox" class="rounded border-border bg-background focus:ring-primary focus:ring-offset-background" /></td>
              <td class="px-2 py-2"><CheckSquareIcon class="h-4 w-4 text-primary" /></td>
              <td class="px-4 py-2 text-text-subtle">PROJ-{{ task.id }}</td>
              <td class="px-4 py-2 font-medium text-text-strong group-hover:text-primary transition-colors cursor-pointer truncate max-w-[300px]">{{ task.title }}</td>
              <td class="px-4 py-2">
                <div class="flex items-center space-x-2">
                  <Avatar size="sm" :initials="task.assigned_user_id ? 'U' : '?'" />
                  <span class="text-text-subtle">{{ task.assigned_user_id ? 'Assigned' : 'Unassigned' }}</span>
                </div>
              </td>
              <td class="px-4 py-2">
                 <ArrowUpCircleIcon v-if="task.priority === 'high'" class="h-4 w-4 text-danger" />
                 <ArrowRightCircleIcon v-else-if="task.priority === 'medium'" class="h-4 w-4 text-warning" />
                 <ArrowDownCircleIcon v-else class="h-4 w-4 text-primary" />
              </td>
              <td class="px-4 py-2">
                <Badge :variant="task.status === 'done' ? 'success' : (task.status === 'in_progress' ? 'inprogress' : 'default')">
                  {{ task.status.replace('_', ' ') }}
                </Badge>
              </td>
              <td class="px-4 py-2">
                <button class="text-text-subtle hover:text-danger flex items-center justify-center p-1 rounded hover:bg-surface-overlay" @click="handlePressDelete(task.id)">
                  <Trash2Icon class="h-4 w-4" />
                </button>
              </td>
            </tr>
            <tr v-if="filteredTasks.length === 0">
              <td colspan="8" class="p-8 text-center text-text-subtle">No issues were found to match your search.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="border-t border-border bg-surface-raised p-3 flex items-center justify-between text-xs text-text-subtle">
        <span>{{ filteredTasks.length }} issues</span>
      </div>
    </div>

    <div v-else class="flex-1 overflow-x-auto flex space-x-6 pb-4 pt-2">
      <div 
        v-for="col in columns" 
        :key="col.id" 
        class="w-80 shrink-0 flex flex-col rounded-lg bg-surface-raised p-3 border border-border shadow-sm transition-colors"
        @dragover.prevent
        @drop="onDrop($event, col.id)"
      >
        <h3 class="mb-4 text-sm font-semibold text-text-subtle uppercase tracking-wider flex items-center">
          {{ col.name }} 
          <span class="ml-2 rounded-full bg-surface-overlay px-2 py-0.5 text-xs text-text-strong">{{ tasksByStatus(col.id).length }}</span>
        </h3>
        
        <div class="flex-1 overflow-y-auto space-y-3 pr-1">
          <div 
            v-for="task in tasksByStatus(col.id)" 
            :key="task.id" 
            draggable="true"
            @dragstart="onDragStart($event, task)"
            class="rounded border border-border bg-surface p-3 shadow-sm hover:shadow-jira-sm cursor-grab active:cursor-grabbing group transition-shadow"
          >
            <p class="text-sm font-medium text-text-strong mb-3 group-hover:text-primary transition-colors line-clamp-2">{{ task.title }}</p>
            <div class="flex items-center justify-between mt-3">
                <div class="flex items-center space-x-2 text-xs font-semibold text-text-subtle">
                  <CheckSquareIcon class="h-3.5 w-3.5 text-primary" />
                  <span>PROJ-{{ task.id }}</span>
                </div>
                <div class="flex items-center space-x-2">
                  <ArrowUpCircleIcon v-if="task.priority === 'high'" class="h-4 w-4 text-danger" />
                  <ArrowRightCircleIcon v-else-if="task.priority === 'medium'" class="h-4 w-4 text-warning" />
                  <ArrowDownCircleIcon v-else class="h-4 w-4 text-primary" />
                  <Avatar size="sm" :initials="task.assigned_user_id ? 'U' : '?'" />
                </div>
            </div>
          </div>
          <div v-if="tasksByStatus(col.id).length === 0" class="flex items-center justify-center h-20 border-2 border-dashed border-border rounded text-sm text-text-subtle">
             Drop issues here
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { useTaskStore } from '../stores/taskStore';
import { useProjectStore } from '../stores/projectStore';
import { useUserStore } from '../stores/userStore';
import Button from '../components/ui/Button.vue';
import Badge from '../components/ui/Badge.vue';
import Avatar from '../components/ui/Avatar.vue';
import { CheckSquareIcon, ArrowUpCircleIcon, ArrowRightCircleIcon, ArrowDownCircleIcon, Trash2Icon, SearchIcon, ListIcon, KanbanSquareIcon } from 'lucide-vue-next';

const route = useRoute();
const taskStore = useTaskStore();
const projectStore = useProjectStore();
const userStore = useUserStore();

const viewMode = ref('list');
const showCreateForm = ref(false);
const errorMessage = ref('');
const searchQuery = ref('');

const newTask = ref({
  title: '',
  priority: 'low',
  status: 'todo',
  projectId: '',
  assignedUserId: '',
});

const filteredTasks = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return taskStore.tasks;
  return taskStore.tasks.filter((task) => {
    const title = String(task.title || '').toLowerCase();
    const id = String(task.id || '');
    return title.includes(q) || `proj-${id}`.includes(q);
  });
});

const columns = [
  { id: 'todo', name: 'To Do' },
  { id: 'in_progress', name: 'In Progress' },
  { id: 'done', name: 'Done' }
];

const tasksByStatus = (status) => {
  return taskStore.tasks.filter(t => t.status === status);
};

const onDragStart = (event, task) => {
  event.dataTransfer.setData('taskId', task.id);
  event.dataTransfer.effectAllowed = 'move';
};

const onDrop = async (event, newStatus) => {
  const taskId = event.dataTransfer.getData('taskId');
  if (!taskId) return;
  
  const task = taskStore.tasks.find(t => t.id === parseInt(taskId));
  if (task && task.status !== newStatus) {
    const oldStatus = task.status;
    task.status = newStatus;
    
    try {
      const payload = { ...task, project_id: task.project_id || task.projectId };
      await taskStore.updateTask(task.id, payload);
    } catch (error) {
       task.status = oldStatus;
       errorMessage.value = 'Failed to update task status.';
    }
  }
};

const handlePressCreate = async () => {
  if (!newTask.value.title || !newTask.value.projectId || !newTask.value.assignedUserId) {
    errorMessage.value = 'Title, project, and assignee are required';
    return;
  }
  errorMessage.value = '';
  try {
    await taskStore.createTask({
      title: newTask.value.title,
      priority: newTask.value.priority,
      status: newTask.value.status,
      project_id: newTask.value.projectId,
      assigned_user_id: newTask.value.assignedUserId,
      description: null,
      due_date: null,
    });
    newTask.value.title = '';
    newTask.value.assignedUserId = '';
    showCreateForm.value = false;
  } catch (error) {
    errorMessage.value = 'Failed to create task.';
  }
};

const handlePressDelete = async (id) => {
  await taskStore.deleteTask(id);
};

const clearFilters = () => {
  taskStore.filters.status = '';
  taskStore.filters.priority = '';
  taskStore.fetchTasks();
};

onMounted(async () => {
  showCreateForm.value = route.query.create === '1';
  await Promise.all([
    taskStore.fetchTasks(),
    projectStore.fetchProjects(),
  ]);
  try {
    await userStore.fetchUsers();
  } catch {
    userStore.users = [];
  }
});
</script>
