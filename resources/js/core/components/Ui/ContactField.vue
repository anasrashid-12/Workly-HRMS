<template>
    <a :href="`tel:${contactNumber}`" class="text-inherit">
        <i class="fas fa-phone"></i> {{ contactNumber }}
    </a>
</template>

<script setup>
const props = defineProps({
    contactNumber: {
        type: String,
        required: true,
    },
})
</script>
