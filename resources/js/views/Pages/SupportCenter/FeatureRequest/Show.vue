<template>
    <PageHeader :title="$trans(route.meta.trans, {
        attribute: $trans(route.meta.label),
    })
        " :navs="[
            { label: $trans('supportCenter.support'), path: 'FeatureRequest' },
            {
                label: $trans('supportCenter.feature.feature_request'),
                path: 'FeatureRequestList',
            },
        ]">
        <PageHeaderAction name="FeatureRequest" :title="$trans('supportCenter.feature.feature_request')"
            :actions="['list']" />
    </PageHeader>

    <ParentTransition appear :visibility="true">
        <ShowItem :init-url="initUrl" :uuid="route.params.uuid" @set-item="setItem"
            @redirect-to="router.push({ name: 'FeatureRequest' })">
            <BaseCard v-if="featureRequest.uuid">
                <template #title>
                    {{ featureRequest.title }}
                </template>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    <BaseDataView :label="$trans('supportCenter.feature.props.type')">
                        {{ featureRequest.type?.label }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('supportCenter.feature.props.status')">
                        {{ featureRequest.status.label }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('general.created_at')">
                        {{ featureRequest.createdAt.formatted }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('general.updated_at')">
                        {{ featureRequest.updatedAt.formatted }}
                    </BaseDataView>

                    <BaseDataView class="col-span-2" :label="$trans('supportCenter.feature.props.message')">
                        {{ featureRequest.message }}<br />
                        {{ featureRequest.is_index }}
                    </BaseDataView>
                </dl>
                <template #footer>
                    <ShowButton>
                        <!-- // -->
                    </ShowButton>
                </template>
            </BaseCard>
            <!-- Chat-style Replies Section -->
            <BaseCard class="mt-6" v-if="perform('feature-request:view-replay')">
                <template #title>
                    {{ $trans('supportCenter.feature.replies') }}
                </template>

                <!-- Replies List -->
                <div class="space-y-4">
                    <div v-if="!featureRequest.replies || featureRequest.replies.length === 0"
                        class="text-center py-8 text-gray-500">
                        {{ $trans('supportCenter.feature.no_reply') }}
                    </div>

                    <div v-else
                        class="space-y-4 p-1 h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-rounded scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-700 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                        <div v-for="reply in featureRequest.replies" :key="reply.uuid"
                            class="flex space-x-4 p-4 border rounded-lg dark:bg-dark-header bg-white dark:border-gray-700  dark:text-gray-400">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                <div
                                    class="w-10 h-10 bg-primary-500 rounded-full border flex items-center justify-center text-gray-800 dark:text-gray-400 font-semibold dark:border-gray-700">
                                    {{ reply.sender ? reply.sender.charAt(0).toUpperCase() : 'U' }}
                                </div>
                            </div>

                            <!-- Message Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-semibold text-gray-800 dark:text-gray-400 capitalize">
                                        {{ reply.sender || $trans('supportCenter.feature.unknown_sender') }}
                                    </span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-800 dark:text-gray-400 ">
                                            {{ reply.createdAt?.formatted || reply.created_at }}
                                        </span>
                                        <!-- Remove Button -->
                                        <BaseButton size="xs" v-if="perform('feature-request:remove-replay')"
                                            design="danger" @click="removeReply(reply.uuid)">{{
                                                $trans("general.delete") }}
                                        </BaseButton>
                                    </div>

                                </div>
                                <p class="text-gray-700 whitespace-pre-wrap">{{ reply.message }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </BaseCard>
            <!-- Replies Section -->
        </ShowItem>
    </ParentTransition>
</template>

<script>
export default {
    name: 'FeatureRequestShow',
}
</script>

<script setup>
import { reactive, computed, inject } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { perform } from '@core/helpers/action'
import { remove } from 'lodash';
import { useStore } from "vuex"
import { useToast } from "vue-toastification"
import { confirmAction } from "@core/helpers/alert"

const toast = useToast()
const store = useStore()
const route = useRoute()
const router = useRouter()
const $trans = inject("$trans")

const initialFeatureRequest = {}

const initUrl = 'supportCenter/featureRequest/'

const featureRequest = reactive({ ...initialFeatureRequest })

const setItem = (data) => {
    Object.assign(featureRequest, data)
}

const removeReply = async (uuid) => {
    if (!perform('feature-request:remove-replay')) {
        toast.info($trans('supportCenter.do_permission'))
        return
    }
    if (!(await confirmAction())) {
        return
    }

    store
        .dispatch(`${initUrl}removeReply`, {
            uuid: uuid,
        })
        .then((response) => {
            remove(featureRequest.replies, (reply) => reply.uuid === uuid)
            toast.success(response.message)
        })
        .catch((error) => {
            toast.error(error.message)
        })
}
</script>
