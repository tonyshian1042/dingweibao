<template>
  <view class="header-content" @tap="toUser">
    <image :src="store.store_image" class="avatar" />
    <text class="name">{{ store.store_name }}</text>
  </view>
</template>

<script>
export default {
  name: 'Store',
  props: {
    store: {
      type: Object,
      default() {
        return {}
      }
    }
  },
  data() {
    return {}
  },
  methods: {
    toUser() {
      this.$Router.pushTab({
        name: 'user'
      })
    }
  }
}
</script>

<style lang="scss" scoped>
.header-content {
  display: flex;
  align-items: center;
  padding: 0 30rpx;
  .avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-right: 20rpx;
    background: #ffffff;
  }
  .name {
    font-size: 30rpx;
    font-weight: 600;
    color: #ffffff;
    position: relative;
    z-index: 2;
  }
}
</style>
