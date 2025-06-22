<template>
    <span class="isolate inline-flex rounded-md shadow-sm">
        <template v-for="(option, index) in options" :key="index">
            <button
                v-if="!option.href"
                type="button"
                :class="[
                    'relative inline-flex items-center font-medium transition-all duration-300',
                    size === 'xs' ? 'px-2.5 py-1.5 text-xs' : '',
                    size === 'sm' ? 'px-3 py-2 text-sm leading-4' : '',
                    size === 'md' ? 'px-4 py-2 text-sm' : '',
                    size === 'lg' ? 'px-4 py-2 text-base' : '',
                    size === 'xl' ? 'px-6 py-3 text-base' : '',
                    design === 'white'
                        ? 'bg-white hover:bg-gray-100 dark:bg-dark-header dark:hover:bg-dark-body text-gray-600 dark:text-gray-400'
                        : '',
                    option.isActive
                        ? '!bg-primary text-white dark:bg-dark-primary'
                        : '',
                    'ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:z-10',
                    index === 0 ? 'rounded-l-md' : '',
                    index === options.length - 1 ? 'rounded-r-md' : '',
                    index !== 0 ? '-ml-px' : '',
                ]"
                @click="option.onClick"
            >
                {{ option.label }}
            </button>
            <a
                v-else
                :href="option.href"
                :class="[
                    'relative inline-flex items-center font-medium transition-all duration-300',
                    size === 'xs' ? 'px-2.5 py-1.5 text-xs' : '',
                    size === 'sm' ? 'px-3 py-2 text-sm leading-4' : '',
                    size === 'md' ? 'px-4 py-2 text-sm' : '',
                    size === 'lg' ? 'px-4 py-2 text-base' : '',
                    size === 'xl' ? 'px-6 py-3 text-base' : '',
                    design === 'white'
                        ? 'bg-white hover:bg-gray-100 dark:bg-dark-header dark:hover:bg-dark-body text-gray-600 dark:text-gray-400'
                        : '',
                    option.isActive
                        ? '!bg-primary text-white dark:bg-dark-primary'
                        : '',
                    'ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:z-10',
                    index === 0 ? 'rounded-l-md' : '',
                    index === options.length - 1 ? 'rounded-r-md' : '',
                    index !== 0 ? '-ml-px' : '',
                ]"
            >
                {{ option.label }}
            </a>
        </template>
    </span>
</template>

<script setup>
defineProps({
    options: {
        type: Array,
        required: true,
        validator: (value) => {
            return value.every(
                (option) =>
                    typeof option.label === "string" &&
                    (typeof option.onClick === "function" ||
                        typeof option.href === "string")
            )
        },
    },
    size: {
        type: String,
        validator(value) {
            return ["xs", "sm", "md", "lg", "xl"].includes(value)
        },
        default: "md",
    },
    design: {
        type: String,
        validator(value) {
            return [
                "primary",
                "secondary",
                "info",
                "success",
                "warning",
                "danger",
                "error",
                "white",
                "facebook",
            ].includes(value)
        },
        default: "primary",
    },
})
</script>
