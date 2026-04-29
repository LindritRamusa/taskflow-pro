<template>
  <div class="flex h-full flex-col space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-text-strong">Reports</h1>
      <Button variant="subtle">Switch report</Button>
    </div>

    <div class="rounded-lg border border-border bg-surface p-6 shadow-jira-sm">
      <div class="flex items-center space-x-4 mb-2">
        <div class="flex h-12 w-12 items-center justify-center rounded bg-[#1D2125] text-primary border border-border">
          <BarChartIcon class="h-6 w-6" />
        </div>
        <div>
          <h2 class="text-lg font-semibold text-text-strong">Productivity Report</h2>
          <p class="text-sm text-text-subtle">Track completed tasks over time to measure team velocity.</p>
        </div>
      </div>
    </div>

    <div class="flex-1 rounded-lg border border-border bg-surface p-6 shadow-jira-sm flex flex-col">
      <div class="mb-4 flex items-center justify-between">
         <h3 class="font-semibold text-text-strong">Completed vs Target</h3>
         <Button variant="subtle" size="sm">Export data</Button>
      </div>
      <div class="relative flex-1 min-h-[350px]">
        <Bar v-if="chartDataReady" :data="chartData" :options="chartOptions" />
        <div v-else class="absolute inset-0 flex items-center justify-center text-text-subtle">
           Loading report data...
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, BarElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js';
import { api } from '../services/api';
import Button from '../components/ui/Button.vue';
import { BarChartIcon } from 'lucide-vue-next';

ChartJS.register(BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const chartDataReady = ref(false);
const chartData = ref({ labels: [], datasets: [] });

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { position: 'top', labels: { color: '#B6C2CF' } }
  },
  scales: {
    x: { grid: { color: '#38414A' }, ticks: { color: '#8C9BAB' } },
    y: { grid: { color: '#38414A' }, ticks: { color: '#8C9BAB' } }
  }
};

onMounted(async () => {
  try {
    const { data } = await api.get('/reports/productivity');
    chartData.value = {
      labels: data.map((item) => item.day),
      datasets: [{ 
        label: 'Completed Tasks', 
        data: data.map((item) => item.completed), 
        backgroundColor: '#579DFF',
        borderRadius: 4
      }],
    };
    chartDataReady.value = true;
  } catch (err) {
    console.error("Failed to load report", err);
  }
});
</script>
