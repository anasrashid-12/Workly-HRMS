<template>
    <div>
        <div class="flex justify-between">
            <BaseLabel :for="state.uniqueId" v-if="label && !floatingLabel">
                {{ label }}
                <span v-if="labelHint" class="ml-2" v-tooltip="labelHint"
                    ><i class="fas fa-question-circle"></i
                ></span>
            </BaseLabel>
            <slot name="additional-label"></slot>
        </div>
        <div
            class="mt-1 relative"
            :class="{
                'floating-label-wrapper': floatingLabel,
                'rounded-md shadow-sm': rounded,
            }"
        >
            <input
                :id="state.uniqueId"
                v-bind="$attrs"
                :placeholder="floatingLabel ? ' ' : placeholder || label"
                class="focus:border-primary block w-full border-0 border-gray-300 bg-inherit focus:ring-0 disabled:bg-gray-200 dark:border-gray-700 dark:text-gray-200 dark:focus:border-gray-200 dark:disabled:bg-gray-700 border-b-2"
                :class="{
                    'text-sm': textSize == 'sm',
                    'text-lg': textSize == 'lg',
                    'text-xl': textSize == 'xl',
                    'text-2xl': textSize == '2xl',
                    'text-right': align == 'right',
                    'text-center': align == 'center',
                    'rounded-md': rounded,
                    'rounded-r-md': rounded,
                    'rounded-l-md': rounded,
                    'floating-label-input': floatingLabel,
                }"
                @focus="onFocus"
                @blur="onBlur"
                :type="$attrs.type"
                :step="$attrs.step"
                :value="modelValue"
                @input="onInput"
            />
            <label
                v-if="floatingLabel"
                :for="state.uniqueId"
                class="floating-label"
                :class="{
                    'floating-label-active': state.focused || modelValue,
                }"
            >
                {{ label }}
            </label>

            <!-- Auto-suggest dropdown -->
            <div
                v-if="suggestions.length > 0 && state.focused"
                class="absolute z-10 mt-1 w-full bg-white dark:bg-black rounded-md shadow-lg border border-gray-300 dark:border-gray-700"
            >
                <ul class="max-h-60 overflow-auto py-1">
                    <li
                        v-for="(suggestion, index) in suggestions"
                        :key="index"
                        class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer"
                        @mousedown="selectSuggestion(suggestion)"
                    >
                        {{ suggestion }}
                    </li>
                </ul>
            </div>
        </div>
        <FormError :error="error" />
    </div>
</template>

<script>
export default {
    name: "AutoSuggest",
    inheritAttrs: false,
}
</script>

<script setup>
import { onMounted, reactive, computed, ref, watch } from "vue"
import { useStore } from "vuex"
import * as Api from "@core/apis"

const store = useStore()

const props = defineProps({
    label: {
        type: String,
        default: "",
    },
    labelHint: {
        type: String,
        default: "",
    },
    placeholder: {
        type: String,
        default: "",
    },
    modelValue: {
        type: [String, Number],
        default: "",
    },
    error: {
        type: String,
        default: "",
    },
    rounded: {
        type: Boolean,
        default: false,
    },
    align: {
        type: String,
        default: "left",
    },
    textSize: {
        type: String,
        default: "sm",
    },
    floatingLabel: {
        type: Boolean,
        default: false,
    },
    url: {
        type: String,
        default: "",
    },
})

const emit = defineEmits(["update:modelValue", "update:error", "change"])

const state = reactive({
    uniqueId: "",
    focused: false,
})

const suggestions = ref([])

onMounted(() => {
    state.uniqueId = props.id || Math.random().toString(16).slice(2)
})

const onFocus = () => {
    state.focused = true
}

const onBlur = () => {
    // Small delay to allow clicking on suggestions
    setTimeout(() => {
        state.focused = false
    }, 200)
}

const fetchSuggestions = _.debounce(async (query) => {
    if (!props.url || !query) {
        suggestions.value = []
        return
    }

    const response = await Api.list(props.url, {
        query,
    })
        .then((response) => {
            suggestions.value = response.results || []
        })
        .catch((error) => {
            console.error("Error fetching suggestions:", error)
            suggestions.value = []
        })
}, 300)

const onInput = ($event) => {
    const value = $event.target.value
    emit("update:modelValue", value)
    emit("change", value)
    emit("update:error", "")

    fetchSuggestions(value)
}

const selectSuggestion = (suggestion) => {
    emit("update:modelValue", suggestion)
    emit("change", suggestion)
    suggestions.value = []
}
</script>

<style scoped>
.floating-label-wrapper {
    position: relative;
}

.floating-label-input {
    padding-top: 1.25rem !important;
    padding-bottom: 0.25rem !important;
}

.floating-label {
    position: absolute;
    left: 0.75rem;
    top: 0.75rem;
    font-size: 0.875rem;
    color: #6b7280;
    pointer-events: none;
    transition: all 0.2s ease-out;
}

.floating-label-active {
    transform: translateY(-0.6rem) scale(0.85);
    color: #6b7280; /* primary color - adjust as needed */
}

/* Dark mode support */
:deep(.dark) .floating-label {
    color: #9ca3af;
}

:deep(.dark) .floating-label-active {
    color: #e5e7eb;
}
</style>
