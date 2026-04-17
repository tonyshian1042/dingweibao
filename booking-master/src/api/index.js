import { http } from '@/api/service.js'

// 通用请求方法middleware 演示。文档：https://www.quanzhan.co/luch-request/guide/3.x/#middleware
export const login = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/login',
    data,
    custom: {
      loadingText: '正在登录'
    }
  })
}

export const getSeatList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_seat_list',
    data,
    custom: {
      loading: false
    }
  })
}

export const getSmsCode = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_send',
    data,
    custom: {
      loadingText: '正在发送'
    }
  })
}

export const delSeat = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seat_delete',
    data,
    custom: {
      loadingText: '正在删除'
    }
  })
}

export const seatUpdate = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seat_update',
    data,
    custom: {
      loadingText: '正在保存'
    }
  })
}

export const addSeat = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seat_add',
    data,
    custom: {
      loadingText: '正在新增'
    }
  })
}

export const getBookLog = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_book_log',
    data,
    custom: {
      loading: false
    }
  })
}

export const getSmsLog = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_message_log',
    data,
    custom: {
      loading: false
    }
  })
}

export const getBookList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_book_list',
    data,
    custom: {
      loading: false
    }
  })
}

// 修改预约
export const bookUpdate = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/book_update',
    data,
    custom: {
      loadingText: '正在保存'
    }
  })
}

// 取消预约
export const cancelBook = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/book_delete',
    data,
    custom: {
      loadingText: '正在取消'
    }
  })
}

// 新增预约
export const addBook = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/book_add',
    data,
    custom: {
      loadingText: '正在保存'
    }
  })
}

// 获取门店信息
export const getStoreInfo = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_store_info',
    data,
    custom: {
      loading: false
    }
  })
}

// 获取配置
export const getConfig = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_config',
    data,
    custom: {
      loading: false
    }
  })
}

// 补发预约短信
export const sendBookMessage = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/send_book_message',
    data,
    custom: {
      loadingText: '正在发送'
    }
  })
}

// 支付短信
export const payMessage = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/message_pay',
    data,
    custom: {
      loadingText: '请稍候'
    }
  })
}

// 获取openid
export const getOpenid = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_openid',
    data,
    custom: {
      loadingText: '请稍候'
    }
  })
}

// 锁定解锁座位
export const lockSeat = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seat_lock',
    data,
    custom: {
      loadingText: '请稍候'
    }
  })
}

// 获取预约统计列表
export const getCustomerList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_customer_list',
    data,
    custom: {
      loading: false
    }
  })
}

// 发送营销短信
export const sendSaleMessage = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/send_sale_message',
    data,
    custom: {
      loadingText: '正在发送'
    }
  })
}

// 短信营销记录列表
export const getMessageSaleLog = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_message_sale_log',
    data,
    custom: {
      loading: false
    }
  })
}

// 获取店铺短信模板列表
export const storeMessageList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/store_message_list',
    data,
    custom: {
      loading: false
    }
  })
}

// 获取座位分类+座位列表
export const seatcateAllList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seatcate_all_list',
    data,
    custom: {
      loading: false
    }
  })
}

// 新增座位分类
export const addSeatCategory = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seatcate_add',
    data,
    custom: {
      loadingText: '正在新增'
    }
  })
}

// 删除座位分类
export const delSeatCategory = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seatcate_del',
    data,
    custom: {
      loadingText: '正在删除'
    }
  })
}

// 获取座位分类
export const getCatagory = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/seatcate_add',
    data,
    custom: {
      loading: false
    }
  })
}

// 获取店铺短信模板列表
export const getTemplateList = (data = {}) => {
  return http.middleware({
    method: 'POST', // 必须大写
    url: '/get_temp_promote_list',
    data,
    custom: {
      loading: false
    }
  })
}
