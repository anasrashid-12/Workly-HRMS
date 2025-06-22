<template>
    <div class="relative inline-block text-left" ref="dropdownRef">
        <button
            @click="toggleDropdown"
            type="button"
            class="inline-flex justify-center items-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 focus:outline-none"
            :id="dropdownId"
            aria-haspopup="true"
            aria-expanded="dropdownOpen"
        >
            <span v-if="selectedOption && selectedOption.icon" class="mr-2">
                <i :class="selectedOption.icon"></i>
            </span>
            {{ selectedOption ? selectedOption.label : placeholder }}
            <svg
                class="ml-2 h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 9l-7 7-7-7"
                />
            </svg>
        </button>
        <div
            v-if="dropdownOpen"
            class="origin-top-right absolute left-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-10"
        >
            <div class="py-1">
                <button
                    v-for="option in options"
                    :key="option.value"
                    @click="select(option)"
                    class="w-full flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                    <i v-if="option.icon" :class="option.icon + ' mr-2'"></i>
                    {{ option.label }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue"

const props = defineProps({
    options: { type: Array, required: true },
    modelValue: { type: [String, Number, Object], default: null },
    placeholder: { type: String, default: "" },
    optionValue: { type: String, default: "value" },
    optionLabel: { type: String, default: "label" },
    optionIcon: { type: String, default: "icon" },
})

const emit = defineEmits(["update:modelValue"])

const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const dropdownId = "dropdown-" + Math.random().toString(36).substr(2, 9)

const selectedOption = computed(() => {
    return props.options.find((opt) =>
        typeof props.modelValue === "object"
            ? opt[props.optionValue] === props.modelValue[props.optionValue]
            : opt[props.optionValue] === props.modelValue
    )
})

function toggleDropdown() {
    dropdownOpen.value = !dropdownOpen.value
}

function select(option) {
    emit("update:modelValue", option[props.optionValue])
    dropdownOpen.value = false
}

function handleClickOutside(event) {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        dropdownOpen.value = false
    }
}

onMounted(() => {
    document.addEventListener("mousedown", handleClickOutside)
})
onBeforeUnmount(() => {
    document.removeEventListener("mousedown", handleClickOutside)
})
</script>
