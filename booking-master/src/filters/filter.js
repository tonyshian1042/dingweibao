import { sexList } from '@/common'
/**
 *格式化时间
 *yyyy-MM-dd hh:mm:ss
 */
export function formatDate(time, fmt = 'yyyy/MM/dd hh:mm') {
  if (time === undefined || '') return
  const date = new Date(time.replace(/\-/g, '/'))
  if (/(y+)/.test(fmt)) {
    fmt = fmt.replace(RegExp.$1, (date.getFullYear() + '').substr(4 - RegExp.$1.length))
  }
  const o = {
    'M+': date.getMonth() + 1,
    'd+': date.getDate(),
    'h+': date.getHours(),
    'm+': date.getMinutes(),
    's+': date.getSeconds()
  }
  for (const k in o) {
    if (new RegExp(`(${k})`).test(fmt)) {
      const str = o[k] + ''
      fmt = fmt.replace(RegExp.$1, RegExp.$1.length === 1 ? str : padLeftZero(str))
    }
  }
  return fmt
}

function padLeftZero(str) {
  return ('00' + str).substr(str.length)
}

/*
 * 称呼
 */
export function formatSex(sex) {
  for (let i = 0; i < sexList.length; i++) {
    if (sexList[i].id == sex) {
      return sexList[i].name
    }
  }
  return ''
  // return '总'
}
