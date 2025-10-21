<template>
  <GuestHeader :label="$trans('auth.login.login_title')"></GuestHeader>

  <ParentTransition appear :visibility="true">
    <FormAction no-card no-action-button :stay-on="true" :init-url="initUrl" :init-form="initForm" :form="form"
      :action="getAction" :after-submit="afterSubmit">
      <div class="space-y-6">
        <BaseInput type="text" leading-icon="fas fa-globe" v-model="form.domain" name="domain"
          :label="$trans('auth.generic.props.subdomain')" v-model:error="formErrors.domain" autofocus
          :readonly="isOtpSent" />

        <BaseInput type="text" leading-icon="fas fa-envelope" v-model="form.email" name="email"
          :label="$trans('auth.login.props.email_or_username')" v-model:error="formErrors.email"
          :readonly="isOtpSent" />

        <template v-if="isOtpSent">
          <BaseInput type="text" leading-icon="fas fa-keyboard" v-model="form.otp" name="otp"
            :label="$trans('auth.login.props.otp')" v-model:error="formErrors.otp" />
        </template>

        <BaseButton type="submit" block>
          <template v-if="isOtpSent">
            {{ $trans("auth.login.verify_otp") }}
          </template>
          <template v-else>
            {{ $trans("auth.generic.get_otp_email") }}
          </template>
        </BaseButton>
      </div>
    </FormAction>
  </ParentTransition>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from "vue"
import { useStore } from "vuex"
import { useRoute, useRouter } from "vue-router"
import { getFormErrors, getConfig } from "@core/helpers/action"

const route = useRoute()
const router = useRouter()
const store = useStore()

const isOtpSent = ref(false);

const initUrl = "auth/genericLogin/"
const formErrors = getFormErrors(initUrl)


const initForm = {
  email: "",
  domain: "tenant1",
  otp: null,
}

const getAction = computed(() => {
  return isOtpSent.value ? "confirmOtp" : "sendOtp";
})

const form = reactive({ ...initForm })

const formReset = () => {
  Object.assign(form, initForm)
  isOtpSent.value = false;
}
onMounted(async () => {
  await store.dispatch("auth/user/setCSRF")
})

const afterSubmit = (response) => {

  if (response.status == "success") {
    if (isOtpSent.value) {
      if (response.loginUrl) {
        window.location.href = response.loginUrl;
      }
    } else {
      isOtpSent.value = true;
    }
  }
  // router.push(route.query.ref ? route.query.ref : { name: "Dashboard" })
}
</script>
