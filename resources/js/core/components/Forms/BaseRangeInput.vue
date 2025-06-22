<template>
    <div>
        <div class="flex justify-between">
            <BaseLabel :for="state.uniqueId" v-if="label">
                <span>
                    {{ label }}
                    <IsRequired :is-required="isRequired" />
                </span>
                <span v-if="labelHint" class="ml-2" v-tooltip="labelHint">
                    <i class="fas fa-question-circle"></i>
                </span>
            </BaseLabel>
            <slot name="additional-label"></slot>
        </div>
        <div class="mt-1">
            <Slider
                :id="state.uniqueId"
                v-bind="$attrs"
                v-model="state.input"
                @update:modelValue="updateInput"
                :class="{
                    'border-b-2': !invisible,
                }"
            />
        </div>
        <FormError :error="error" />
    </div>
</template>

<script>
export default {
    name: "BaseRangeInput",
    inheritAttrs: false,
}
</script>

<script setup>
import { onMounted, reactive, watch } from "vue"
import Slider from "@vueform/slider"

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
    error: {
        type: String,
        default: "",
    },
    invisible: {
        type: Boolean,
        default: false,
    },
    isRequired: {
        type: Boolean,
        default: false,
    },
})

const state = reactive({
    uniqueId: "",
    input: props.modelValue,
})

const updateInput = (value) => {
    emit("update:modelValue", value)
    emit("update:error", "")
}

watch(
    () => props.modelValue,
    (value) => {
        state.input = value
    }
)

onMounted(() => {
    state.uniqueId = props.id || Math.random().toString(16).slice(2)
})
</script>
