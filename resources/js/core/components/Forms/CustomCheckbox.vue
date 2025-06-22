<template>
    <BaseLabel :for="state.uniqueId" v-if="label">
        {{ label }}
        <span v-if="labelHint" class="ml-2" v-tooltip="labelHint"
            ><i class="fas fa-question-circle"></i
        ></span>
    </BaseLabel>

    <!-- Add Select/Deselect All buttons when limit allows multiple selection -->
    <div v-if="showSelectAllOptions" class="mb-1 flex space-x-2">
        <span
            class="text-xs text-primary hover:text-primary-dark dark:text-site-primary cursor-pointer"
            @click="selectAll"
            :disabled="disabled"
        >
            {{ $trans("general.select_all") }}
        </span>
        <span
            class="text-xs text-primary hover:text-primary-dark dark:text-site-primary cursor-pointer"
            @click="unselectAll"
            :disabled="disabled"
        >
            {{ $trans("general.unselect_all") }}
        </span>
    </div>

    <!-- Existing checkbox options -->
    <div class="mt-1 lg:flex lg:space-x-2">
        <div
            v-for="option in options"
            class="mx-1 my-2 flex-1 cursor-pointer rounded-lg border-2"
            :class="{
                'text-xs px-2 py-1': size == 'xs',
                'text-sm px-3 py-2': size == 'sm',
                'text-base px-4 py-3': size == 'md',
                'border-primary bg-primary text-white dark:border-site-primary dark:bg-site-primary':
                    isSelected(option.value) && design === 'primary',
                'border-secondary bg-secondary text-primary':
                    isSelected(option.value) && design === 'secondary',
                'border-success bg-success text-white':
                    isSelected(option.value) && design === 'success',
                'border-info bg-info text-white':
                    isSelected(option.value) && design === 'info',
                'border-warning bg-warning text-white':
                    isSelected(option.value) && design === 'warning',
                'border-danger bg-danger text-white':
                    isSelected(option.value) && design === 'danger',
                'border-primary dark:border-site-primary':
                    !isSelected(option.value) && design === 'primary',
                'border-secondary':
                    !isSelected(option.value) && design === 'secondary',
                'border-success':
                    !isSelected(option.value) && design === 'success',
                'border-info': !isSelected(option.value) && design === 'info',
                'border-warning':
                    !isSelected(option.value) && design === 'warning',
                'border-danger':
                    !isSelected(option.value) && design === 'danger',
                'text-gray-800 dark:text-gray-400': !isSelected(option.value),
            }"
            :style="
                design === 'custom' && color
                    ? {
                          borderColor: color,
                          backgroundColor: isSelected(option.value)
                              ? color
                              : 'transparent',
                          color: isSelected(option.value) ? '#fff' : 'inherit',
                      }
                    : {}
            "
            @click="changed(option.value)"
        >
            <div class="flex h-full items-center justify-between align-middle">
                <div>
                    <span v-if="option.icon"
                        ><i class="mr-2" :class="option.icon"></i
                    ></span>
                    {{ option.label }}
                    <div v-if="option.detail">
                        <span
                            class="text-xs"
                            :class="{
                                'text-gray-500 dark:text-gray-400': !isSelected(
                                    option.value
                                ),
                                'text-gray-300 dark:text-gray-200': isSelected(
                                    option.value
                                ),
                            }"
                            >{{ option.detail }}</span
                        >
                    </div>
                </div>
                <span v-if="isSelected(option.value)" class="ml-1"
                    ><i class="fas fa-check-circle"></i
                ></span>
            </div>
        </div>
    </div>
    <FormError :error="error" />
</template>

<script>
export default {
    name: "CustomCheckbox",
}
</script>

<script setup>
import { reactive, inject, onMounted, computed } from "vue"

const emit = defineEmits(["update:modelValue", "update:error"])

const props = defineProps({
    label: {
        type: String,
        default: "",
    },
    labelHint: {
        type: String,
        default: "",
    },
    modelValue: {
        type: [String, Number, Array],
        default: "",
    },
    size: {
        type: String,
        default: "sm",
    },
    limit: {
        type: Number,
        default: -1,
    },
    error: {
        type: String,
        default: "",
    },
    options: {
        type: Array,
        default: [],
    },
    disabled: {
        type: Boolean,
        default: false,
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
                "custom",
            ].includes(value)
        },
        default: "primary",
    },
    color: {
        type: String,
        default: "",
    },
})

const $trans = inject("$trans")

const state = reactive({
    uniqueId: "",
})

const isSelected = (value) => {
    if (Array.isArray(props.modelValue)) {
        return props.modelValue.includes(value)
    }
    return props.modelValue == value
}

const changed = (value) => {
    if (props.disabled) {
        return
    }

    if (Array.isArray(props.modelValue)) {
        let finalValue = [...props.modelValue]
        if (props.modelValue.includes(value)) {
            finalValue = finalValue.filter((v) => v != value)
        } else {
            if (props.limit > 0 && finalValue.length >= props.limit) {
                emit(
                    "update:error",
                    $trans("global.max_select_limit", { max: props.limit })
                )
                return
            }
            finalValue.push(value)
        }
        emit("update:modelValue", finalValue)
    } else {
        emit("update:modelValue", value)
    }

    emit("update:error", "")
}

// Add computed property to determine if select all options should be shown
const showSelectAllOptions = computed(() => {
    return (
        Array.isArray(props.modelValue) &&
        (props.limit > 1 || props.limit === -1) &&
        props.options.length > 1
    )
})

// Add methods for select all and unselect all functionality
const selectAll = () => {
    if (props.disabled) return

    const allValues = props.options.map((option) => option.value)

    // If there's a limit, only select up to the limit
    if (props.limit > 1) {
        emit("update:modelValue", allValues.slice(0, props.limit))
        if (allValues.length > props.limit) {
            emit(
                "update:error",
                $trans("global.max_select_limit", { max: props.limit })
            )
        } else {
            emit("update:error", "")
        }
    } else {
        emit("update:modelValue", allValues)
        emit("update:error", "")
    }
}

const unselectAll = () => {
    if (props.disabled) return
    emit("update:modelValue", [])
    emit("update:error", "")
}

onMounted(() => {
    state.uniqueId = props.id || Math.random().toString(16).slice(2)
})
</script>
