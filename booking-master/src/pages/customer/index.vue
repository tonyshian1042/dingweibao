<template>
  <view class="placeholder">
    <view class="card">
      <image src="@/static/images/empty_3.png" class="icon" mode="aspectFit" />
      <view class="title">老客唤醒</view>
      <view class="subtitle">功能正在全力升级中</view>
      <view class="hint">敬请期待</view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'customer'
}
</script>

<style lang="scss" scoped>
.placeholder {
  min-height: 100vh;
  background: #f5f5f7;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60rpx 40rpx;
}
.card {
  width: 100%;
  max-width: 620rpx;
  background: #fff;
  border-radius: 24rpx;
  box-shadow: 0 6rpx 24rpx rgba(0, 0, 0, 0.06);
  padding: 80rpx 40rpx;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.icon {
  width: 220rpx;
  height: 220rpx;
  margin-bottom: 40rpx;
  opacity: 0.85;
}
.title {
  font-size: 40rpx;
  font-weight: 600;
  color: #202123;
  margin-bottom: 16rpx;
}
.subtitle {
  font-size: 30rpx;
  color: #f33f3d;
  font-weight: 500;
  margin-bottom: 12rpx;
}
.hint {
  font-size: 26rpx;
  color: #9ea6b1;
}
</style>
