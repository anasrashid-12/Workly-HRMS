import featureRequest from "./featureRequest"

const initialState = () => ({})

const supportCenter = {
    namespaced: true,
    state: initialState,
    modules: {
        featureRequest
    },
    mutations: {},
    actions: {},
    getters: {},
}
export default supportCenter
