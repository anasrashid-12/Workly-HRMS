import featureRequest from "./featureRequest"
import contactSupport from "./contactSupport"

const initialState = () => ({})

const supportCenter = {
    namespaced: true,
    state: initialState,
    modules: {
        featureRequest,
        contactSupport
    },
    mutations: {},
    actions: {},
    getters: {},
}
export default supportCenter
