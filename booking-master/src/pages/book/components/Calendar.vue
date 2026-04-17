<template>
  <view class="calendar-content">
    <view class="calendar-view">
      <view class="title">{{ selectDay }} 订座</view>
      <view class="calendar">
        <view class="left">
          <view class="item" v-for="(item, index) in weeks" :key="index">
            <view class="week">{{ item.week }}</view>
            <view
              class="number"
              :class="{ active: item.date === selectDay }"
              @tap="clickWeek(item)"
            >
              {{ item.day }}
            </view>
          </view>
        </view>
        <view class="right" @tap="openCalendar">
          <u-icon name="calendar" color="#f33f3d" size="50"></u-icon>
        </view>
      </view>
    </view>

    <!-- 选择日期 -->
    <tui-calendar
      ref="calendar"
      :type="1"
      :arrowType="2"
      :minYear="2022"
      :minDate="today"
      maxDate="2030-01-01"
      :initStartDate="selectDay"
      activeBgColor="#F33F3D"
      btnType="danger"
      isFixed
      lunar
      @hide="hide"
      @change="calendarChange"
    ></tui-calendar>
  </view>
</template>

<script>
export default {
  name: 'calendar',
  data() {
    return {
      show: false,
      today: '', // 今天
      selectDay: '', // 当前选择的日期，默认当天
      weeks: []
    }
  },
  watch: {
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
  created() {
    this.getWeeks(new Date())
    const today = this.formatDate(new Date())
    this.today = today.date
    this.selectDay = today.date
    this.$emit('updateDate', this.selectDay)
  },
  methods: {
    hide() {
      this.show = false
    },
    close() {
      this.show = false
      this.$refs.calendar.hide()
    },
    openCalendar() {
      this.show = true
      this.$refs.calendar.show()
    },
    /**
     * 点击日期
     */
    clickWeek(week) {
      this.selectDay = week.date
      this.$emit('updateDate', this.selectDay)
    },
    /**
     * 选择日期
     */
    calendarChange(e) {
      const date = `${e.result}`
      this.selectDay = date
      this.getWeeks(new Date(date))
      this.$emit('updateDate', this.selectDay)
      this.close()
    },
    /**
     * 获取周
     * @param {String} dateTime 时间，默认当天
     */
    getWeeks(dateTime) {
      const weeks = []
      const time = dateTime.getTime()
      for (let i = 0; i < 7; i++) {
        const date = new Date(time + i * 24 * 3600 * 1000)
        let weekTime = this.formatDate(date)
        weeks.push(weekTime)
      }
      this.weeks = weeks
    },
    /**
     * 日期格式化
     */
    formatDate(datetime) {
      const year = datetime.getFullYear()
      let month = datetime.getMonth() + 1
      month = month <= 9 ? `0${month}` : month
      let day = datetime.getDate()
      day = day <= 9 ? `0${day}` : day
      const date = `${year}-${month}-${day}`
      const week = ['日', '一', '二', '三', '四', '五', '六'][datetime.getDay()]
      return {
        date,
        week,
        day
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.calendar-view {
  position: relative;
  z-index: 2;
  background: #fff;
  border-radius: 20rpx 20rpx 0rpx 0rpx;
  padding: 30rpx;
  margin-top: 30rpx;
  .title {
    font-size: 36rpx;
    font-weight: 600;
    color: #202123;
  }
  .calendar {
    display: flex;
    align-items: center;
    margin-top: 20rpx;
  }
  .left {
    flex-shrink: 0;
    flex: 1;
    display: flex;
    align-items: center;
    margin-right: 20rpx;
    .item {
      flex: 1;
      text-align: center;
    }
    .week {
      font-size: 22rpx;
      font-weight: 400;
      color: #9ea6b1;
    }
    .number {
      font-size: 28rpx;
      font-weight: 600;
      color: #4f555b;
      width: 56rpx;
      height: 56rpx;
      line-height: 56rpx;
      background: #f8f8f8;
      border-radius: 34rpx;
      text-align: center;
      margin: 18rpx auto 0;
    }
    .active {
      background: #f33f3d;
      box-shadow: 0rpx 4rpx 4rpx 0rpx #ff9c9b;
      border-radius: 28rpx;
      color: #fff;
      transition: all 0.25s;
    }
  }
  .right {
    width: 96rpx;
    height: 96rpx;
    background: #fff6f6;
    border-radius: 10rpx;
    border: 2rpx solid #ffd2d2;
    display: flex;
    align-items: center;
    justify-content: center;
  }
}
</style>
