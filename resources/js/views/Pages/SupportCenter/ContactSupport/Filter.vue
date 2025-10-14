<template>
    <FilterForm :init-url="initUrl" :init-form="initForm" :form="form" @hide="emit('hide')" :pre-requisites="true"
        @set-pre-requisites="setPreRequisites">
        <div class="grid grid-cols-3 gap-6">
            <div class="col-span-3 sm:col-span-1">
                <BaseInput v-model="form.title" type="text" name="name"
                    :label="$trans('supportCenter.contact.props.title')" />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseSelect v-model="form.type" name="type" :label="$trans('supportCenter.contact.props.priority')"
                    :options="state.types" label-prop="label" value-prop="value" />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseSelect v-model="form.status" name="status" :label="$trans('supportCenter.contact.props.status')"
                    :options="state.statuses" label-prop="label" value-prop="value" />
            </div>
        </div>
    </FilterForm>
</template>

<script setup>
import { reactive } from 'vue'

const emit = defineEmits(['hide'])

const props = defineProps({
    preRequisites: {
        type: Object,
        default() {
            return {}
        },
    },
})

const initForm = {
    title: '',
    type: '',
    status: '',
}
const initUrl = 'supportCenter/supportCenter/'
const form = reactive({ ...initForm })

const setPreRequisites = (data) => {
    Object.assign(preRequisites, data)
}
const state = reactive({
    types: props.preRequisites.priorities,
    statuses: props.preRequisites.statuses,
})

</script>
