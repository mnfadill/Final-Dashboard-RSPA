<template>
    <div class="grid grid-cols-2 md:grid-cols-2 gap-4 sm:gap-6 mb-8">
        
        <!-- Card: Pasien Baru & Kontrol -->
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="mb-4">
                <p class="text-indigo-100 text-xs sm:text-sm font-medium">Pasien Baru & Kontrol</p>
                <p class="text-xs text-indigo-200 mt-1">Hari ini</p>
            </div>
            <div class="flex justify-around items-center">
                <div class="text-center">
                    <p class="text-xs text-indigo-200 mb-1">Pasien Baru</p>
                    <h3 class="text-3xl sm:text-4xl font-bold">
                        {{ statistics.pasien_baru || 0 }}
                    </h3>
                </div>
                <div class="text-2xl sm:text-4xl text-indigo-200">|</div>
                <div class="text-center">
                    <p class="text-xs text-indigo-200 mb-1">Kontrol</p>
                    <h3 class="text-3xl sm:text-4xl font-bold">
                        {{ statistics.pasien_kontrol || 0 }}
                    </h3>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-indigo-400 text-center text-xs sm:text-sm">
                <i class="fas fa-user-plus mr-1"></i>
                {{ percentBaru }}% pasien baru dari total kunjungan
            </div>
        </div>

        <!-- Card: Total Pasien Bulan Ini -->
        <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-4 sm:p-6 text-white card-hover fade-in">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-teal-100 text-xs sm:text-sm font-medium">Total Bulan Ini</p>
                    <h3 class="text-3xl sm:text-4xl font-bold mt-2">
                        {{ statistics.total_monthly || 0 }}
                    </h3>
                </div>
                <div class="bg-white bg-opacity-20 p-2 sm:p-3 rounded-lg">
                    <i class="fas fa-calendar-month text-lg sm:text-2xl"></i>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-teal-100">
                <i class="far fa-calendar-alt mr-1"></i>
                {{ statistics.current_month || '-' }}
            </div>
        </div>

    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    statistics: {
        type: Object,
        required: true,
    },
});

const percentBaru = computed(() => {
    const total = props.statistics.pasien_baru + props.statistics.pasien_kontrol;
    if (total === 0) return 0;
    return Math.round((props.statistics.pasien_baru / total) * 100);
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

