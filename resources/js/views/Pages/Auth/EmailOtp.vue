<template>
    <GuestHeader :label="$trans('auth.login.email_otp_login')"></GuestHeader>

    <ParentTransition appear :visibility="true">
        <FormAction
            no-card
            no-action-button
            :init-url="initUrl"
            :init-form="initForm"
            :form="form"
            :action="getAction"
            stay-on
            :after-submit="afterSubmit"
        >
            <div class="space-y-6">
                <BaseInput
                    type="text"
                    leading-icon="fas fa-envelope"
                    v-model="form.email"
                    name="email"
                    :label="$trans('auth.password.props.email')"
                    v-model:error="formErrors.email"
                    :readonly="isOtpSent"
                    autofocus
                />

                <template v-if="isOtpSent">
                    <BaseInput
                        type="text"
                        leading-icon="fas fa-keyboard"
                        v-model="form.otp"
                        name="otp"
                        :label="$trans('auth.login.props.otp')"
                        v-model:error="formErrors.otp"
                    />
                </template>

                <BaseLink to="Login">{{
                    $trans("auth.login.login_title")
                }}</BaseLink>

                <div v-if="isOtpSent">
                    <BaseButton type="submit" block>{{
                        $trans("auth.login.verify_otp")
                    }}</BaseButton>
                </div>
                <div v-else>
                    <BaseButton type="submit" block>{{
                        $trans("auth.login.request_otp")
                    }}</BaseButton>
                </div>
            </div>
        </FormAction>
    </ParentTransition>
</template>

<script setup>
import { computed, ref, reactive } from "vue"
import { useStore } from "vuex"
import { useRoute, useRouter } from "vue-router"
import { getFormErrors } from "@core/helpers/action"

const store = useStore()
const route = useRoute()
const router = useRouter()

const initUrl = "auth/user/"
const formErrors = getFormErrors(initUrl)
const isOtpSent = ref(false)
const getAction = computed(() => {
    if (isOtpSent.value) {
        return "confirmOtp"
    } else {
        return "requestOtp"
    }
})

const initForm = {
    method: "email",
    email: "",
    otp: "",
}

const form = reactive({ ...initForm })

const afterSubmit = () => {
    if (isOtpSent.value) {
        Object.assign(form, initForm)
        router.push(route.query.ref ? route.query.ref : { name: "Dashboard" })
    } else {
        isOtpSent.value = true
    }
}
</script>
