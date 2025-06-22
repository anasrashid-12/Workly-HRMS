<template>
    <BaseCard :is-loading="isLoading">
        <template #title> Support </template>

        <div class="dark:text-gray-400 text-sm">
            Sharing support token will allow support team to login as admin
            user. This token will be used only once and then it will be deleted.
        </div>

        <div class="mt-4" v-if="state.supportToken">
            <div class="flex items-center gap-2 font-semibold text-xl mb-4">
                <CopyContent>{{ state.supportToken }}</CopyContent>
            </div>

            <BaseAlert size="xs" design="error">
                Share this token with author support team valid for 10 minutes.
                Do not share this token with anyone else as this might lead to
                security issues/data loss or unauthorized access to your
                account.
            </BaseAlert>
        </div>

        <div class="mt-4">
            <BaseButton @click="generateSupportToken">
                Generate Support Token
            </BaseButton>
        </div>
    </BaseCard>
</template>

<script setup>
import { reactive, ref } from "vue"
import { useStore } from "vuex"

const store = useStore()

const isLoading = ref(false)

const state = reactive({
    supportToken: "",
})

const generateSupportToken = () => {
    isLoading.value = true

    store
        .dispatch("support/generateToken")
        .then((response) => {
            state.supportToken = response.token
        })
        .catch((error) => {
            console.error(error)
        })
        .finally(() => {
            isLoading.value = false
        })
}
</script>
