<template>
    <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg fade-in">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                <p class="text-sm text-red-700 font-medium">{{ message }}</p>
            </div>
            <button 
                @click="$emit('dismiss')"
                class="text-red-500 hover:text-red-700 transition-colors"
            >
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</template>

<script setup>
defineProps({
    message: {
        type: String,
        required: true,
    },
});

defineEmits(['dismiss']);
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

