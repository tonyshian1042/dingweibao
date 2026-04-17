<template>
  <view class="content">
    <u-popup v-model="show" mode="center" :border-radius="20" closeable :mask-close-able="false">
      <view class="popup">
        <image src="@/static/images/recharge_success.png" class="icon" />
        <view class="title">订位成功</view>
        <view class="number">座位号: {{ detail.seat_type }} - {{ detail.seat_name }}</view>
        <view class="top-view">
          <view class="block" style="width:45%">
            <view class="label">客户名称</view>
            <view class="value name u-line-1">
              {{ detail.book_name }}{{ detail.sex | formatSex }}
            </view>
          </view>
          <view class="block" style="width:52%;margin-left:3%">
            <view class="label">预订时间</view>
            <view class="value">{{ detail.book_time | formatDate }}</view>
          </view>
        </view>
        <view class="block">
          <view class="label">预订手机号码</view>
          <view class="value">
            <text class="phone" :class="{ none: !detail.mobile }">
              {{ detail.mobile || '无手机号' }}
            </text>
            <block v-if="detail.mobile">
              <u-tag
                text="已发短信"
                type="warning"
                shape="circle"
                size="mini"
                mode="dark"
                v-if="detail.is_message == '1'"
              />
              <u-tag text="未发短信" type="info" shape="circle" size="mini" mode="dark" v-else />
            </block>
          </view>
        </view>
        <view class="block remark-view" style="margin-bottom:0">
          <view class="label">备注</view>
          <view class="remark" :class="{ none: !detail.remark }">
            {{ detail.remark || '无备注' }}
          </view>
        </view>
        <view class="btn-view">
          <view class="btn" @tap="close">完成</view>
          <view class="btn copy" @tap="copy">
            <image src="@/static/images/copy_icon_1.png" class="copy-icon" />
            <text>复制客户信息</text>
          </view>
        </view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'bookSuccess',
  props: {
    detail: {
      type: Object,
      default() {
        return {}
      }
    }
  },
  data() {
    return {
      show: false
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
  methods: {
    /**
     * 复制客户信息
     */
    copy() {
      this.$utils.copyBookInfo(this.detail)
    },
    open() {
      this.show = true
    },
    close() {
      this.show = false
    }
  }
}
</script>

<style lang="scss" scoped>
.popup {
  width: 88vw;
  border-radius: 20rpx;
  padding: 30rpx;
  background: #f8f8f8;
  .icon {
    width: 168rpx;
    height: 168rpx;
    margin: 0 auto;
  }
  .title {
    font-weight: 500;
    text-align: center;
    color: #202123;
    font-weight: 600;
    font-size: 36rpx;
  }
  .number {
    font-size: 36rpx;
    font-weight: 600;
    color: #f33f3d;
    // height: 100rpx;
    // line-height: 100rpx;
    text-align: center;
    padding: 40rpx 0;
  }
  .top-view {
    display: flex;
    align-items: center;
    .block {
      // flex: 1;
      &:first-child {
        // margin-right: 20rpx;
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
.btn-view {
  display: flex;
  align-items: center;
  margin-top: 50rpx;
  .btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 88rpx;
    background: #ffffff;
    border-radius: 40rpx;
    font-size: 30rpx;
    font-weight: 500;
    color: #ff5b4c;
  }
  .copy {
    color: #fff;
    margin-left: 20rpx;
    background: #f33f3d;
    .copy-icon {
      width: 36rpx;
      height: 36rpx;
      margin-right: 10rpx;
    }
  }
}
</style>
