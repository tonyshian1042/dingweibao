<template>
  <view class="content">
    <mescroll-body :up="upOption" @init="mescrollInit" @down="downCallback" @up="upCallback">
      <view class="header-view">
        <u-tabs
          :list="tabsList"
          :is-scroll="false"
          :current="tabsCurrent"
          active-color="#F33F3D"
          @change="tabsChange"
        ></u-tabs>
        <view class="header">
          <view class="left">
            <u-icon name="calendar" color="#F33F3D" size="30"></u-icon>
            <text class="text" @tap="openCalendar">{{ date || '筛选日期' }}</text>
            <view class="type" v-if="tabsCurrent == 2" @tap="msgTypeShow = true">
              <image src="@/static/images/filter_icon.png" class="filter" />
              <text>{{ msgType || '消耗类型' }}</text>
            </view>
          </view>
          <u-tag
            type="error"
            mode="light"
            shape="circle"
            border-color="#fff"
            text="重置"
            @click="reset"
            v-if="date || msgType"
          />
        </view>
      </view>
      <view class="list-view">
        <view class="list" v-for="(item, index) in list" :key="item.id">
          <view class="item">
            <view class="title">
              <text style="margin-right:12rpx">{{ item.title }}</text>
              <u-tag
                type="error"
                mode="plain"
                size="mini"
                shape="circle"
                :text="typeFilter(item.message_type)"
                v-if="item.type == 0"
              />
            </view>
            <text class="num" :class="{ plus: item.type == 1 }">{{ item.num }}元</text>
          </view>
          <view class="item">
            <text class="time">发送时间:{{ item.createtime }}</text>
            <text class="total">剩余额度 {{ item.surplus }}元</text>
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

    <u-popup
      v-model="msgTypeShow"
      mode="bottom"
      :border-radius="20"
      closeable
      :mask-close-able="false"
    >
      <view class="popup">
        <view class="title">消耗类型</view>
        <view
          class="msg-list"
          :class="{ active: msgTypeIndex == index }"
          v-for="(item, index) in msgTypeList"
          :key="index"
          @tap="selectMsgType(item)"
        >
          <text style="flex:1"> {{ item.name }}</text>
          <u-icon
            name="checkbox-mark"
            color="#f33f3d"
            size="30"
            v-if="msgTypeIndex == index"
          ></u-icon>
        </view>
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
      tabsList: [
        {
          value: '',
          name: '全部'
        },
        {
          value: '1',
          name: '充值'
        },
        {
          value: '0',
          name: '消耗'
        }
      ],
      // 消耗类型
      msgTypeList: [
        {
          value: '',
          label: '',
          name: '全部类型',
          checked: true
        },
        {
          value: '1',
          label: '订座',
          name: '订座短信',
          checked: false
        },
        {
          value: '2',
          label: '营销',
          name: '营销短信',
          checked: false
        }
      ],
      msgType: '',
      msgTypeIndex: 0,
      msgTypeShow: false,
      tabsCurrent: 0,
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
    typeFilter(type) {
      const message = this.msgTypeList.find(item => {
        return item.value == type
      })
      return message?.label || ''
    },
    /**
     * 切换类型
     */
    selectMsgType(data) {
      for (let i = 0; i < this.msgTypeList.length; i++) {
        if (this.msgTypeList[i].value == data.value) {
          this.msgTypeIndex = i
          this.msgType = this.msgTypeList[i].name
          break
        }
      }
      this.msgTypeShow = false
      this.mescroll.resetUpScroll()
    },
    tabsChange(index) {
      this.tabsCurrent = index
      this.list = []
      this.mescroll.resetUpScroll()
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
      this.msgType = ''
      this.msgTypeIndex = 0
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
          type: this.tabsList[this.tabsCurrent].value,
          message_type: this.msgTypeList[this.msgTypeIndex].value,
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
      .left {
        flex: 1;
        display: flex;
        align-items: center;
      }
      .text {
        margin-left: 12rpx;
      }
      .type {
        display: flex;
        align-items: center;
        margin-left: 37rpx;
        .filter {
          width: 22rpx;
          height: 22rpx;
          margin-right: 12rpx;
          z-index: 2;
        }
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
          display: flex;
          align-items: center;
        }
        .num {
          font-size: 28rpx;
          font-weight: 600;
          color: #636d8f;
        }
        .plus {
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
.popup {
  background: #f8f8f8;
  height: 70vh;
  .title {
    font-size: 32rpx;
    font-weight: 500;
    color: #202123;
    line-height: 100rpx;
    height: 100rpx;
    padding: 0 30rpx;
  }
  .msg-list {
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
</style>
