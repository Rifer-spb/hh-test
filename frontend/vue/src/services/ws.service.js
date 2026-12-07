import store from '../store'

const wsService = {
  init() {
    const WS_URL = process.env.VUE_APP_WS_URL
    const protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://'
    const wshost = protocol + WS_URL + ':8082'
    return new WebSocket(wshost + '/?user=' + store.getters.getUser.id)
  }
};

export default wsService
