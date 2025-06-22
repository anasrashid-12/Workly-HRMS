<template>
    <div class="space-y-4">
        <div
            v-for="activity in state.activities"
            :key="activity.uuid"
            class="flex space-x-4"
        >
            <div class="flex-shrink-0">
                <img
                    :src="activity.user?.avatar"
                    :alt="activity.user?.profile?.name"
                    class="h-10 w-10 rounded-full object-cover"
                />
            </div>

            <div class="flex-1">
                <div class="bg-gray-50 dark:bg-dark-body rounded-lg p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span
                            class="font-medium text-gray-900 dark:text-gray-400"
                            >{{ activity.user?.profile?.name }}</span
                        >
                        <span class="text-gray-500 dark:text-gray-400">{{
                            activity.createdAt.formatted
                        }}</span>
                    </div>
                    <p class="text-gray-700 dark:text-gray-400 text-sm">
                        {{ activity.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ActivityLog",
}
</script>

<script setup>
import { reactive, ref, watch } from "vue"
import { useRoute } from "vue-router"
import { useStore } from "vuex"
import { getFormErrors } from "@core/helpers/action"

const route = useRoute()
const store = useStore()

const props = defineProps({
    type: {
        type: String,
        required: true,
    },
    uuid: {
        type: String,
        required: true,
    },
    moduleType: {
        type: String,
        required: false,
    },
    moduleUuid: {
        type: String,
        required: false,
    },
    activities: {
        type: Array,
        required: false,
    },
})

const initForm = {
    body: "",
}

const initUrl = "activity/"
const formErrors = getFormErrors(initUrl)

const isLoading = ref(false)

const form = reactive({ ...initForm })
const state = reactive({
    activities: [],
})

watch(
    () => props.activities,
    (value) => {
        state.activities = value
    },
    {
        immediate: true,
    }
)
</script>
