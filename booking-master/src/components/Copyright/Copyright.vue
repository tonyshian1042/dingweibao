<template>
  <view class="version" :style="{ color: textColor }"> {{ appName }}v{{ version }} </view>
</template>

<script>
import config from '@/config'
export default {
  name: 'Copyright',
  props: {
    textColor: {
      type: String,
      default: '#8c8c8c;'
    }
  },
  data() {
    return {
      version: config.version,
      appName: config.name
    }
  }
}
</script>

<style lang="scss" scoped>
.version {
  font-size: 24rpx;
  font-weight: 400;
  z-index: 2;
  text-align: center;
  width: 100%;
}
</style>
