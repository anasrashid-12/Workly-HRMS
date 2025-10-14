import { mutations, actions, getters } from '@stores/global'
import * as Api from '@core/apis'
import * as Form from '@core/utils/form'
import { useToast } from 'vue-toastification'
const toast = useToast()

const initialState = () => ({
  initURL: '/app/support/contacts',
  formErrors: {},
})

const contactSupport = {
  namespaced: true,
  state: initialState,
  modules: {},
  mutations: {
    ...mutations,
  },
  actions: {
    ...actions,
    async addReply({ state, commit }, payload) {
      await Api.custom({
        url: state.initURL + '/' + payload.uuid + '/reply',
        method: 'POST',
        data: payload.form,
      })
        .then((response) => {
          toast.success(response.message)
        })
        .catch((error) => {
          commit('SET_FORM_ERRORS', Form.getErrors(error))
          throw error
        })
    },
    async updateReply({ state, commit }, payload) {
      return await Api.custom({
        url: state.initURL + '/' + payload.uuid + '/reply',
        method: 'PATCH',
        data: payload.form,
      })
        .then((response) => {
          return response
        })
        .catch((error) => {
          commit('SET_FORM_ERRORS', Form.getErrors(error))
          throw error
        })
    },
    async removeReply({ state, commit }, payload) {
      return await Api.custom({
        url: state.initURL + '/' + payload.uuid + '/reply',
        method: 'DELETE',
      })
        .then((response) => {
          return response
        })
        .catch((error) => {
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
        })
        .catch((error) => {
          commit("SET_FORM_ERRORS", Form.getErrors(error))
          throw error
        })
    },
  },
  getters: {
    ...getters,
  },
}

export default contactSupport
