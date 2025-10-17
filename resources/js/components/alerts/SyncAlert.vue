<template>
    <div class="mb-4 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg fade-in">
        <div class="flex items-center">
            <i class="fas fa-sync fa-spin text-blue-500 mr-3 text-lg"></i>
            <p class="text-sm text-blue-700 font-medium">{{ message }}</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    message: {
        type: String,
        default: 'Syncing data...',
    },
});
</script>

<style scoped>
.fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

