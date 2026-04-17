import Vue from 'vue'
import App from './App'

import uView from 'uview-ui'
import { router, RouterMount } from './router'
import * as $apis from '@/api'
import $utils from '@/utils'
import store from './store'
import './filters'

Vue.use(uView)
Vue.use(router)

Vue.config.productionTip = false
Vue.prototype.$utils = $utils
Vue.prototype.$apis = $apis
Vue.prototype.$store = store
Vue.prototype.$getStore = () => {
  return new Promise(resolve => {
    $apis.getStoreInfo().then(res => {
      if (res.code === 1) {
        uni.setStorageSync('permission', res.data.rulelist)
        resolve(res.data)
      } else {
        resolve({})
      }
    })
  })
}

App.mpType = 'app'

const app = new Vue({
  store,
  ...App
})
//v1.3.5起 H5端 你应该去除原有的app.$mount();使用路由自带的渲染方式
// #ifdef H5
RouterMount(app, router, '#app')
// #endif

// #ifndef H5
app.$mount() //为了兼容小程序及app端必须这样写才有效果
// #endif
