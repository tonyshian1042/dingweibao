import { formatSex, formatDate } from '@/filters/filter.js'

/* 加载框 */
const showLoading = (title = '加载中') => {
  uni.showLoading({
    title,
    /* 该值项目统一即可，不需要传参设置 */
    mask: true
  })
}

/**
 * 获取时间段（午市晚市）,小时是一个小时为间隔，分钟是15分钟为间隔
 * @param {String,Number} startTime
 * @param {String,Number} endTime
 */
const getTimeRange = (startTime, endTime) => {
  let timeRange = [[], []]
  let hours = []
  let minutes = [
    {
      value: '00',
      label: '00分'
    },
    {
      value: '15',
      label: '15分'
    },
    {
      value: '30',
      label: '30分'
    },
    {
      value: '45',
      label: '45分'
    }
  ]
  for (let i = startTime; i < endTime; i++) {
    if (i < 10) {
      hours.push({
        value: `0${i}`,
        label: `0${i}时`
      })
    } else {
      if (i == 24) {
        hours.push({
          value: '00',
          label: '00时'
        })
      } else {
        hours.push({
          value: i,
          label: i + '时'
        })
      }
    }
  }
  timeRange[0] = hours
  timeRange[1] = minutes
  return timeRange
}

/**
 * 权限控制
 * 权限:1=订位管理,2=座位管理,3=历史订座,4=短信明细,5=短信充值,6=短信模板,7=拨打电话
 */
const withoutPermission = (type = 1) => {
  let permission = uni.getStorageSync('permission')
  if (Array.isArray(permission)) {
    permission = permission.map(Number) // 转为数字数组
  } else {
    permission = []
  }
  const p = permission.includes(Number(type))
  if (p === false) {
    uni.showModal({
      title: '提示',
      content: '你没有该权限！',
      confirmText: '知道了', // 确认按钮文字
      showCancel: false, // 是否显示取消按钮，默认为 true
      confirmColor: '#F33F3D'
    })
    return true
  } else {
    return false
  }
}

// 复制客户信息
const copyBookInfo = (deatil = {}) => {
  if (Object.keys(deatil).length == 0) return
  const {
    seat_type,
    seat_name,
    book_name,
    sex,
    book_member,
    book_time,
    mobile,
    is_message,
    remark
  } = deatil
  const time = formatDate(book_time)
  const day = '日一二三四五六'.charAt(new Date(time).getDay())
  const sexName = formatSex(sex)
  uni.setClipboardData({
    data: `【新订座】\n座位号：${seat_type} - ${seat_name}\n客户名称：${book_name}${sexName}\n人数：${book_member}\n时间：${time} (周${day})\n手机：${mobile ||
      '未填写手机'}${
      mobile ? (is_message == '1' ? '(已发短信)' : '(未发短信)') : ''
    }\n备注：${remark || '无备注'}`,
    success() {
      uni.showToast({
        title: '客户信息已复制到剪切板',
        icon: 'none'
      })
    }
  })
}

const makePhoneCall = phoneNumber => {
  uni.makePhoneCall({
    phoneNumber
  })
}

export default {
  showLoading,
  getTimeRange,
  withoutPermission,
  copyBookInfo,
  makePhoneCall
}
