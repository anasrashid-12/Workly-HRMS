<template>
    <div class="relative inline-block">
        <button
            type="button"
            @click.stop="togglePicker"
            class="text-sm p-2 hover:bg-gray-100 border border-gray-300 rounded-md"
        >
            <i class="fa-regular fa-face-smile"></i>
        </button>

        <div
            v-if="showPicker"
            class="absolute z-50 mt-2 right-0"
            ref="pickerContainer"
        >
            <EmojiPicker
                @select="onEmojiClick"
                :native="true"
                class="shadow-xl border rounded-lg bg-white"
            />
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue"
import EmojiPicker from "vue3-emoji-picker"
import "vue3-emoji-picker/css"

const emit = defineEmits(["emojiSelected"])

const showPicker = ref(false)
const pickerContainer = ref(null)

function togglePicker() {
    showPicker.value = !showPicker.value
}

function onEmojiClick(emoji) {
    emit("emojiSelected", emoji.i)
    showPicker.value = false
}

// Close picker on click outside
function handleClickOutside(event) {
    if (
        pickerContainer.value &&
        !pickerContainer.value.contains(event.target)
    ) {
        showPicker.value = false
    }
}

onMounted(() => {
    document.addEventListener("click", handleClickOutside)
})

onBeforeUnmount(() => {
    document.removeEventListener("click", handleClickOutside)
})
</script>
