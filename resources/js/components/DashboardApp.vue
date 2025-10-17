<template>
    <div class="bg-gray-50 min-h-screen">
        <!-- Navigation -->
        <NavigationBar 
            @refresh="handleRefresh"
            :is-syncing="dashboardStore.isSyncing"
        />

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Sync Status Alert -->
            <SyncAlert 
                v-if="dashboardStore.isSyncing"
                message="Syncing data dari sistem eksternal..."
            />

            <!-- Error Alert -->
            <ErrorAlert 
                v-if="dashboardStore.hasError"
                :message="dashboardStore.error"
                @dismiss="dashboardStore.clearError()"
            />

            <!-- Header Section -->
            <div class="mb-6 sm:mb-8 fade-in">
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2">
                    Dashboard Kunjungan Pasien
                </h2>
                <p class="text-sm sm:text-base text-gray-600">
                    Monitoring data harian kunjungan pasien per poli dengan perbandingan hari sebelumnya
                </p>
                <p v-if="dashboardStore.lastUpdated" class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-clock mr-1"></i>
                    Terakhir diupdate: {{ formatTime(dashboardStore.lastUpdated) }}
                </p>
            </div>

            <!-- Loading State -->
            <div v-if="dashboardStore.isLoading" class="flex justify-center items-center py-20">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-4xl text-blue-600 mb-4"></i>
                    <p class="text-gray-600">Memuat data dashboard...</p>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div v-else>
                <!-- Summary Cards (Row 1) -->
                <StatisticsCards :statistics="dashboardStore.statistics" />

                <!-- Additional Statistics Cards (Row 2) -->
                <AdditionalStatsCards :statistics="dashboardStore.additionalStatistics" />

                <!-- Charts Section -->
                <DashboardCharts 
                    :poli-comparison="dashboardStore.poliComparison"
                    :trend="dashboardStore.trend"
                />

                <!-- Detail Table -->
                <PoliTable :poli-data="dashboardStore.poliComparison" />
            </div>

        </main>

        <!-- Footer -->
        <footer class="bg-white shadow-lg mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="text-center text-gray-500 text-sm">
                    <p>&copy; 2025 Rumah Sakit Puri Asih. All rights reserved.</p>
                    <p class="mt-1">Dashboard Monitoring Pasien - Muhammad Nur Fadillah</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { onMounted, onUnmounted } from 'vue';
import { useDashboardStore } from '@/stores/dashboardStore';
import NavigationBar from './NavigationBar.vue';
import SyncAlert from './alerts/SyncAlert.vue';
import ErrorAlert from './alerts/ErrorAlert.vue';
import StatisticsCards from './cards/StatisticsCards.vue';
import AdditionalStatsCards from './cards/AdditionalStatsCards.vue';
import DashboardCharts from './charts/DashboardCharts.vue';
import PoliTable from './tables/PoliTable.vue';

const dashboardStore = useDashboardStore();
let refreshInterval = null;

onMounted(async () => {
    // Load initial data
    await dashboardStore.fetchDashboardData();
    
    // Setup auto-refresh every 5 minutes
    refreshInterval = dashboardStore.startAutoRefresh(300000);
});

onUnmounted(() => {
    // Clear interval when component unmounted
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
});

const handleRefresh = async () => {
    await dashboardStore.refreshData();
};

const formatTime = (date) => {
    return new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    }).format(date);
};
</script>

<style scoped>
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { 
        opacity: 0; 
        transform: translateY(10px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}
</style>

