<template>
  <FormAction :pre-requisites="true" :init-url="initUrl" :init-form="initForm" :form="form" :set-form="setForm"
    redirect="FeatureRequest" @set-pre-requisites="setPreRequisites">
    <div class="grid grid-cols-2 gap-6">
      <div class="col-span-1">
        <BaseInput disabled v-model="form.title" v-model:error="formErrors.title" type="text" name="title"
          :label="$trans('supportCenter.feature.props.feature_request_title')" />
      </div>
      <div class="col-span-3 sm:col-span-1">
        <BaseSelect v-model="form.status" name="status" :label="$trans('supportCenter.feature.props.status')"
          :options="preRequisites.statuses" label-prop="label" value-prop="value" />
      </div>
      <div class="col-span-2">
        <BaseTextarea v-model="form.message" v-model:error="formErrors.message" name="message"
          :label="$trans('supportCenter.feature.props.message')" />
      </div>
    </div>
  </FormAction>
</template>

<script>
export default {
  name: 'FeatureRequestReplayForm',
}
</script>

<script setup>
import { onMounted, reactive } from 'vue'
import { useRoute } from 'vue-router'
import { cloneDeep } from '@core/utils'
import { getFormErrors } from '@core/helpers/action'

const route = useRoute()

const initForm = {
  title: '',
  status: '',
  message: '',
}

const initUrl = 'supportCenter/featureRequest/'
const formErrors = getFormErrors(initUrl)
const form = reactive({ ...initForm })
const preRequisites = reactive({})

const setForm = (data) => {
  Object.assign(initForm, {
    title: data.title,
    status: data.status.value,
    // message: data.message,
  })
  Object.assign(form, cloneDeep(initForm))
}

const setPreRequisites = (data) => {
  Object.assign(preRequisites, data)
}

</script>
