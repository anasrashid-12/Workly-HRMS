<template>
    <ListItem :init-url="initUrl" @setItems="setItems" :pre-requisites="true" @set-pre-requisites="setPreRequisites">
        <template #header>
            <PageHeader :title="$trans('supportCenter.feature.feature_request')"
                :navs="[{ label: $trans('supportCenter.support'), path: 'SupportCenter' }]">
                <PageHeaderAction url="support/feature-requests/" name="FeatureRequest"
                    :title="$trans('supportCenter.feature.feature_request')" :actions="userActions"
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
            <DataTable :header="featureRequests.headers" :meta="featureRequests.meta" module="supportCenter.feature"
                @refresh="emitter.emit('listItems')">
                <DataRow v-for="feature in featureRequests.data" :key="feature.uuid">
                    <DataCell name="title">
                        {{ feature.title }}
                    </DataCell>
                    <DataCell name="type">
                        {{ feature.type.label }}
                    </DataCell>
                    <DataCell name="message">
                        {{ feature.message }}
                    </DataCell>
                    <DataCell name="status">
                        <BaseBadge :design="feature.status.color" :label="feature.status.label" />
                    </DataCell>
                    <DataCell name="replies_count">
                        <BaseBadge design="info"
                            :label="feature.repliesCount > 0 ? `${feature.repliesCount} ${feature.repliesCount > 1 ? $trans('supportCenter.feature.replies') : $trans('supportCenter.feature.reply')}` : $trans('supportCenter.feature.no_reply')" />
                    </DataCell>
                    <DataCell name="createdAt">
                        {{ feature.createdAt.formatted }}
                    </DataCell>
                    <DataCell name="action">
                        <FloatingMenu>
                            <FloatingMenuItem icon="fas fa-arrow-circle-right" @click="
                                router.push({
                                    name: 'FeatureRequestShow',
                                    params: { uuid: feature.uuid },
                                })
                                ">{{ $trans('general.show') }}</FloatingMenuItem>
                            <!--  -->
                            <FloatingMenuItem v-if="perform('feature-request:add-replay')" icon="fas fa-plus" @click="
                                router.push({
                                    name: 'FeatureRequestAddReplay',
                                    params: { uuid: feature.uuid },
                                })
                                ">{{ $trans('supportCenter.feature.add_reply') }}</FloatingMenuItem>

                        </FloatingMenu>
                    </DataCell>
                </DataRow>
                <template #actionButton>
                </template>
            </DataTable>
        </ParentTransition>

    </ListItem>
</template>

<script>
export default {
    name: 'FeatureRequestList',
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

const initUrl = 'supportCenter/featureRequest/'
const showFilter = ref(false)

const featureRequests = reactive({})

let dropdownActions = []
if (perform('feature-request:export')) {
    dropdownActions = ['print', 'pdf', 'excel']
}

const setItems = (data) => {
    Object.assign(featureRequests, data)
}
const preRequisites = reactive({})
const setPreRequisites = (data) => {
    Object.assign(preRequisites, data)
}

</script>
