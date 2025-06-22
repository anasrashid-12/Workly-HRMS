import * as Api from "@core/apis"
import * as Form from "@core/utils/form"
import { useToast } from "vue-toastification"
import { toQueryString } from "@core/helpers/array"
import { mutations, actions, getters } from "@stores/global"

const toast = useToast()

const initialState = () => ({
    initURL: "/app/notifications",
    notifications: {
        data: [],
        meta: {},
    },
    unreadCount: 0,
    formErrors: {},
})

const notification = {
    namespaced: true,
    state: initialState,
    modules: {},
    mutations: {
        ...mutations,
        SET_NOTIFICATIONS(state, payload) {
            state.notifications = payload
        },
        SET_UNREAD_COUNT(state, payload) {
            state.unreadCount = payload
        },
    },
    actions: {
        list({ state, commit }, payload) {
            return Api.list(state.initURL, payload.params)
                .then((response) => {
                    commit("SET_NOTIFICATIONS", response)
                    commit("SET_UNREAD_COUNT", response.meta.unreadCount)
                    return response
                })
                .catch((error) => {
                    Form.getErrors(error)
                    throw error
                })
        },
        async markAsRead({ state, commit }, payload) {
            await Api.custom({
                url: state.initURL + "/" + payload.uuid + "/mark-as-read",
                method: "POST",
            })
                .then((response) => {
                    commit("SET_UNREAD_COUNT", state.unreadCount - 1)
                    // toast.success(response.message)
                })
                .catch((error) => {
                    commit("SET_FORM_ERRORS", Form.getErrors(error))
                    throw error
                })
        },
        async markAllAsRead({ state, commit }) {
            await Api.custom({
                url: state.initURL + "/mark-all-as-read",
                method: "POST",
            })
                .then((response) => {
                    commit("SET_UNREAD_COUNT", 0)
                    // toast.success(response.message)
                })
                .catch((error) => {
                    commit("SET_FORM_ERRORS", Form.getErrors(error))
                    throw error
                })
        },
    },
    getters: {
        ...getters,
        notifications: (state) => state.notifications,
        unreadCount: (state) => state.unreadCount,
    },
}
export default notification
