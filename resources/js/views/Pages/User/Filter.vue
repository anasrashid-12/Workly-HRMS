<template>
    <FilterForm
        :init-form="initForm"
        :form="form"
        :multiple="['roles']"
        @hide="emit('hide')"
    >
        <div class="grid grid-cols-3 gap-6">
            <div class="col-span-3 sm:col-span-1">
                <BaseInput
                    type="text"
                    v-model="form.name"
                    name="name"
                    :label="$trans('user.props.name')"
                />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseInput
                    type="text"
                    v-model="form.email"
                    name="email"
                    :label="$trans('user.props.email')"
                />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseInput
                    type="text"
                    v-model="form.username"
                    name="username"
                    :label="$trans('user.props.username')"
                />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseSelect
                    v-model="form.status"
                    name="status"
                    :label="$trans('user.status')"
                    :options="state.statuses"
                />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseSelect
                    multiple
                    v-model="form.roles"
                    name="role"
                    :label="$trans('config.role.role')"
                    label-prop="name"
                    value-prop="uuid"
                    :options="state.roles"
                />
            </div>
            <div class="col-span-3 sm:col-span-1">
                <BaseSwitch
                    vertical
                    v-model="form.withDirectPermission"
                    name="withDirectPermission"
                    :label="$trans('user.with_direct_permission')"
                />
            </div>
        </div>
    </FilterForm>
</template>

<script setup>
import { reactive, onMounted } from "vue"
import { useRoute } from "vue-router"

const route = useRoute()

const emit = defineEmits(["hide"])

const props = defineProps({
    preRequisites: {
        type: Object,
        default() {
            return {}
        },
    },
})

const initForm = {
    name: "",
    email: "",
    username: "",
    status: "",
    roles: [],
    withDirectPermission: false,
}

const form = reactive({ ...initForm })
const state = reactive({
    statuses: props.preRequisites.statuses,
    roles: props.preRequisites.roles,
})

const fetchData = reactive({
    isLoaded: route.query.roles ? false : true,
})

onMounted(async () => {
    fetchData.roles = route.query.roles ? route.query.roles.split(",") : []
})
</script>
