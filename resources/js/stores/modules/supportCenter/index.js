import featureRequest from "./featureRequest"

const initialState = () => ({})

const supportCenter = {
    namespaced: true,
    state: initialState,
    modules: {
        featureRequest
    },
    mutations: {},
    actions: {
        // replayAdd: featureRequest.actions.replayAdd,
    },
    getters: {},
}
export default supportCenter
