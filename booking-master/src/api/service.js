import Request from 'luch-request'
import CONFIG from '@/config'

const getTokenStorage = () => {
  let token = ''
  try {
    token = uni.getStorageSync('token')
  } catch (e) {}
  return token
}

const http = new Request()
http.setConfig(config => {
  /* 设置全局配置 */
  config.baseURL = CONFIG.baseUrl
  config.header = {
    ...config.header
  }
  config.custom = {
    loading: true // 是否使用loading
  }
  return config
})

/* 请求之前拦截器。可以使用async await 做异步操作 */
http.interceptors.request.use(
  config => {
    config.header = {
      ...config.header,
      token: getTokenStorage()
    }
    /**
     * custom {Object} - 自定义参数
     */
    if (config.custom.loading) {
      uni.showLoading({
        title: config.custom.loadingText || '加载中',
        mask: true
      })
    }
    /*
    if (!token) { // 如果token不存在，return Promise.reject(config) 会取消本次请求
      return Promise.reject(config)
    }
 */
    return config
  },
  config => {
    return Promise.reject(config)
  }
)

/* 请求之后拦截器。可以使用async await 做异步操作  */
http.interceptors.response.use(
  async response => {
    // console.log(response);
    switch (response.data.code) {
      case 3:
        // 登录已过期
        uni.showToast({
          title: '登录已过期',
          icon: 'none',
          mask: true
        })
        uni.clearStorageSync()
        uni.redirectTo({
          url: '/pages/login/index'
        })
        break
    }
    if (response.config.custom.loading) {
      uni.hideLoading()
    }
    if (response.statusCode !== 200) {
      // 服务端返回的状态码不等于200，则reject()
      return Promise.reject(response.data)
    }
    return response.data
  },
  response => {
    // TON-63: normalize rejection payload.
    // Previously rejected with raw response.data — which could be HTML
    // (ThinkPHP error page), undefined (network failure), or binary.
    // Callers without .catch() got unhandled rejections that surfaced
    // as mystery page errors (e.g. TON-61's stray "#333;").
    if (response.config && response.config.custom && response.config.custom.loading) {
      uni.hideLoading()
    }
    const status = response.statusCode
    if (status === 500) {
      uni.showToast({
        title: '服务器错误,请联系管理员',
        icon: 'none',
        mask: true
      })
    }
    const looksLikeApiError =
      response.data && typeof response.data === 'object' && 'code' in response.data
    const err = looksLikeApiError
      ? response.data
      : { code: -1, msg: `HTTP ${status || 'network error'}`, status }
    return Promise.reject(err)
  }
)

export { http }
