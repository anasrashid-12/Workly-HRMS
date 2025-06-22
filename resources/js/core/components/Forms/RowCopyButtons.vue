<template>
    <div class="flex space-x-2 mt-2">
        <span
            class="text-xs cursor-pointer text-gray-600 hover:text-gray-400"
            @click="copyToAll"
            :title="`Copy ${fieldLabel} to all rows`"
        >
            <i class="fas fa-copy"></i> {{ $trans("general.all") }}
        </span>
        <span
            class="text-xs cursor-pointer text-gray-600 hover:text-gray-400"
            @click="copyToAbove"
            :title="`Copy ${fieldLabel} to rows above`"
            :class="{ 'opacity-50 cursor-not-allowed': isFirstRow }"
        >
            <i class="fas fa-arrow-up"></i>
        </span>
        <span
            class="text-xs cursor-pointer text-gray-600 hover:text-gray-400"
            @click="copyToBelow"
            :title="`Copy ${fieldLabel} to rows below`"
            :class="{ 'opacity-50 cursor-not-allowed': isLastRow }"
        >
            <i class="fas fa-arrow-down"></i>
        </span>
    </div>
</template>

<script setup>
import { computed } from "vue"

const props = defineProps({
    fieldLabel: {
        type: String,
        required: true,
    },
    currentIndex: {
        type: Number,
        required: true,
    },
    totalRows: {
        type: Number,
        required: true,
    },
    onCopyToAll: {
        type: Function,
        required: true,
    },
    onCopyToAbove: {
        type: Function,
        required: true,
    },
    onCopyToBelow: {
        type: Function,
        required: true,
    },
})

const isFirstRow = computed(() => props.currentIndex === 0)
const isLastRow = computed(() => props.currentIndex === props.totalRows - 1)

const copyToAll = () => {
    if (!isFirstRow.value || !isLastRow.value) {
        props.onCopyToAll()
    }
}

const copyToAbove = () => {
    if (!isFirstRow.value) {
        props.onCopyToAbove()
    }
}

const copyToBelow = () => {
    if (!isLastRow.value) {
        props.onCopyToBelow()
    }
}
</script>
