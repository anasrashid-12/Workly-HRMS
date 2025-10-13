<template>
    <ListItem :init-url="initUrl" @setItems="setItems" :pre-requisites="true" @set-pre-requisites="setPreRequisites">
        <template #header>
            <PageHeader :title="$trans('supportCenter.contact.contact_support')"
                :navs="[{ label: $trans('supportCenter.support'), path: 'SupportCenter' }]">
                <PageHeaderAction url="support/contacts/" name="ContactSupport"
                    :title="$trans('supportCenter.contact.contact_support')" :actions="userActions"
                    @toggle-filter="showFilter = !showFilter" :dropdown-actions="dropdownActions" />
            </PageHeader>
        </template>

        <template #filter>
            <ParentTransition appear :visibility="showFilter">
                <FilterForm :pre-requisites="preRequisites" @refresh="emitter.emit('listItems')"
                    @hide="showFilter = false"></FilterForm>
            </ParentTransition>
        </template>

        <ParentTransition appear :visibility="true">
            <DataTable :header="contacts.headers" :meta="contacts.meta" module="supportCenter.contact"
                @refresh="emitter.emit('listItems')">
                <DataRow v-for="contact in contacts.data" :key="contact.uuid">
                    <DataCell name="title">
                        {{ contact.title }}
                    </DataCell>
                    <DataCell name="submittedBy">
                        {{ contact.tenant.name }}
                    </DataCell>
                    <DataCell name="type">
                        <BaseBadge :design="contact.type.color" :label="contact.type.label" />
                    </DataCell>
                    <DataCell name="message">
                        {{ contact.message }}
                    </DataCell>
                    <DataCell name="status">
                        <BaseBadge :design="contact.status.color" :label="contact.status.label" />
                    </DataCell>

                    <DataCell name="createdAt">
                        {{ contact.createdAt.formatted }}
                    </DataCell>
                    <DataCell name="action">
                        <FloatingMenu>
                            <FloatingMenuItem icon="fas fa-arrow-circle-right" @click="
                                router.push({
                                    name: 'ContactSupportShow',
                                    params: { uuid: contact.uuid },
                                })
                                ">{{ $trans('general.show') }}</FloatingMenuItem>
                        </FloatingMenu>
                    </DataCell>
                </DataRow>
                <template #actionButton>
                    <BaseButton v-if="perform('contact-support:create')"
                        @click="router.push({ name: 'ContactSupportCreate' })">
                        {{
                            $trans('global.add', {
                                attribute: $trans('supportCenter.contact.contact_support'),
                            })
                        }}
                    </BaseButton>
                </template>
            </DataTable>
        </ParentTransition>

    </ListItem>
</template>

<script>
export default {
    name: 'ContactSupportList',
}
</script>

<script setup>
import { ref, reactive, inject } from "vue"
import { useRouter } from "vue-router"
import { perform } from "@core/helpers/action"
import FilterForm from "./Filter.vue"

const router = useRouter()

const emitter = inject('emitter')

const userActions = ['filter']

const initUrl = 'supportCenter/contactSupport/'
const showFilter = ref(false)

const contacts = reactive({})

let dropdownActions = []
if (perform('contact-support:export')) {
    dropdownActions = ['print', 'pdf', 'excel']
}

const setItems = (data) => {
    Object.assign(contacts, data)
}
const preRequisites = reactive({})
const setPreRequisites = (data) => {
    Object.assign(preRequisites, data)
}

</script>
