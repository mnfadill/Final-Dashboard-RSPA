<template>
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Title -->
                <div class="flex items-center">
                    <i class="fas fa-hospital text-blue-600 text-xl sm:text-2xl mr-2 sm:mr-3"></i>
                    <div>
                        <h1 class="text-base sm:text-xl font-bold text-gray-900">RS Puri Asih</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">Dashboard Monitoring</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-4">
                    <!-- Clock Widget -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg px-4 py-2 border border-blue-200 clock-widget">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 p-2 rounded-lg clock-pulse">
                                <i class="fas fa-clock text-white text-lg"></i>
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <p class="text-lg font-bold text-gray-900 tabular-nums">{{ currentTime }}</p>
                                    <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-0.5 rounded timezone-badge">WIB</span>
                                </div>
                                <p class="text-xs text-gray-600 mt-0.5">{{ currentDate }}</p>
                            </div>
                        </div>
                    </div>
                    <a href="/laporan-bulanan" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-chart-bar mr-2"></i>Laporan Bulanan
                    </a>
                    <button 
                        @click="$emit('refresh')"
                        :disabled="isSyncing"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <i class="fas fa-sync-alt mr-2" :class="{ 'fa-spin': isSyncing }"></i>Refresh
                    </button>
                </div>

                <!-- Mobile Menu -->
                <div class="flex lg:hidden items-center space-x-2">
                    <!-- Mobile Clock (Compact) -->
                    <div class="bg-blue-50 rounded-lg px-2 py-1 border border-blue-200">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-clock text-blue-600 text-sm"></i>
                            <p class="text-sm font-bold text-gray-900 tabular-nums">{{ currentTime }}</p>
                            <span class="text-xs font-semibold text-blue-600">WIB</span>
                        </div>
                    </div>
                    <!-- Hamburger Button -->
                    <button 
                        @click="toggleMobileMenu"
                        class="text-gray-600 hover:text-gray-800 focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition-all duration-200"
                    >
                        <i class="fas text-xl" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Backdrop -->
        <div 
            v-if="mobileMenuOpen"
            @click="toggleMobileMenu"
            class="fixed inset-0 bg-black bg-opacity-30 z-40 lg:hidden menu-backdrop"
        ></div>

        <!-- Mobile Menu Dropdown -->
        <transition name="slide">
            <div 
                v-if="mobileMenuOpen"
                class="fixed top-16 right-0 w-72 bg-white shadow-2xl rounded-bl-2xl z-50 lg:hidden"
            >
                <div class="p-4 space-y-3">
                    <!-- Date Info -->
                    <div class="pb-3 border-b border-gray-200">
                        <p class="text-xs text-gray-500 flex items-center">
                            <i class="far fa-calendar-alt mr-2 text-gray-400"></i>
                            {{ currentDate }}
                        </p>
                    </div>
                    
                    <!-- Menu Items -->
                    <a 
                        href="/laporan-bulanan" 
                        class="flex items-center w-full bg-green-500 hover:bg-green-600 text-white px-4 py-3 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                    >
                        <i class="fas fa-chart-bar mr-3 text-lg"></i>
                        <span class="font-medium">Laporan Bulanan</span>
                    </a>
                    
                    <button 
                        @click="handleMobileRefresh"
                        :disabled="isSyncing"
                        class="flex items-center w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 disabled:opacity-50"
                    >
                        <i class="fas fa-sync-alt mr-3 text-lg" :class="{ 'fa-spin': isSyncing }"></i>
                        <span class="font-medium">Refresh Data</span>
                    </button>

                    <!-- Close Button -->
                    <button 
                        @click="toggleMobileMenu"
                        class="flex items-center w-full text-gray-600 hover:text-gray-800 hover:bg-gray-100 px-4 py-3 rounded-xl transition-all duration-200"
                    >
                        <i class="fas fa-times mr-3 text-lg"></i>
                        <span class="font-medium">Tutup Menu</span>
                    </button>
                </div>
            </div>
        </transition>
    </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    isSyncing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['refresh']);

const mobileMenuOpen = ref(false);
const currentTime = ref('--:--');
const currentDate = ref('-');

const updateDateTime = () => {
    const now = new Date();
    
    // Format waktu: HH:MM
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    currentTime.value = `${hours}:${minutes}`;
    
    // Format tanggal
    const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    currentDate.value = now.toLocaleDateString('id-ID', options);
};

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
    
    // Prevent body scroll when menu is open
    if (mobileMenuOpen.value) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
};

const handleMobileRefresh = () => {
    emit('refresh');
    toggleMobileMenu();
};

let clockInterval = null;

onMounted(() => {
    updateDateTime();
    clockInterval = setInterval(updateDateTime, 60000); // Update every minute
});

onUnmounted(() => {
    if (clockInterval) {
        clearInterval(clockInterval);
    }
    document.body.style.overflow = '';
});
</script>

<style scoped>
.clock-widget {
    transition: all 0.3s ease;
}

.clock-widget:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.clock-pulse {
    animation: clockPulse 2s ease-in-out infinite;
}

@keyframes clockPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.timezone-badge {
    animation: badgePulse 3s ease-in-out infinite;
}

@keyframes badgePulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.menu-backdrop {
    animation: fadeInBackdrop 0.3s ease-out;
}

@keyframes fadeInBackdrop {
    from { opacity: 0; }
    to { opacity: 1; }
}

.slide-enter-active {
    animation: slideInRight 0.3s ease-out;
}

.slide-leave-active {
    animation: slideOutRight 0.3s ease-in;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}
</style>

