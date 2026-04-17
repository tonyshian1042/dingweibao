<template>
  <view class="content">
    <u-popup
      v-model="show"
      mode="center"
      :border-radius="20"
      closeable
      :mask-close-able="false"
      @close="close"
    >
      <view class="sms-popup">
        <image src="@/static/images/sms_tip.png" mode="widthFix" class="icon" />
        <view class="title">你的短信余额不足</view>
        <view class="desc">暂时无法发送短信,请充值后再补发</view>
        <view class="btn-view">
          <view class="btn" @tap="close">返回</view>
          <view class="btn recharge" @tap="toRecharge">去充值</view>
        </view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'smsPopup',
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
    open() {
      this.show = true
    },
    close() {
      this.show = false
    },
    toRecharge() {
      this.close()
      setTimeout(() => {
        this.$Router.push({
          name: 'recharge'
        })
      }, 50)
    }
  }
}
</script>

<style lang="scss" scoped>
.sms-popup {
  width: 90vw;
  padding: 30rpx;
  text-align: center;
  .icon {
    width: 168rpx;
    height: auto;
    margin: 40rpx auto 0;
  }
  .title {
    margin-top: 20rpx;
    font-size: 36rpx;
    font-weight: 600;
    color: #202123;
  }
  .desc {
    margin-top: 12rpx;
    font-size: 26rpx;
    font-weight: 400;
    color: #4f555b;
  }
  .btn-view {
    display: flex;
    align-items: center;
    margin-top: 50rpx;
    .btn {
      flex: 1;
      text-align: center;
      height: 80rpx;
      line-height: 80rpx;
      background: #ffffff;
      border-radius: 40rpx;
      border: 1rpx solid #e9e9e9;
      font-size: 32rpx;
      font-weight: 600;
      color: #202123;
    }
    .recharge {
      background: #fff1ef;
      border-radius: 40rpx;
      border: 1rpx solid #ffb6aa;
      margin-left: 20rpx;
      color: #ff5b4c;
    }
  }
}
</style>
