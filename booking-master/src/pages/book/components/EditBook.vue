<template>
  <view class="content">
    <!-- 新增、编辑预约信息 -->
    <u-popup v-model="show" mode="bottom" :border-radius="20" :mask-close-able="false">
      <view class="book-edit-popup">
        <view class="title">编辑订位信息</view>
        <view class="block" @tap="seatShow = true">
          <view class="label seat">
            座位号: {{ book.seat_type }} - {{ book.seat_name }}({{ market.name }})
          </view>
          <u-icon name="arrow-right" color="#9EA6B1" size="30"></u-icon>
        </view>
        <view class="block">
          <view class="label">客户名称:</view>
          <input
            v-model="book.book_name"
            placeholder-style="color: #c0c4cc"
            class="input"
            type="text"
            placeholder="请填写姓"
            @input="nameCheck"
          />
          <view class="sex-view">
            <view
              class="sex"
              :class="{ active: item.checked }"
              v-for="(item, index) in sexList"
              :key="item.id"
              @tap="selectSex(item.id)"
            >
              {{ item.name }}
            </view>
          </view>
        </view>
        <view class="block">
          <view class="label">预订人数:</view>
          <input
            v-model="book.book_member"
            placeholder-style="color: #c0c4cc"
            :maxlength="3"
            class="input"
            type="text"
            placeholder="请填写人数"
            @input="numberCheck"
          />
          <text style="margin-left:20rpx">人</text>
        </view>
        <view class="block">
          <view class="label">预订时间:</view>
          <u-input
            v-model="book.format_time"
            class="input"
            type="select"
            placeholder="请选择预订时间"
            @click="openTimePicker"
          />
        </view>
        <view class="block">
          <view class="label">预订手机号码:</view>
          <input
            v-model="book.mobile"
            placeholder-style="color: #c0c4cc"
            class="input"
            type="text"
            :maxlength="11"
            placeholder="请填写手机号码"
            @input="mobileCheck"
          />
        </view>
        <view class="tips">
          填写手机号可以及时发送短信提醒用户,短信余额不足或不填写不会发送
        </view>
        <view class="block textarea">
          <view class="label" style="margin-top:14rpx">备注:</view>
          <u-input
            v-model="book.remark"
            class="input"
            type="textarea"
            :auto-height="false"
            :fixed="true"
            :clearable="false"
            :maxlength="20"
            placeholder="请填写备注,最长20个字(可选)"
          />
        </view>
        <view class="btn-view">
          <view class="cancel" @tap="close">取消</view>
          <view class="confirm" @tap="confirm">保存</view>
        </view>
      </view>
    </u-popup>
    <u-select
      v-model="showDateTime"
      mode="mutil-column"
      :list="timeList"
      :default-value="defaultTimeArr"
      :title="market.name"
      confirm-color="#f33f3d"
      @confirm="timeConfirm"
    ></u-select>

    <u-popup
      v-model="seatShow"
      mode="bottom"
      :border-radius="20"
      closeable
      :mask-close-able="false"
      @open="getBookList"
    >
      <view class="seat-popup">
        <view class="title">更换其他空余座位号</view>
        <scroll-view scroll-y class="scroll-box" @scrolltolower="getMoreList">
          <view class="list-view">
            <view
              class="list"
              :class="{ active: seatIndex == index }"
              v-for="(item, index) in seatList"
              :key="item.id"
              @tap="selectSeat(item, index)"
            >
              <text class="u-line-1" style="flex:1">
                {{ item.seat_type }} - {{ item.seat_name }}
              </text>
              <u-icon
                name="checkbox-mark"
                color="#f33f3d"
                size="30"
                v-if="seatIndex == index"
              ></u-icon>
            </view>
          </view>
          <view class="load-more">
            <u-loadmore :status="status" v-if="!noData" />
          </view>
        </scroll-view>
      </view>
    </u-popup>
  </view>
</template>

