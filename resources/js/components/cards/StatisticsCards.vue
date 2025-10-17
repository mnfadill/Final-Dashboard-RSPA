<template>
    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        
        <!-- Card: Total Pasien Hari Ini -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="flex justify-between items-start mb-3 sm:mb-4">
                <div>
                    <p class="text-blue-100 text-xs sm:text-sm font-medium">Total Pasien Hari Ini</p>
                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold mt-1 sm:mt-2">
                        {{ statistics.total_today || 0 }}
                    </h3>
                </div>
                <div class="bg-white bg-opacity-20 p-2 sm:p-3 rounded-lg">
                    <i class="fas fa-users text-lg sm:text-2xl"></i>
                </div>
            </div>
            <div class="flex items-center text-xs sm:text-sm">
                <span 
                    v-if="statistics.difference > 0"
                    class="text-xs sm:text-sm font-medium"
                >
                    <i class="fas fa-arrow-up mr-1"></i>+{{ statistics.difference }} ({{ statistics.percentage_change }}%) dari minggu lalu
                </span>
                <span 
                    v-else-if="statistics.difference < 0"
                    class="text-xs sm:text-sm font-medium"
                >
                    <i class="fas fa-arrow-down mr-1"></i>{{ statistics.difference }} ({{ statistics.percentage_change }}%) dari minggu lalu
                </span>
                <span 
                    v-else
                    class="text-xs sm:text-sm font-medium"
                >
                    <i class="fas fa-minus mr-1"></i>Sama dengan minggu lalu
                </span>
            </div>
        </div>

        <!-- Card: Total Pasien Minggu Lalu (Hari Sama) -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-purple-100 text-xs sm:text-sm font-medium">Minggu Lalu ({{ statistics.last_week_day_name }})</p>
                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold mt-1 sm:mt-2">
                        {{ statistics.total_last_week || 0 }}
                    </h3>
                </div>
                <div class="bg-white bg-opacity-20 p-2 sm:p-3 rounded-lg">
                    <i class="fas fa-calendar-week text-lg sm:text-2xl"></i>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-purple-100">
                <i class="far fa-calendar-alt mr-1"></i>
                {{ statistics.last_week_date || '-' }}
            </div>
        </div>

        <!-- Card: Poli Tersibuk -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-green-100 text-xs sm:text-sm font-medium">Poli Tersibuk</p>
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold mt-1 sm:mt-2">
                        {{ statistics.busiest_poli?.name || '-' }}
                    </h3>
                </div>
                <div class="bg-white bg-opacity-20 p-2 sm:p-3 rounded-lg">
                    <i class="fas fa-chart-line text-lg sm:text-2xl"></i>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-green-100">
                {{ statistics.busiest_poli?.count || 0 }} pasien hari ini
            </div>
        </div>

        <!-- Card: Selisih -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-orange-100 text-xs sm:text-sm font-medium">Selisih</p>
                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold mt-1 sm:mt-2">
                        {{ statistics.difference > 0 ? '+' : '' }}{{ statistics.difference || 0 }}
                    </h3>
                </div>
                <div class="bg-white bg-opacity-20 p-2 sm:p-3 rounded-lg">
                    <i class="fas fa-exchange-alt text-lg sm:text-2xl"></i>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-orange-100">
                Perbandingan dengan kemarin
            </div>
        </div>

    </div>
</template>

<script setup>
defineProps({
    statistics: {
        type: Object,
        required: true,
    },
});
</script>

<style scoped>
.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

