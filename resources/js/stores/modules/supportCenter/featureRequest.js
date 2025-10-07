import * as Api from "@core/apis"
import * as Form from "@core/utils/form"
import { useToast } from "vue-toastification"
import { mutations, actions, getters } from "@stores/global"
import { list } from "postcss"

const toast = useToast()

const initialState = () => ({
    initURL: "/app/support/feature-requests",
    formErrors: {},
})

const featureRequest = {
    namespaced: true,
    state: initialState,
    modules: {},
    mutations: {
        ...mutations,
    },
    actions: {
        ...actions,

        async replayAdd({ state, commit }, payload) {
            await Api.custom({
                url: state.initURL + "/" + payload.uuid + "/replay",
                method: "POST",
                data: payload.form,
            })
                .then((response) => {
                    toast.success(response.message)
                })
                .catch((error) => {
                    commit("SET_FORM_ERRORS", Form.getErrors(error))
                    throw error
                })
        },
        async updateStatus({ state, commit }, payload) {
            return await Api.custom({
                url: state.initURL + '/' + payload.uuid + "/status",
                method: "PATCH",
                data: payload.form,
            })
            .then((response) => {  
                return response
                // toast.success(response.message)
            })
            .catch((error) => {
                commit("SET_FORM_ERRORS", Form.getErrors(error))
                throw error
            })
        },

        async updateReplay({ state, commit }, payload) {
            return await Api.custom({
                url: state.initURL + '/' + payload.uuid + "/replay",
                method: "PATCH",
                data: payload.form,
            })
            .then((response) => {   
                return response
            })
            .catch((error) => {
                throw error
            })
        },
        
        async removeReply({ state, commit }, payload) {
            return await Api.custom({
                url: state.initURL + '/' + payload.uuid + "/replay",
                method: "DELETE",
            })
            .then((response) => {   
                return response
            })
            .catch((error) => {
                throw error
            })
        },
    },
    getters: {
            ...getters,
        }
}

export default featureRequest
