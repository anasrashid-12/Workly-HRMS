<template>
    <PageHeader :title="$trans(route.meta.trans, {
        attribute: $trans(route.meta.label),
    })
        " :navs="[
            { label: $trans('supportCenter.support'), path: 'FeatureRequest' },
            {
                label: $trans('supportCenter.contact.contact_support'),
                path: 'ContactSupportList',
            },
        ]">
        <PageHeaderAction name="ContactSupport" :title="$trans('supportCenter.contact.contact_support')"
            :actions="['list']" :dropdownActions="['refresh']" />
    </PageHeader>

    <ParentTransition appear :visibility="true">
        <ShowItem :init-url="initUrl" :uuid="route.params.uuid" @set-item="setItem"
            @redirect-to="router.push({ name: 'ContactSupportList' })">
            <BaseCard v-if="contact.uuid">
                <template #title>
                    {{ contact.title }}
                </template>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-3">
                    <BaseDataView :label="$trans('supportCenter.contact.props.priority')">
                        {{ contact.type?.label }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('supportCenter.contact.props.submitted_by')">
                        {{ contact.tenant?.name }}
                    </BaseDataView>
                    <!-- v-if="perform('feature-request:update-status')" -->
                    <BaseDataView v-if="perform('contact-support:update-status')">
                        <BaseSelect :id="contact.uuid" v-model="formStatus.status"
                            :label="$trans('supportCenter.contact.props.status')" :options="preRequisites.statuses"
                            label-prop="label" value-prop="value" @update:modelValue="updateStatus" />
                    </BaseDataView>

                    <BaseDataView v-else :label="$trans('supportCenter.contact.props.status')">
                        {{ contact.status.label }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('general.created_at')">
                        {{ contact.createdAt.formatted }}
                    </BaseDataView>

                    <BaseDataView :label="$trans('general.updated_at')">
                        {{ contact.updatedAt.formatted }}
                    </BaseDataView>

                    <BaseDataView class="col-span-3" :label="$trans('supportCenter.contact.props.message')">
                        {{ contact.message }}
                    </BaseDataView>
                </dl>
                <template #footer>
                    <ShowButton>
                    </ShowButton>
                </template>
            </BaseCard>

            <BaseCard class="mt-6" v-if="perform('contact-support:view-reply')">
                <template #title>
                    {{ $trans('supportCenter.contact.replies') }}
                </template>

                <div class="flex w-full flex-col">
                    <div v-if="!contact.replies || contact.replies.length === 0" class="text-center py-8 text-gray-500">
                        {{ $trans('supportCenter.contact.no_reply') }}
                    </div>
                    <template v-else>
                        <div class="flex space-y-3 flex-col h-80 overflow-x-hidden p-2
           overflow-y-auto scrollbar-thin scrollbar-thumb-rounded scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-700 scrollbar-track-gray-100 dark:scrollbar-track-gray-800
                        ">
                            <div v-for="reply in contact.replies" :key="reply.uuid" class="flex w-full"
                                :class="reply.senderType === 'admin' ? 'justify-end' : 'justify-start'">
                                <!-- Admin message -->
                                <template v-if="reply.senderType == 'admin'">
                                    <div class="flex items-end group max-w-[70%] mr-auto">

                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 bg-gray-100 rounded-full border flex items-center justify-center
              text-gray-800 dark:text-gray-400 font-semibold dark:border-gray-700">
                                                {{ reply.sender ? reply.sender.charAt(0).toUpperCase() : 'U' }}
                                            </div>
                                        </div>

                                        <div class="relative ml-2 max-w-[70%] mr-auto rounded-2xl px-4 py-2 text-sm shadow-sm
                   bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-bl-none
                   break-words transition-all duration-200 ease-in-out hover:scale-[1.02]
                   hover:shadow-md" :class="editingReplyUuid === reply.uuid ? 'min-w-[500px]' : 'min-w-[200px]'">

                                            <!-- Edit mode -->
                                            <template v-if="editingReplyUuid === reply.uuid">
                                                <textarea v-model="fromReply.message" rows="3"
                                                    class="focus:border-primary focus:border-2 block w-full border-1 rounded-xl border-gray-300 bg-inherit text-sm shadow-sm focus:ring-0 dark:border-gray-200 dark:text-gray-200 dark:focus:border-gray-200 dark:focus:ring-gray-700"
                                                    :class="{ 'w-full': editingReplyUuid === reply.uuid }"></textarea>

                                                <div class="flex justify-end space-x-2 mt-1">
                                                    <BaseButton size="sm" design="secondary" @click="cancelEdit">
                                                        {{ $trans('supportCenter.contact.cancel') }}
                                                    </BaseButton>
                                                    <BaseButton size="sm" design="primary"
                                                        @click.prevent="updateReply(reply.uuid)">
                                                        {{ $trans('supportCenter.contact.update') }}
                                                    </BaseButton>
                                                </div>
                                            </template>

                                            <!-- Normal mode -->
                                            <p v-else class="whitespace-pre-wrap break-words">
                                                {{ reply.message }}
                                            </p>

                                            <div class="text-[11px] opacity-70 mt-1 text-right">
                                                {{ reply.createdAt?.formatted || reply.created_at }}
                                            </div>

                                            <!-- Edit/Delete buttons -->
                                            <div class="absolute right-[-50px] top-1/2 -translate-y-1/2 flex flex-col space-y-1
                     opacity-0 group-hover:opacity-100 translate-x-2 group-hover:translate-x-0
                     transition-all duration-200 ease-out">

                                                <BaseButton v-if="perform('contact-support:update-reply')" size="xs"
                                                    :roundedFull="false" design="secondary"
                                                    @click="startEditing(reply)">
                                                    <i class="fas fa-edit"></i>
                                                </BaseButton>

                                                <BaseButton v-if="perform('contact-support:remove-reply')" size="xs"
                                                    :roundedFull="false" design="secondary"
                                                    @click="removeReply(reply.uuid)">
                                                    <i class="fas fa-trash"></i>
                                                </BaseButton>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <!-- Tenant message -->
                                <template v-else>
                                    <div class="flex items-end group min-[50%] max-w-[70%] justify-end ml-auto">
                                        <div class="relative min-w-[200px] max-w-[70%] mr-2 w-fit rounded-2xl px-4 py-2 text-sm shadow-sm
                   bg-primary text-white rounded-br-none break-words transition-all duration-200
                   ease-in-out hover:scale-[1.02] hover:shadow-md">
                                            <p class="whitespace-pre-wrap break-words">
                                                {{ reply.message }}
                                            </p>

                                            <div class="text-[11px] opacity-80 mt-1 text-left text-gray-100">
                                                {{ reply.createdAt?.formatted || reply.created_at }}
                                            </div>
                                        </div>

                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 bg-gray-100 rounded-full border flex items-center justify-center
              text-gray-800 dark:text-gray-400 font-semibold dark:border-gray-700">
                                                {{ reply.sender ? reply.sender.charAt(0).toUpperCase() : 'A' }}
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>


                </div>
            </BaseCard>

            <BaseCard v-if="perform('contact-support:add-reply') && contact.uuid" class="mt-6" :noPadding="true"
                :lessPadding="true">
                <template #title>
                    {{ $trans('supportCenter.contact.add_reply') }}
                </template>
                <FormAction :noDataFetch="true" action="addReply"
                    :submitText="$trans('supportCenter.contact.add_reply')" :stayOn="true" :init-url="initUrl"
                    :init-form="initForm" :form="form" @submitted="fetchSubmitted"
                    @set-pre-requisites="setPreRequisites" :pre-requisites="true">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <BaseTextarea :showCharCount="true" v-model="form.message"
                                v-model:error="formErrors.message" name="message"
                                :label="$trans('supportCenter.contact.props.message')" />
                        </div>
                    </div>
                </FormAction>
            </BaseCard>

        </ShowItem>
    </ParentTransition>
</template>

<script>
export default {
    name: 'ContactSupportShow',
}
</script>

<script setup>
import { ref, reactive, inject, onMounted, onBeforeUnmount } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { perform, getFormErrors } from '@core/helpers/action'
import { useStore } from "vuex"
import { useToast } from 'vue-toastification'
import { confirmAction } from "@core/helpers/alert"
import { cloneDeep } from '@core/utils'

const emitter = inject('emitter')
const $trans = inject("$trans")
const toast = useToast()

const store = useStore()
const route = useRoute()
const router = useRouter()

const initialContact = {}
const initStatus = {
    status: '',
}

const initUrl = 'supportCenter/contactSupport/'

const contact = reactive({ ...initialContact })
const formStatus = reactive({ ...initStatus })

const setItem = (data) => {
    Object.assign(contact, data)
    // Assign statuses
    Object.assign(formStatus, {
        status: data.status.value,
    })
    Object.assign(initStatus, cloneDeep(formStatus))
}

const preRequisites = reactive({})

const setPreRequisites = (data) => {
    Object.assign(preRequisites, data)
}

// Update status
const updateStatus = () => {
    if (!perform('contact-support:update-status')) {
        toast.info($trans('supportCenter.do_permission'))
        return
    }

    store
        .dispatch(`${initUrl}updateStatus`, {
            uuid: route.params.uuid ?? contact.uuid,
            form: formStatus,
        })
        .then((response) => {
            toast.success(response.message)
        })
        .catch((error) => {
            toast.error(error.message)
        })
}

// Add reply functionality
const initForm = {
    message: '',
}
const formErrors = getFormErrors(initUrl)
const form = reactive({ ...initForm })

const fetchSubmitted = async () => {
    form.message = ''
    await store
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

const removeReply = async (uuid) => {
    if (!perform('contact-support:remove-reply')) {
        toast.info($trans('supportCenter.do_permission'))
        return
    }

    if (!(await confirmAction())) {
        return
    }

    await store
        .dispatch(`${initUrl}removeReply`, {
            uuid: uuid,
        })
        .then((response) => {
            fetchSubmitted()
            toast.success(response.message)
        })
        .catch((error) => {
            toast.error(error.message)
        })
}

// Reply edit
const editingReplyUuid = ref(null)
const originalMessage = ref('');
const initReplyFrom = {
    message: '',
}
const fromReply = reactive({ ...initReplyFrom })
// Start editing
function startEditing(reply) {
    editingReplyUuid.value = reply.uuid
    fromReply.message = reply.message
    originalMessage.value = reply.message
}

// Cancel editing
function cancelEdit() {
    editingReplyUuid.value = null
    fromReply.message = ''
    originalMessage.value = ''
}

// Save edit
const updateReply = async (uuid) => {
    const keysToOmit = []
    if (
        _.isEqual(
            _.omit(fromReply, keysToOmit),
            _.omit({ message: originalMessage.value }, keysToOmit)
        )
    ) {
        toast.info($trans("general.infos.nothing_to_submit"))
        return
    }

    await store
        .dispatch(`${initUrl}updateReply`, {
            uuid: uuid,
            form: fromReply
        })
        .then((response) => {
            fetchSubmitted()
            toast.success(response.message)
            cancelEdit()
        })
        .catch((error) => {
            toast.error(error.message)
        })

    editingReplyUuid.value = null

}

onMounted(() => {
    emitter.on('listItems', fetchSubmitted)
})

onBeforeUnmount(() => {
    emitter.off('listItems', fetchSubmitted)
})
</script>
