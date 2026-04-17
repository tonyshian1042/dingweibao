<template>
  <!-- 取消预约弹窗 -->
  <u-popup v-model="show" mode="center" :border-radius="20" :mask-close-able="false">
    <view class="cancel-popup">
      <image src="@/static/images/book.png" mode="widthFix" class="icon" />
      <view class="title">确认取消该预约?</view>
      <view class="desc">取消后将无法恢复,你可以在“我的-订座历史”查看相关信息</view>
      <view class="btn-view">
        <view class="btn" @tap="close">返回</view>
        <view class="btn cancel" @tap="confirmCancel">确认取消</view>
      </view>
    </view>
  </u-popup>
</template>

<script>
export default {
  name: 'cancelBook',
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
    /**
     * 确认取消预约
     */
    confirmCancel() {
      this.$emit('cancel')
    }
  }
}
</script>

<style lang="scss" scoped>
// 取消预约弹窗
.cancel-popup {
  padding: 30rpx;
  width: 90vw;
  text-align: center;
  .icon {
    width: 168rpx;
    height: 168rpx;
    margin: 0 auto;
  }
  .title {
    margin-top: 20rpx;
    font-size: 36rpx;
    font-weight: 600;
    color: #202123;
  }
  .desc {
    margin: 12rpx auto 0;
    font-size: 26rpx;
    font-weight: 400;
    color: #4f555b;
    line-height: 39rpx;
    width: 60%;
  }
  .btn-view {
    display: flex;
    align-items: center;
    margin-top: 60rpx;
    .btn {
      flex: 1;
      height: 80rpx;
      background: #ffffff;
      border-radius: 40rpx;
      border: 1rpx solid #e9e9e9;
      font-size: 32rpx;
      font-weight: 600;
      color: #202123;
      line-height: 80rpx;
    }
    .cancel {
      margin-left: 30rpx;
      background: #fff1ef;
      color: #ff5b4c;
      border: 1rpx solid #ffb6aa;
    }
  }
}
</style>
