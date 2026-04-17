<template>
  <view class="tab-content">
    <u-subsection
      :list="list"
      :current="current"
      bg-color="#F8F8F8"
      inactive-color="#4F555B"
      active-color="#F33F3D"
      @change="change"
    ></u-subsection>
  </view>
</template>

<script>
export default {
  name: 'Tab',
  data() {
    return {
      current: 0,
      // type类型:1=午市,2=晚市
      list: [
        {
          type: 1,
          name: '午市',
          start: 10, // 开始时间
          end: 18, // 结束时间
          defaultTime: 12 // 默认时间
        },
        {
          type: 2,
          name: '晚市',
          start: 17, // 开始时间
          end: 25, // 结束时间
          defaultTime: 18 // 默认时间
        }
      ]
    }
  },
  created() {
    this.$emit('change', this.list[0]) // 默认
  },
  methods: {
    change(index) {
      this.$emit('change', this.list[index])
    }
  }
}
</script>

<style lang="scss">
.tab-content {
  padding: 0 30rpx 30rpx;
  background: #fff;
}
</style>
