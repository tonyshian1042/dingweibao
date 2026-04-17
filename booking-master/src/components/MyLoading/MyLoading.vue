<template>
  <view class="loading_box" v-if="show">
    <u-loading mode="circle" size="50" color="#F33F3D"></u-loading>
  </view>
</template>

<script>
export default {
  name: 'MyLoading',
  data() {
    return {
      show: true
    }
  },
  methods: {
    close() {
      setTimeout(() => {
        this.show = false
      }, 500)
    }
  }
}
</script>

<style>
.loading_box {
  width: 100vw;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  background: #fff;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 999999;
}
</style>
