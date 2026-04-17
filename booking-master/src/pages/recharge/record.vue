<template>
  <view class="content">
    <mescroll-body :up="upOption" @init="mescrollInit" @down="downCallback" @up="upCallback">
      <view class="header-view">
        <view class="header">
          <u-icon name="calendar" color="#F33F3D" size="30"></u-icon>
          <text class="text" @tap="openCalendar">{{ date || '筛选日期' }}</text>
          <u-tag
            type="error"
            mode="light"
            shape="circle"
            border-color="#fff"
            text="重置"
            @click="reset"
            v-if="date"
          />
        </view>
      </view>
      <view class="list-view">
        <view class="list" v-for="(item, index) in list" :key="item.id">
          <view class="item">
            <text class="title">{{ item.title }}</text>
            <text class="num">{{ item.num }}</text>
          </view>
          <view class="item">
            <text class="time">发送时间:{{ item.createtime }}</text>
            <text class="total">剩余额度{{ item.surplus }}</text>
          </view>
        </view>
      </view>
    </mescroll-body>

    <!-- 选择日期 -->
    <tui-calendar
      ref="calendar"
      :type="2"
      :arrowType="2"
      minYear="2022"
      :maxYear="maxYear"
      minDate="2022-03-01"
      :initStartDate="startDate"
      :initEndDate="endDate"
      activeBgColor="#F33F3D"
      btnType="danger"
      isFixed
      lunar
      @change="calendarChange"
    ></tui-calendar>
  </view>
</template>

<script>
import MescrollMixin from '@/components/mescroll-body/mescroll-mixins.js'

export default {
  mixins: [MescrollMixin],
  data() {
    return {
      popupShow: false,
      //上拉加载配置
      upOption: {
        empty: {
          icon: '/static/images/empty_2.png'
        }
      },
      // 列表数据
      list: [],
      maxYear: new Date().getFullYear(),
      date: '', // 日期区间
      startDate: '',
      endDate: '',
      calendarShow: false
    }
  },
  onLoad() {},
  methods: {
    openCalendar() {
      this.$refs.calendar.show()
    },
    /**
     *  清除日期
     */
    reset() {
      this.startDate = ''
      this.endDate = ''
      this.date = ''
      this.mescroll.resetUpScroll()
    },
    /**
     * 选择日期
     */
    calendarChange(e) {
      this.startDate = e.startDate
      this.endDate = e.endDate
      this.date = `${e.startDate}~${e.endDate}`
      this.mescroll.resetUpScroll()
    },
    /**
     * 上拉加载
     */
    upCallback(page) {
      this.$apis
        .getSmsLog({
          page: page.num,
          size: page.size,
          type: '1', // 类型:0=消耗,1=充值
          message_type: '', // 充值类型:1=订座,2=营销
          start_time: this.startDate,
          end_time: this.endDate
        })
        .then(res => {
          if (res.code === 1) {
            let curPageData = res.data.list
            let curPageLen = curPageData.length
            let totalSize = res.data.total
            if (page.num == 1) this.list = []
            this.list = [...this.list, ...curPageData]
            this.mescroll.endBySize(curPageLen, totalSize)
          }
        })
        .catch(() => {
          this.mescroll.endErr()
        })
    }
  }
}
</script>

<style lang="scss" scoped>
.content /deep/ .mescroll-body {
  padding-bottom: 40rpx !important;
  overflow: initial;
}
.content {
  .header-view {
    position: sticky;
    top: 0;
    left: 0;
    width: 100%;
    .header {
      height: 80rpx;
      display: flex;
      align-items: center;
      padding: 0 30rpx;
      font-size: 24rpx;
      font-weight: 400;
      color: #202123;
      background: #fff;
      z-index: 100;
      .text {
        margin-left: 12rpx;
        flex: 1;
      }
    }
  }
  .list-view {
    .list {
      margin: 20rpx 30rpx;
      background: #ffffff;
      box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
      border-radius: 20rpx;
      padding: 30rpx;
      .item {
        display: flex;
        align-items: center;
        .title {
          flex: 1;
          font-size: 28rpx;
          font-weight: 600;
          color: #202123;
        }
        .num {
          font-size: 28rpx;
          font-weight: 600;
          color: #ff5b4c;
        }
        .time {
          margin-top: 9rpx;
          font-size: 24rpx;
          font-weight: 400;
          color: #9ea6b1;
          flex: 1;
        }
        .total {
          margin-top: 9rpx;
          font-size: 24rpx;
          font-weight: 400;
          color: #9ea6b1;
        }
      }
    }
  }
}
</style>
