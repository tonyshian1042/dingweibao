<template>
  <view class="content">
    <mescroll-body @init="mescrollInit" @down="downCallback" @up="upCallback">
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
        <view class="list" @tap="showBookDetail(item)" v-for="(item, index) in list" :key="item.id">
          <view class="top">
            <text class="title">{{ item.seat_type }} - {{ item.seat_name }}</text>
            <text class="name u-line-1">{{ item.book_name }}{{ item.sex | formatSex }}</text>
            <view class="icon">
              <u-icon name="arrow-right" color="#9EA6B1" size="22"></u-icon>
            </view>
          </view>
          <view class="desc">
            <u-tag
              text="有备注"
              type="warning"
              shape="circle"
              size="mini"
              mode="dark"
              v-if="item.remark"
            />
            <u-tag
              text="未发短信"
              type="info"
              shape="circle"
              size="mini"
              mode="dark"
              v-if="item.mobile && item.is_message != '1'"
            />
          </view>
          <view class="bottom">
            <text class="time">预订时间:{{ item.book_time | formatDate }}</text>
            <text class="count">预约人数:{{ item.book_member }}人</text>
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
      minDate="2022-03-01"
      :initStartDate="startDate"
      :initEndDate="endDate"
      activeBgColor="#F33F3D"
      btnType="danger"
      isFixed
      lunar
      @change="calendarChange"
    ></tui-calendar>
    <!-- 订位信息弹窗 -->
    <u-popup v-model="bookShow" mode="center" :border-radius="20" closeable>
      <view class="book-popup">
        <view class="title">当前订位信息</view>
        <view class="number">座位号: {{ bookDetail.seat_type }} - {{ bookDetail.seat_name }}</view>
        <view class="top-view">
          <view class="block" style="width:45%">
            <view class="label">客户名称</view>
            <view class="value name u-line-1">
              {{ bookDetail.book_name }}{{ bookDetail.sex | formatSex }}
            </view>
          </view>
          <view class="block" style="width:52%">
            <view class="label">预订时间</view>
            <view class="value">{{ bookDetail.book_time | formatDate }}</view>
          </view>
        </view>
        <view class="block">
          <view class="label">预订手机号码</view>
          <view class="value">
            <text class="phone" :class="{ none: !bookDetail.mobile }">
              {{ bookDetail.mobile || '无手机号' }}
            </text>
            <block v-if="bookDetail.mobile">
              <u-tag
                text="已发短信"
                type="warning"
                shape="circle"
                size="mini"
                mode="dark"
                v-if="bookDetail.is_message == '1'"
              />
              <u-tag text="未发短信" type="info" shape="circle" size="mini" mode="dark" v-else />
            </block>
          </view>
        </view>
        <view class="block remark-view" style="margin-bottom:0">
          <view class="label">备注</view>
          <view class="remark" :class="{ none: !bookDetail.remark }">
            {{ bookDetail.remark || '无备注' }}
          </view>
        </view>
        <view class="copy-view" @tap="copy">
          <image src="@/static/images/copy_icon.png" class="icon" />
          <text>复制客户信息</text>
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
      // 列表数据
      list: [],
      date: '', // 日期区间
      startDate: '',
      endDate: '',
      bookShow: false,
      bookDetail: {}
    }
  },
  onLoad() {},
  methods: {
    /**
     * 复制客户信息
     */
    copy() {
      this.$utils.copyBookInfo(this.bookDetail)
    },
    openCalendar() {
      this.$refs.calendar.show()
    },
    /**
     * 详情
     */
    showBookDetail(e) {
      this.bookShow = true
      this.bookDetail = e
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
        .getBookLog({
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
      .top {
        display: flex;
        align-items: center;
        .title {
          font-size: 28rpx;
          font-weight: 600;
          color: #202123;
          margin-right: 10rpx;
        }
        .name {
          font-size: 28rpx;
          font-weight: 600;
          color: #636d8f;
          flex: 1;
        }
        .icon {
          flex-shrink: 0;
          margin-left: 10rpx;
        }
      }
      .desc {
        margin-top: 11rpx;
        line-height: 1;
        ::v-deep {
          .u-tag {
            margin-right: 10rpx;
          }
        }
      }
      .bottom {
        display: flex;
        align-items: center;
        margin-top: 20rpx;
        font-size: 24rpx;
        font-weight: 400;
        color: #9ea6b1;
        .time {
          flex: 1;
        }
      }
    }
  }
  .book-popup {
    width: 88vw;
    background: #f8f8f8;
    border-radius: 20rpx;
    padding: 30rpx;
    .title {
      font-size: 30rpx;
      font-weight: 500;
      color: #202123;
    }
    .number {
      font-size: 36rpx;
      font-weight: 600;
      color: #202123;
      margin: 20rpx 0 0;
      border-top: 1px solid #e9e9e9;
      padding: 40rpx 0;
      text-align: center;
    }
    .top-view {
      display: flex;
      align-items: center;
      .block {
        &:first-child {
          margin-right: 3%;
        }
      }
    }
    .block {
      margin-bottom: 20rpx;
      background: #ffffff;
      border-radius: 20rpx;
      padding: 30rpx 20rpx;
      .label {
        font-size: 26rpx;
        font-weight: 400;
        color: #4f555b;
      }
      .value {
        margin-top: 15rpx;
        font-size: 32rpx;
        font-weight: 500;
        color: #4f555b;
        line-height: 1;
      }
      .name {
        text-align: left;
      }
      .phone {
        margin-right: 12rpx;
      }
      .remark {
        font-size: 32rpx;
        font-weight: 500;
        color: #ff6a00;
        line-height: 39rpx;
        margin-top: 15rpx;
      }
      .none {
        color: #9ea6b1;
      }
    }
    .remark-view {
      height: auto !important;
    }
    .copy-view {
      display: inline-flex;
      margin: 50rpx auto 10rpx;
      transform: translateX(-50%);
      margin-left: 50%;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 24rpx;
      color: #636d8f;
      .icon {
        width: 32rpx;
        height: 32rpx;
        margin-right: 10rpx;
      }
    }
  }
}
</style>
