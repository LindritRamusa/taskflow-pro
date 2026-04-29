<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-text-strong">System Dashboard</h1>
      <Button variant="primary">Edit dashboard</Button>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
      <div v-for="card in cards" :key="card.label" class="rounded-lg bg-surface p-5 shadow-jira-sm border border-border">
        <div class="flex items-center space-x-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-surface-raised text-primary">
            <component :is="card.icon" class="h-5 w-5" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-text-subtle">{{ card.label }}</p>
            <p class="text-2xl font-bold text-text-strong">{{ card.value }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <div class="col-span-1 lg:col-span-2 rounded-lg bg-surface shadow-jira-sm border border-border flex flex-col">
        <div class="border-b border-border p-4">
          <h2 class="text-base font-semibold text-text-strong">Recent Activity</h2>
        </div>
        <div class="flex-1 p-0 overflow-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-surface-raised text-text-subtle">
              <tr>
                <th class="px-4 py-2 font-semibold">T</th>
                <th class="px-4 py-2 font-semibold">Key</th>
                <th class="px-4 py-2 font-semibold">Summary</th>
                <th class="px-4 py-2 font-semibold">P</th>
                <th class="px-4 py-2 font-semibold">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border">
              <tr v-for="task in recentTasks" :key="task.id" class="hover:bg-surface-raised cursor-pointer group">
                <td class="px-4 py-3"><CheckSquareIcon class="h-4 w-4 text-primary" /></td>
                <td class="px-4 py-3 text-text-subtle">PROJ-{{ task.id }}</td>
                <td class="px-4 py-3 font-medium text-text-strong group-hover:text-primary transition-colors">{{ task.title }}</td>
                <td class="px-4 py-3">
                   <ArrowUpCircleIcon v-if="task.priority === 'high'" class="h-4 w-4 text-danger" />
                   <ArrowRightCircleIcon v-else-if="task.priority === 'medium'" class="h-4 w-4 text-warning" />
                   <ArrowDownCircleIcon v-else class="h-4 w-4 text-primary" />
                </td>
                <td class="px-4 py-3">
                  <Badge :variant="task.status === 'done' ? 'success' : (task.status === 'in_progress' ? 'inprogress' : 'default')">
                    {{ task.status.replace('_', ' ') }}
                  </Badge>
                </td>
              </tr>
              <tr v-if="recentTasks.length === 0">
                <td colspan="5" class="p-8 text-center text-text-subtle">No recent tasks.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="col-span-1 space-y-6">
        <div class="rounded-lg bg-surface shadow-jira-sm border border-border">
          <div class="border-b border-border p-4">
            <h2 class="text-base font-semibold text-text-strong">Issue Statistics</h2>
          </div>
          <div class="p-6 flex justify-center items-center h-64">
            <Doughnut v-if="chartDataReady" :data="statusChartData" :options="chartOptions" />
            <div v-else class="text-text-subtle text-sm">Loading data...</div>
          </div>
        </div>

        <div class="rounded-lg bg-surface shadow-jira-sm border border-border">
          <div class="border-b border-border p-4">
            <h2 class="text-base font-semibold text-text-strong">Created vs Resolved</h2>
          </div>
          <div class="p-4 h-64">
            <Line v-if="chartDataReady" :data="productivityChartData" :options="lineChartOptions" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../services/api';
import Button from '../components/ui/Button.vue';
import Badge from '../components/ui/Badge.vue';
import { CheckSquareIcon, ArrowUpCircleIcon, ArrowRightCircleIcon, ArrowDownCircleIcon, CheckCircle2Icon, FolderKanbanIcon, ActivityIcon, TargetIcon } from 'lucide-vue-next';

import { Chart as ChartJS, ArcElement, Tooltip, Legend, CategoryScale, LinearScale, PointElement, LineElement, Title } from 'chart.js';
import { Doughnut, Line } from 'vue-chartjs';

ChartJS.register(ArcElement, Tooltip, Legend, CategoryScale, LinearScale, PointElement, LineElement, Title);

const cards = ref([]);
const recentTasks = ref([]);

const chartDataReady = ref(false);
const statusChartData = ref({ labels: [], datasets: [] });
const productivityChartData = ref({ labels: [], datasets: [] });

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { position: 'bottom', labels: { color: '#B6C2CF' } }
  },
  cutout: '70%',
  borderColor: '#22272B',
};

const lineChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false }
  },
  scales: {
    x: { grid: { color: '#38414A' }, ticks: { color: '#8C9BAB' } },
    y: { grid: { color: '#38414A' }, ticks: { color: '#8C9BAB' } }
  }
};

onMounted(async () => {
  try {
    const [dashboardRes, tasksRes, summaryRes, productivityRes] = await Promise.all([
      api.get('/dashboard'),
      api.get('/tasks'),
      api.get('/reports/tasks-summary'),
      api.get('/reports/productivity')
    ]);

    const d = dashboardRes.data;
    cards.value = [
      { label: 'Total issues', value: d.total_tasks, icon: TargetIcon },
      { label: 'Done issues', value: d.completed_tasks, icon: CheckCircle2Icon },
      { label: 'Active projects', value: d.active_projects, icon: FolderKanbanIcon },
      { label: 'Productivity', value: `${d.team_productivity_percent}%`, icon: ActivityIcon },
    ];

    recentTasks.value = tasksRes.data.data.slice(0, 5);

    const summaryData = summaryRes.data;
    const labels = Object.keys(summaryData);
    const dataVals = Object.values(summaryData);
    const bgColors = labels.map(l => l === 'done' ? '#22A06B' : (l === 'in_progress' ? '#579DFF' : '#8C9BAB'));

    statusChartData.value = {
      labels: labels.map(l => l.replace('_', ' ').toUpperCase()),
      datasets: [{
        data: dataVals,
        backgroundColor: bgColors,
        borderWidth: 2,
      }]
    };

    const prodData = productivityRes.data;
    productivityChartData.value = {
      labels: prodData.map(item => item.day),
      datasets: [
        {
          label: 'Total',
          data: prodData.map(item => item.total),
          borderColor: '#8C9BAB',
          tension: 0.3,
        },
        {
          label: 'Completed',
          data: prodData.map(item => item.completed),
          borderColor: '#579DFF',
          tension: 0.3,
        }
      ]
    };

    chartDataReady.value = true;
  } catch (error) {
    console.error("Failed to load dashboard data", error);
  }
});
</script>
