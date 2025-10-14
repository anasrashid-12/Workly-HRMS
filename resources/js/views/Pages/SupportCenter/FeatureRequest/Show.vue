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
            :actions="['list']" :dropdownActions="['refresh']" />
    </PageHeader>

    <ParentTransition appear :visibility="true">
        <ShowItem :refresh="refreshItem" @refreshed="refreshItem = false" :init-url="initUrl" :uuid="route.params.uuid"
            @set-item="setItem" @redirect-to="router.push({ name: 'FeatureRequest' })">
            <div>
                <BaseCard v-if="featureRequest.uuid">
                    <template #title>
                        {{ featureRequest.title }}
                    </template>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">

                        <BaseDataView :label="$trans('supportCenter.feature.submitted_by')">
                            {{ featureRequest.tenant?.name || $trans('supportCenter.feature.unknown_sender') }}
                        </BaseDataView>

                        <BaseDataView v-if="perform('feature-request:update-status')">
                            <BaseSelect :id="featureRequest.uuid" v-model="formStatus.status"
                                :label="$trans('supportCenter.feature.props.status')" :options="preRequisites.statuses"
                                label-prop="label" value-prop="value" @update:modelValue="updateStatus" />
                        </BaseDataView>

                        <BaseDataView v-else :label="$trans('supportCenter.feature.props.status')">
                            {{ featureRequest.status?.label }}
                        </BaseDataView>

                        <BaseDataView :label="$trans('supportCenter.feature.requested_date')">
                            {{ featureRequest.createdAt.formatted }}
                        </BaseDataView>

                        <BaseDataView :label="$trans('supportCenter.feature.props.type')">
                            {{ featureRequest.type?.label }}
                        </BaseDataView>

                        <BaseDataView class="col-span-2" :label="$trans('supportCenter.feature.props.message')">
                            {{ featureRequest.message }}<br />
                            {{ featureRequest.is_index }}
                        </BaseDataView>
                    </dl>
                    <template #footer>
                    </template>
                </BaseCard>

                <BaseCard class="mt-6" v-if="perform('feature-request:view-reply') && featureRequest.uuid">
                    <template #title>
                        {{ $trans('supportCenter.feature.reply.replies') }}
                    </template>

                    <div class="space-y-4">
                        <div v-if="!featureRequest.replies || featureRequest.replies.length === 0"
                            class="text-center py-8 text-gray-500">
                            {{ $trans('supportCenter.feature.reply.no_reply') }}
                        </div>

                        <div v-else
                            class="space-y-4 p-1 h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-rounded scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-700 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                            <div v-for="reply in featureRequest.replies" :key="reply.uuid"
                                class="flex space-x-4 p-4 border rounded-lg dark:bg-dark-header bg-white dark:border-gray-700 dark:text-gray-400">

                                <div class="flex-shrink-0">
                                    <div
                                        class="w-10 h-10 bg-primary-500 rounded-full border flex items-center justify-center text-gray-800 dark:text-gray-400 font-semibold dark:border-gray-700">
                                        {{ reply.sender ? reply.sender.charAt(0).toUpperCase() : 'U' }}
                                    </div>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-semibold text-gray-800 dark:text-gray-400 capitalize">
                                            {{ reply.sender || $trans('supportCenter.feature.unknown_sender') }}
                                        </span>

                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-800 dark:text-gray-400">
                                                {{ reply.createdAt?.formatted || reply.created_at }}
                                            </span>

                                            <BaseButton v-if="perform('feature-request:update-reply')" size="xs"
                                                :roundedFull="false" design="info" @click="startEditing(reply)">
                                                <i class="fas fa-edit"></i>
                                            </BaseButton>

                                            <BaseButton size="xs" :roundedFull="false" design="danger"
                                                v-if="perform('feature-request:remove-reply')"
                                                @click="removeReply(reply.uuid)">
                                                <i class="fas fa-trash"></i>
                                            </BaseButton>
                                        </div>
                                    </div>

                                    <p v-if="editingReplyUuid !== reply.uuid"
                                        class="text-gray-700 dark:text-gray-400 whitespace-pre-wrap">
                                        {{ reply.message }}
                                    </p>

                                    <div v-else class="space-y-2">
                                        <textarea v-model="formReplay.message" rows="3" class="focus:border-primary rounded outline-none block w-full border-2 border-gray-300 bg-inherit text-sm
                                    shadow-sm focus:ring-0 dark:border-gray-700 dark:text-gray-200
                                    dark:focus:border-gray-200 dark:focus:ring-gray-700 resize-none"></textarea>
                                        <div class="flex justify-end space-x-2">
                                            <BaseButton size="sm" design="secondary" @click="cancelEdit">
                                                {{ $trans('supportCenter.feature.reply.cancel') }}
                                            </BaseButton>
                                            <BaseButton size="sm" design="primary"
                                                @click.prevent="updateReply(reply.uuid)">
                                                {{ $trans('supportCenter.feature.reply.update') }}
                                            </BaseButton>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </BaseCard>

                <BaseCard class="mt-6" :noPadding="true" :lessPadding="true"
                    v-if="perform('feature-request:add-reply') && featureRequest.uuid">
                    <template #title>
                        {{ $trans('supportCenter.feature.reply.add_reply') }}
                    </template>
                    <FormAction :noDataFetch="true" action="replyAdd"
                        :submitText="$trans('supportCenter.feature.reply.add_reply')" :stayOn="true"
                        :pre-requisites="true" :init-url="initUrl" :init-form="initForm" :form="form"
                        @submitted="fetchSubmitted" @set-pre-requisites="setPreRequisites">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2 ">
                                <BaseTextarea :showCharCount="true" v-model="form.message"
                                    v-model:error="formErrors.message" name="message"
                                    :label="$trans('supportCenter.feature.props.message')" />
                            </div>
                        </div>
                    </FormAction>
                </BaseCard>
            </div>
        </ShowItem>
    </ParentTransition>
