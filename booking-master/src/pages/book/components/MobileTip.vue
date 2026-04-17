<template>
  <view class="content">
    <u-popup v-model="show" mode="center" :border-radius="20" closeable :mask-close-able="false">
      <view class="popup">
        <image src="@/static/images/mobile_icon.png" mode="widthFix" class="icon" />
        <view class="title">你没有填写电话</view>
        <view class="desc">没有保留顾客电话无法发送订位短信哦～</view>
        <view class="btn-view">
          <view class="btn" @tap="close">我知道了</view>
        </view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'MobileTip',
  data() {
    return {
      show: false
    }
  },
  methods: {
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
  }
}
</style>
