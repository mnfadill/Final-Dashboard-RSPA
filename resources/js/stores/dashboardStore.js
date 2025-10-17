import { defineStore } from 'pinia';
import axios from 'axios';

export const useDashboardStore = defineStore('dashboard', {
    state: () => ({
        loading: false,
        syncing: false,
        statistics: {
            total_today: 0,
            total_last_week: 0,
            last_week_date: '',
            today_day_name: '',
            last_week_day_name: '',
            difference: 0,
            percentage_change: 0,
            busiest_poli: null,
        },
        additionalStatistics: {
            pasien_baru: 0,
            pasien_kontrol: 0,
            total_monthly: 0,
            current_month: '',
        },
        poliComparison: [],
        trend: [],
        error: null,
        lastUpdated: null,
    }),

    getters: {
        isLoading: (state) => state.loading,
        isSyncing: (state) => state.syncing,
        hasError: (state) => state.error !== null,
        totalTodayFormatted: (state) => state.statistics.total_today.toLocaleString('id-ID'),
        totalYesterdayFormatted: (state) => state.statistics.total_yesterday.toLocaleString('id-ID'),
        differenceFormatted: (state) => {
            const diff = state.statistics.difference;
            return diff > 0 ? `+${diff}` : diff.toString();
        },
        percentageChangeFormatted: (state) => {
            const change = state.statistics.percentage_change;
            return `${change > 0 ? '+' : ''}${change}%`;
        },
    },

    actions: {
        async fetchDashboardData() {
            this.loading = true;
            this.error = null;

            try {
                const response = await axios.get('/api/dashboard/data');
                
                if (response.data.success) {
                    this.statistics = response.data.data.statistics;
                    this.additionalStatistics = response.data.data.additional_statistics;
                    this.poliComparison = response.data.data.poli_comparison;
                    this.trend = response.data.data.trend;
                    this.lastUpdated = new Date();
                } else {
                    throw new Error('Failed to fetch dashboard data');
                }
            } catch (error) {
                console.error('Error fetching dashboard data:', error);
                this.error = error.message;
            } finally {
                this.loading = false;
            }
        },

        async refreshData() {
            this.syncing = true;
            this.error = null;

            try {
                const response = await axios.post('/api/dashboard/refresh');
                
                if (response.data.success) {
                    // Update dengan data terbaru
                    if (response.data.data) {
                        this.statistics = response.data.data.statistics;
                        this.additionalStatistics = response.data.data.additional_statistics;
                        this.poliComparison = response.data.data.poli_comparison;
                        this.trend = response.data.data.trend;
                        this.lastUpdated = new Date();
                    }
                    return { success: true, message: 'Data berhasil direfresh' };
                } else {
                    throw new Error('Failed to refresh data');
                }
            } catch (error) {
                console.error('Error refreshing data:', error);
                this.error = error.message;
                return { success: false, message: 'Gagal refresh data' };
            } finally {
                this.syncing = false;
            }
        },

        startAutoRefresh(interval = 300000) { // 5 minutes default
            return setInterval(() => {
                this.fetchDashboardData();
            }, interval);
        },

        clearError() {
            this.error = null;
        },
    },
});