</template>

<script>
export default {
    name: 'FeatureRequestShow',
}
</script>

<script setup>
import { reactive, inject, ref, onMounted, onBeforeUnmount } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { perform, getFormErrors } from '@core/helpers/action'
import { remove } from 'lodash';
import { useStore } from "vuex"
import { useToast } from "vue-toastification"
import { confirmAction } from "@core/helpers/alert"
import { cloneDeep } from '@core/utils'

const toast = useToast()
const store = useStore()
const route = useRoute()
const router = useRouter()
const $trans = inject("$trans")
const emitter = inject('emitter')

const refreshItem = ref(false)
const originalMessage = ref('')
const editingReplyUuid = ref(null)

const initReplay = {
    message: '',
}
const formReplay = reactive({ ...initReplay })

const initialFeatureRequest = {}
const initUrl = 'supportCenter/featureRequest/'
const featureRequest = reactive({ ...initialFeatureRequest })

const initStatus = {
    status: '',
}
const formStatus = reactive({ ...initStatus })
const initForm = {
    message: '',
}
const formErrors = getFormErrors(initUrl)
const form = reactive({ ...initForm })
const preRequisites = reactive({})

const setPreRequisites = (data) => {
    Object.assign(preRequisites, data)
}

const setItem = (data) => {
    Object.assign(featureRequest, data)
    Object.assign(formStatus, {
        status: data.status.value,
    })
    Object.assign(initStatus, cloneDeep(formStatus))
}

const fetchSubmitted = () => {
    form.message = ''
    store
        .dispatch(`${initUrl}get`, {
            uuid: route.params.uuid,
        })
        .then((response) => {
            setItem(response)
        })
        .catch((error) => {
            toast.error(error.message)
        })
}

const updateStatus = () => {
    if (!perform('feature-request:update-status')) {
        toast.info($trans('supportCenter.do_permission'))
        return
    }

    store
        .dispatch(`${initUrl}updateStatus`, {
            uuid: route.params.uuid ?? featureRequest.uuid,
            form: formStatus,
        })
        .then((response) => {
            toast.success(response.message)
        })
        .catch((error) => {
            toast.error(error.message)
        })
}

function startEditing(reply) {
    editingReplyUuid.value = reply.uuid
    formReplay.message = reply.message
    originalMessage.value = reply.message
}

function cancelEdit() {
    editingReplyUuid.value = null
    Object.assign(formReplay, initReplay)
    originalMessage.value = ''
}

const updateReply = (uuid) => {
    const keysToOmit = []
    if (
        _.isEqual(
            _.omit(formReplay, keysToOmit),
            _.omit({ message: originalMessage.value }, keysToOmit)
        )
    ) {
        toast.info($trans("general.infos.nothing_to_submit"))
        return
    }

    store
        .dispatch(`${initUrl}updateReply`, {
            uuid: uuid,
            form: formReplay,
        })
        .then((response) => {
            const reply = featureRequest.replies.find((r) => r.uuid === uuid)
            if (reply) reply.message = formReplay.message
            toast.success(response.message);
            cancelEdit()
        })
        .catch((error) => {
            toast.error(error.message)
        })
}

const removeReply = async (uuid) => {
    if (!perform('feature-request:remove-reply')) {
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



const handleListItems = () => {
    refreshItem.value = true
}

onMounted(() => {
    emitter.on('listItems', handleListItems)
})

onBeforeUnmount(() => {
    emitter.off('listItems', handleListItems)
})

</script>
