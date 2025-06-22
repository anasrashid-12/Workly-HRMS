<template>
    <div v-if="canComment">
        <BaseTextarea
            :rows="1"
            v-model="form.body"
            name="body"
            :placeholder="$trans('comment.props.body')"
            v-model:error="formErrors.body"
        />

        <div class="mt-2 flex justify-end">
            <BaseButton design="primary" size="xs" @click="submit">
                {{ $trans("general.save") }}
            </BaseButton>
        </div>
    </div>

    <div class="space-y-4 mt-6">
        <div
            v-for="comment in state.comments"
            :key="comment.uuid"
            class="flex space-x-4"
        >
            <div class="flex-shrink-0">
                <img
                    :src="comment.user?.avatar"
                    :alt="comment.user?.profile?.name"
                    class="h-10 w-10 rounded-full object-cover"
                />
            </div>

            <div class="flex-1">
                <div class="bg-gray-50 dark:bg-dark-body rounded-lg p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span
                            class="font-medium text-gray-900 dark:text-gray-400"
                            >{{ comment.user?.profile?.name }}</span
                        >
                        <span class="text-gray-500 dark:text-gray-400">{{
                            comment.createdAt.formatted
                        }}</span>
                    </div>
                    <p class="text-gray-700 dark:text-gray-400 text-sm">
                        {{ comment.body }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BaseComment",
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
    comments: {
        type: Array,
        required: false,
    },
    canComment: {
        type: Boolean,
        default: true,
    },
})

const initForm = {
    body: "",
}

const initUrl = "comment/"
const formErrors = getFormErrors(initUrl)

const isLoading = ref(false)

const form = reactive({ ...initForm })
const state = reactive({
    comments: [],
})

const submit = async () => {
    isLoading.value = true
    await store
        .dispatch(initUrl + "store", {
            type: props.type,
            uuid: props.uuid,
            moduleType: props.moduleType,
            moduleUuid: props.moduleUuid,
            body: form.body,
        })
        .then((response) => {
            state.comments.unshift(response.comment)
            form.body = ""
            isLoading.value = false
        })
        .catch((e) => {
            isLoading.value = false
        })
}

watch(
    () => props.comments,
    (value) => {
        state.comments = value
    },
    {
        immediate: true,
    }
)
</script>
