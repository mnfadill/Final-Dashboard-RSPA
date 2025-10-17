<template>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Chart: Perbandingan Per Poli -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 fade-in">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 space-y-2 sm:space-y-0">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Perbandingan Kunjungan Per Poli</h3>
                <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full inline-block">Hari Ini & Kemarin</span>
            </div>
            <div class="relative h-64 sm:h-80">
                <BarChart :data="poliComparisonData" />
            </div>
        </div>

        <!-- Chart: Trend Kunjungan -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 fade-in">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 space-y-2 sm:space-y-0">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Trend Kunjungan Harian</h3>
                <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full inline-block">7 Hari Terakhir</span>
            </div>
            <div class="relative h-64 sm:h-80">
                <LineChart :data="trendData" />
            </div>
        </div>

    </div>
</template>

<script setup>
import { computed } from 'vue';
import BarChart from './BarChart.vue';
import LineChart from './LineChart.vue';

const props = defineProps({
    poliComparison: {
        type: Array,
        default: () => [],
    },
    trend: {
        type: Array,
        default: () => [],
    },
});

const poliComparisonData = computed(() => ({
    labels: props.poliComparison.map(item => item.nama_poli),
    datasets: [
        {
            label: 'Hari Ini',
            data: props.poliComparison.map(item => item.today),
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1,
        },
        {
            label: 'Kemarin',
            data: props.poliComparison.map(item => item.yesterday),
            backgroundColor: 'rgba(156, 163, 175, 0.6)',
            borderColor: 'rgba(156, 163, 175, 1)',
            borderWidth: 1,
        },
    ],
}));

const trendData = computed(() => ({
    labels: props.trend.map(item => item.date_formatted),
    datasets: [
        {
            label: 'Total Kunjungan',
            data: props.trend.map(item => item.count),
            borderColor: 'rgba(34, 197, 94, 1)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(34, 197, 94, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
        },
    ],
}));
</script>

<style scoped>
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

