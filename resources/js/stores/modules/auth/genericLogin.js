import { mutations, actions, getters } from "@stores/global"
import * as Api from "@core/apis"
import * as Form from "@core/utils/form"

const initialState = () => ({
  initURL: "/app/generic-login",
  formErrors: {},
})

const genericLogin = {
  namespaced: true,
  state: initialState,
  modules: {},
  mutations: {
    ...mutations,

  },
  actions: {
    resetFormErrors: actions.resetFormErrors,
    sendOtp({ state, commit }, payload) {
      return Api.custom({
        url: state.initURL + "/send-otp",
        method: "POST",
        data: {
          domain: payload.form.domain,
          email: payload.form.email,
        },
      })
        .then((response) => {
          console.log(response);

          return response
        })
        .catch((error) => {
          console.log(error);

          commit("SET_FORM_ERRORS", Form.getErrors(error))
          throw error
        })
    },
    confirmOtp({ state, commit }, payload) {
      return Api.custom({
        url: state.initURL + "/confirm-otp",
        method: "POST",
        data: {
          domain: payload.form.domain,
          email: payload.form.email,
          otp: payload.form.otp,
          action: 'confirmOtp',
        },
      })
        .then((response) => {
          console.log(response);

          return response
        })
        .catch((error) => {
          console.log(error);

          commit("SET_FORM_ERRORS", Form.getErrors(error))
          throw error
        })
    }
  },
  getters: {
    ...getters,
  },
}

export default genericLogin
