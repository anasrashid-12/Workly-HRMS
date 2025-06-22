<template>
    <div class="flex items-center gap-2 relative" ref="container">
        <div data-content>
            <slot></slot>
        </div>
        <button
            v-if="hasContent"
            @click="copyContent"
            class="text-gray-500 hover:text-gray-700 cursor-pointer relative"
            v-tooltip="$trans('general.copy')"
        >
            <i class="fa-solid fa-copy"></i>
            <div
                v-if="showPopup"
                class="absolute left-1/2 -translate-x-1/2 top-full mt-1 bg-gray-800 text-white px-3 py-1 rounded text-sm whitespace-nowrap dark:border dark:border-gray-700"
            >
                {{ $trans("general.copied") }}
            </div>
        </button>
    </div>
</template>

<script setup>
import { ref, computed } from "vue"

const container = ref(null)
const showPopup = ref(false)

const hasContent = computed(() => {
    const content =
        container.value?.querySelector("[data-content]")?.textContent || ""
    return content.trim().length > 0
})

const copyContent = () => {
    const content =
        container.value.querySelector("[data-content]")?.textContent || ""
    navigator.clipboard.writeText(content).then(() => {
        showPopup.value = true
        setTimeout(() => {
            showPopup.value = false
        }, 2000)
    })
}
</script>