<script>
import { sexList } from '@/common'
let page = 1
export default {
  name: 'editBook',
  props: {
    info: {
      type: Object,
      default() {
        return {}
      }
    },
    // 早晚市
    market: {
      type: Object,
      default() {
        return {}
      }
    },
    date: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      seatShow: false,
      showDateTime: false,
      timeList: [[], []],
      defaultTimeArr: [], // 时间选择器默认选中
      sexList,
      show: false,
      book: {}, // 预约数据
      status: 'loading',
      noData: false,
      seatList: [],
      seatIndex: null
    }
  },
  watch: {
    info: {
      handler(val) {
        this.book = this.$u.deepClone(val)
      },
      deep: true,
      immediate: true
    },
    'book.sex': {
      handler(val) {
        if (!val) return
        for (let i = 0; i < this.sexList.length; i++) {
          if (this.sexList[i].id == val) {
            this.sexList[i].checked = true
          } else {
            this.sexList[i].checked = false
          }
        }
      },
      immediate: true
    },
    show: {
      handler(newVal) {
        this.$store.dispatch('tabBarConfig', {
          page: 'book',
          name: this.$options.name,
          show: newVal
        })
      },
      immediate: true
    }
  },
  methods: {
    nameCheck(e) {
      const val = e.target.value.replace(/[\d]/g, '')
      this.$nextTick(() => {
        this.book.book_name = val
      })
    },
    mobileCheck(e) {
      const val = e.target.value.replace(/^0|[^\d]|[.]/g, '')
      if (val.length > 11) return
      this.$nextTick(() => {
        this.book.mobile = val
      })
    },
    numberCheck(e) {
      const val = e.target.value.replace(/^0|[^\d]|[.]/g, '')
      if (val.length >= 4) return
      this.$nextTick(() => {
        this.book.book_member = val
      })
    },
    getTimeRange() {
      const { start, end, defaultTime } = this.market
      const timeRange = this.$utils.getTimeRange(start, end)
      this.timeList = timeRange
      const defaultTimeArr = [0, 0]
      let selectedHour = defaultTime
      let selectedMin = '00'
      if (this.book.book_time) {
        const date = new Date(this.book.book_time.replace(/\-/g, '/')) // iOS转一下格式2022-02-02转为2022/02/02
        selectedHour = date.getHours() < 10 ? `0${date.getHours()}` : date.getHours()
        selectedMin = date.getMinutes() < 10 ? `0${date.getMinutes()}` : date.getMinutes()
      }
      // 时间选择器默认选中
      for (let i = 0; i < timeRange[0].length; i++) {
        if (timeRange[0][i].value == selectedHour) {
          defaultTimeArr[0] = i
          break
        }
      }
      for (let i = 0; i < timeRange[1].length; i++) {
        if (timeRange[1][i].value == selectedMin) {
          defaultTimeArr[1] = i
          break
        }
      }
      this.defaultTimeArr = defaultTimeArr
    },
    /**
     * 切换座位
     */
    selectSeat(data, index) {
      this.seatIndex = index
      this.seatShow = false
      this.book.id = data.id
      this.book.seat_name = data.seat_name
      this.book.seat_type = data.seat_type
      this.$forceUpdate()
    },
    openTimePicker() {
      this.showDateTime = true
    },
    selectSex(id) {
      this.sexList.forEach(item => {
        if (item.id == id) {
          // item.checked = !item.checked
          item.checked = true
        } else {
          item.checked = false
        }
      })
    },
    open() {
      this.book = this.$u.deepClone(this.info)
      this.getTimeRange()
      this.show = true
    },
    close() {
      this.show = false
      this.showDateTime = false
      this.seatIndex = null
      this.sexList.forEach(item => {
        item.checked = false
      })
      this.sexList[0].checked = true
    },
    confirm() {
      let val = this.sexList.find(item => item.checked)
      this.book.sex = val ? val.id : ''
      this.$emit('confirm', this.book)
    },
    /**
     * 选择时间
     */
    timeConfirm(e) {
      this.book.format_time = `${e[0].value}:${e[1].value}`
    },
    getBookList() {
      const date = new Date(this.date.replace(/\-/g, '/')) // iOS转一下格式2022-02-02转为2022/02/02
      const month = date.getMonth() + 1 < 10 ? `0${date.getMonth() + 1}` : date.getMonth() + 1
      const format_date = `${date.getFullYear()}-${month}-${date.getDate()}`
      page = 1
      this.status = 'loading'
      this.noData = false
      this.$apis
        .getBookList({
          page: page,
          date: format_date,
          type: this.market.type // 1=午市,2=晚上
        })
        .then(res => {
          if (res.code === 1) {
            page++
            const list = res.data.list
            if (list.length) {
              const newList = list.filter(item => {
                return !item.is_book && !item.is_lock
              })
              this.seatList = newList
            }
            this.status = 'loadmore'
            if (list.length === res.data.total) {
              this.status = 'nomore'
            }
            if (list.length === 0) {
              this.noData = true
            }
          }
        })
    },
    /**
     * 获取更多列表
     */
    getMoreList() {
      if (this.status !== 'loadmore') {
        return
      }
      this.status = 'loading'
      const date = new Date(this.date.replace(/\-/g, '/')) // iOS转一下格式2022-02-02转为2022/02/02
      const month = date.getMonth() + 1 < 10 ? `0${date.getMonth() + 1}` : date.getMonth() + 1
      const format_date = `${date.getFullYear()}-${month}-${date.getDate()}`
      this.$apis
        .getBookList({
          page: page,
          date: format_date,
          type: this.market.type // 1=午市,2=晚上
        })
        .then(res => {
          if (res.code === 1) {
            const list = res.data.list
            if (list.length) {
              const newList = list.filter(item => {
                return !item.is_book && !item.is_lock
              })
              this.seatList = [...this.seatList, ...newList]
              this.seatList.map(item => {
                item.checked = false
              })
            }
            if (this.seatList.length === res.data.total) {
              //没有更多数据
              this.status = 'nomore'
              return
            }
            page++
            this.status = 'loadmore'
          }
        })
    }
  }
}
</script>

