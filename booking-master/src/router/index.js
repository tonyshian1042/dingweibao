import { RouterMount, createRouter } from 'uni-simple-router'

//初始化
const router = createRouter({
  platform: process.env.VUE_APP_PLATFORM,
  h5: {
    paramsToQuery: true,
    loading: false,
    vueRouterDev: false,
    useUniConfig: true
  },
  debugger: false,
  encodeURI: false,
  routes: ROUTES //路由表
})
//全局路由前置守卫
router.beforeEach((to, from, next) => {
  const isAuth = to.meta.requiresAuth
  const hasToken = uni.getStorageSync('token')
  if (hasToken) {
    next()
  } else {
    // 没有登录

    // 需要登录权限
    if (isAuth) {
      next({
        name: 'login',
        NAVTYPE: 'replace'
      })
    } else {
      // 不需要登录权限
      next()
    }
  }
})
// 全局路由后置守卫
router.afterEach((to, from) => {})

export { router, RouterMount }

export default router
