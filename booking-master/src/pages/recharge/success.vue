<template>
  <view class="content">
    <image src="@/static/images/recharge_success.png" mode="widthFix" class="icon" />
    <view class="title">短信充值成功</view>
    <view class="tip">3秒后自动跳转到我的门店</view>
    <view class="button" @tap="back">返回我的门店</view>
  </view>
</template>

<script>
export default {
  data() {
    return {
      isAgree: false,
      timer: null
    }
  },
  onLoad() {
    this.timer = setInterval(() => {
      this.back()
    }, 3000)
  },
  onUnload() {
    clearInterval(this.timer)
  },
  methods: {
    back() {
      this.$Router.replaceAll({
        name: 'book'
      })
    }
  }
}
</script>

<style lang="scss" scoped>
.content {
  text-align: center;
  padding-top: 138rpx;
  .icon {
    width: 168rpx;
    height: 168rpx;
    margin: 0 auto;
  }
  .title {
    margin-top: 49rpx;
    font-size: 36rpx;
    font-weight: 600;
    color: #202123;
  }
  .tip {
    margin-top: 10rpx;
    font-size: 28rpx;
    font-weight: 400;
    color: #4f555b;
  }
  .button {
    width: 458rpx;
    height: 80rpx;
    line-height: 80rpx;
    background: #f33f3d;
    border-radius: 80rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30rpx;
    font-weight: 600;
    color: #ffffff;
    margin: 165rpx auto 0;
  }
}
</style>