<style lang="scss" scoped>
// 新增、编辑座位
.book-edit-popup {
  width: 100%;
  background: #f8f8f8;
  border-radius: 20rpx;
  padding: 30rpx 30rpx 40rpx;
  height: 88vh;
  .title {
    font-size: 30rpx;
    font-weight: 500;
    color: #202123;
    margin: 0 10rpx 30rpx;
  }
  .block {
    background: #ffffff;
    border-radius: 20rpx;
    display: flex;
    align-items: center;
    padding: 24rpx 30rpx;
    margin-bottom: 20rpx;
    .label {
      font-size: 30rpx;
      font-weight: 400;
      color: #4f555b;
      flex-shrink: 0;
      margin-right: 100rpx;
    }
    .seat {
      font-size: 36rpx;
      font-weight: bold;
      color: #202123;
      flex: 1;
    }
    .input {
      width: 100%;
      flex: 1;
      flex-shrink: 0;
      min-height: 70rpx;
    }
    .sex-view {
      display: flex;
      align-items: center;
      .sex {
        margin-left: 10rpx;
        width: 106rpx;
        height: 56rpx;
        line-height: 56rpx;
        text-align: center;
        background: #f8f8f8;
        border-radius: 28rpx;
        font-size: 28rpx;
        font-weight: 600;
        color: #4f555b;
      }
      .active {
        background: #f33f3d;
        color: #fff;
        transition: all 0.25s;
      }
    }
  }
  .tips {
    color: #9ea6b1;
    font-weight: 500;
    font-size: 24rpx;
    margin: 0 20rpx 14rpx;
  }
  .textarea {
    align-items: flex-start;
  }
  ::v-deep {
    textarea {
      height: 100rpx !important;
    }
  }
  .btn-view {
    display: flex;
    align-items: center;
    position: absolute;
    bottom: 40rpx;
    left: 30rpx;
    width: calc(100% - 60rpx);
    .cancel,
    .confirm {
      text-align: center;
      flex: 1;
      height: 80rpx;
      background: #ffffff;
      border-radius: 73rpx;
      font-size: 30rpx;
      font-weight: 500;
      color: #ff5b4c;
      line-height: 80rpx;
    }
    .confirm {
      background: #f33f3d;
      color: #fff;
      margin-left: 20rpx;
    }
  }
}
.seat-popup {
  background: #f8f8f8;
  .title {
    font-size: 32rpx;
    font-weight: 500;
    color: #202123;
    line-height: 100rpx;
    height: 100rpx;
    padding: 0 30rpx;
  }
  .scroll-box {
    box-sizing: border-box;
    height: 60vh;
    position: relative;
    .list {
      line-height: 110rpx;
      height: 110rpx;
      padding: 0 30rpx;
      font-size: 32rpx;
      font-weight: 400;
      color: #202123;
      background: #fff;
      position: relative;
      display: flex;
      align-items: center;
      &:last-child {
        &:before {
          height: 0;
        }
      }
      &:before {
        content: '';
        position: absolute;
        bottom: 0;
        height: 1px;
        background: #e9e9e9;
        left: 30rpx;
        width: calc(100% - 60rpx);
      }
    }
    .active {
      color: #f33f3d;
      transition: all 0.25s;
    }
  }
}
.load-more {
  height: 80rpx;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
