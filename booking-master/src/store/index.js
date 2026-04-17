import Vue from 'vue'
import Vuex from 'vuex'
Vue.use(Vuex)
export default new Vuex.Store({
  state: {
    bookPagePopup: {},
    seatPagePopup: {},
    customerPagePopup: {}
  },
  mutations: {
    TABBAR_CONFIG(state, data) {
      const newState = state[`${data.page}PagePopup`]
      newState[data.name] = data.show
      for (const key in newState) {
        const show = newState[key]
        if (show === true) {
          uni.hideTabBar()
          return
        }
      }
      uni.showTabBar()
    }
  },
  actions: {
    tabBarConfig({ commit }, data) {
      commit('TABBAR_CONFIG', data)
    }
  }
})
