<template>
  <view class="content">
    <mescroll-body :up="upOption" @init="mescrollInit" @down="downCallback" @up="upCallback">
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
      <view class="list-view">
        <view class="list" v-for="(item, index) in list" :key="item.id" @tap="showDetail(item)">
          <view class="item">
            <text class="title">发送时间：{{ item.createtime }}</text>
            <u-icon name="arrow-right" color="#9EA6B1" size="24"></u-icon>
          </view>
          <view class="name">{{ item.temp_promote }}</view>
          <view class="total">发送人数：{{ item.customer_total }}人</view>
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

    <!-- 详情 -->
    <u-popup v-model="popupShow" mode="bottom" :border-radius="20" closeable>
      <view class="popup-view">
        <view class="title">发送记录查看</view>
        <view class="block">
          <view class="name">使用模版：{{ currentData.temp_promote }}</view>
          <view class="desc">{{ currentData.message_content }}</view>
        </view>
        <view class="block">
          <view class="name">发送给以下客户：</view>
          <view class="desc">{{ currentData.customer_text }}</view>
        </view>
        <view class="btn" @tap="sendAgain">再次编辑</view>
      </view>
    </u-popup>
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
      calendarShow: false,
      currentData: {}
    }
  },
  onLoad() {},
  methods: {
    /**
     * 再次发送
     */
    sendAgain() {
      let selectArr = []
      const ids = this.currentData.ids.split(',')
      const names = this.currentData.customer_text.split(',')
      ids.forEach((item, index) => {
        selectArr.push({
          id: item,
          name: names[index] ? names[index] : ''
        })
      })
      this.$Router.push({
        name: 'sendSms',
        params: {
          data: selectArr
        }
      })
    },
    /**
     * 查看详情
     */
    showDetail(data) {
      this.currentData = data
      this.popupShow = true
    },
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
        .getMessageSaleLog({
          page: page.num,
          size: page.size,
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
  .header {
    position: sticky;
    top: 0;
    left: 0;
    width: 100%;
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
          color: rgba(158, 166, 177, 1);
          font-size: 24rpx;
        }
      }
      .name {
        margin-top: 14rpx;
        font-size: 30rpx;
        font-weight: 500;
        color: #202123;
      }
      .total {
        margin-top: 9rpx;
        font-size: 24rpx;
        font-weight: 400;
        color: #f33f3d;
      }
    }
  }
}
/deep/ .u-drawer__scroll-view {
  background: #f8f8f8;
  padding-bottom: 110rpx;
}
.popup-view {
  width: 100%;
  background: #f8f8f8;
  border-radius: 20rpx;
  padding: 30rpx;
  height: 77vh;
  .title {
    font-size: 30rpx;
    font-weight: 500;
    color: #202123;
    margin: 0 10rpx 30rpx;
  }
  .block {
    border-radius: 20rpx;
    background: #ffffff;
    padding: 30rpx;
    margin-bottom: 30rpx;
  }
  .name {
    color: #202123;
    font-weight: 500;
    font-size: 30rpx;
  }
  .desc {
    color: #636d8f;
    font-weight: 500;
    font-size: 24rpx;
    margin-top: 10rpx;
  }
  .btn {
    position: fixed;
    bottom: 30rpx;
    left: 20rpx;
    width: calc(100% - 40rpx);
    margin-top: 60rpx;
    height: 80rpx;
    line-height: 80rpx;
    border-radius: 80px;
    background: #ffffff;
    text-align: center;
    color: #ff5b4c;
    font-weight: 500;
    font-size: 30rpx;
  }
}
</style>
