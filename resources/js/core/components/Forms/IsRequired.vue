<template>
    <span v-if="isRequired" class="ml-1"
        ><i class="fas fa-asterisk text-red-500 fa-2xs"></i
    ></span>
</template>

<script setup>
defineProps({
    isRequired: {
        type: Boolean,
        default: false,
    },
})
</script>
