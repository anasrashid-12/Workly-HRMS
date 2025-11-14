<template>
  <FormAction :pre-requisites="true" @set-pre-requisites="setPreRequisites" :init-url="initUrl" :uuid="uuid"
    no-data-fetch action="updateStatus" :init-form="initForm" :form="form" :keep-adding="false"
    :after-submit="afterSubmit">
    <div class="grid grid-cols-3 gap-6">
      <div class="col-span-3 sm:col-span-1">
        <BaseSelect name="status" :label="$trans('global.select', {
          attribute: $trans('tenant.props.status'),
        })
          " :options="preRequisites.statuses" label-prop="label" value-prop="value" v-model="form.status"
          v-model:error="formErrors.status" />
      </div>
    </div>
  </FormAction>
</template>

<script>
export default {
  name: "TenantUpdateStatusForm",
}
</script>

<script setup>
import { reactive, inject } from "vue"
import { getFormErrors } from "@core/helpers/action"

const emit = defineEmits(["completed"])

const emitter = inject("emitter")

const props = defineProps({
  uuid: {
    type: String,
    default: "",
  },
  tenantStatus: {
    type: String,
    default: null,
  },
})

const initForm = {
  status: props.tenantStatus
    || "",
}

const initUrl = "tenant/"
const preRequisites = reactive({
  plans: [],
})

const formErrors = getFormErrors(initUrl)

const form = reactive({ ...initForm })

const setPreRequisites = (data) => {
  Object.assign(preRequisites, data)
}

const afterSubmit = () => {
  emit("completed")
  emitter.emit("listItems")
  form.status = props.tenantStatus;
}
</script>
