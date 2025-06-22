<template>
    <div class="w-full">
        <textarea
            ref="textarea"
            :id="state.uniqueId"
            v-bind="$attrs"
            :placeholder="placeholder || label"
            :rows="rows"
            class="w-full p-4 bg-white dark:bg-dark-body border-2 dark:text-gray-400 border-primary dark:border-gray-300 rounded-lg text-base resize-none transition duration-200 focus:outline-none focus:border-primary dark:focus:border-gray-300 focus:ring-1 focus:ring-primary dark:focus:ring-gray-300"
            @input="updateInput"
            :value="modelValue"
        />
        <FormError :error="error" />
    </div>
</template>

<script>
export default {
    name: "MintTextarea",
    inheritAttrs: false,
}
</script>

<script setup>
import { onMounted, ref, reactive, watch, nextTick } from "vue"

const emit = defineEmits(["update:modelValue", "update:error"])

const props = defineProps({
    label: {
        type: String,
        default: "",
    },
    rows: {
        type: Number,
        default: 3,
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
})

const textarea = ref(null)

const state = reactive({
    uniqueId: "",
})

const updateInput = ($event) => {
    resize()
    emit("update:modelValue", $event.target.value)
    emit("update:error", "")
}

const resize = () => {
    if (!textarea.value) return
    textarea.value.style.height = "20px"
    textarea.value.style.height = textarea.value.scrollHeight + "px"
}

onMounted(() => {
    state.uniqueId = props.id || Math.random().toString(16).slice(2)
    nextTick(resize)
})

watch(
    () => props.modelValue,
    () => nextTick(resize)
)
</script>
