<template>
  <view>
    <u-toast ref="uToast" z-index="10745" />
    <u-modal
      v-model="modalShow"
      content="是否确认删除？"
      z-index="10745"
      show-cancel-button
      async-close
      @confirm="delSeat"
    ></u-modal>
    <u-popup
      v-model="show"
      mode="center"
      :border-radius="20"
      closeable
      :mask-close-able="false"
      @close="close"
    >
      <view class="seat-popup">
        <view class="title">当前座位信息</view>
        <view class="number">座位号：{{ detail.categoryName }} - {{ detail.name }}</view>
        <view class="top-view">
          <view class="block" style="width:45%">
            <view class="label">座位区域</view>
            <view class="value u-line-1">{{ detail.categoryName }}</view>
          </view>
          <view class="block" style="width:52%;margin-left:3%">
            <view class="label">座位名称</view>
            <view class="value u-line-1">{{ detail.name }}</view>
          </view>
        </view>
        <view class="block">
          <view class="label">容纳人数</view>
          <view class="value">{{ detail.member_num }}人</view>
        </view>
        <view class="block remark-view">
          <view class="label">备注</view>
          <view class="remark" :class="{ none: detail.remark === '' }">
            {{ detail.remark || '无备注' }}
          </view>
        </view>
        <view class="btn-view">
          <view class="del" @tap="modalShow = true">删除</view>
          <view class="edit" @tap="edit">修改信息</view>
        </view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'seatDetail',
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
      modalShow: false,
      show: false
    }
  },
  watch: {
    show: {
      handler(newVal) {
        this.$store.dispatch('tabBarConfig', {
          page: 'seat',
          name: this.$options.name,
          show: newVal
        })
      },
      immediate: true
    }
  },
  methods: {
    edit() {
      this.$emit('edit')
    },
    open() {
      this.show = true
    },
    close() {
      // this.$emit('refresh')
      this.$emit('close')
      this.show = false
    },
    delSeat() {
      this.$apis
        .delSeat({
          ids: this.detail.id
        })
        .then(res => {
          if (res.code === 1) {
            this.close()
            this.$emit('refresh')
            this.modalShow = false
            setTimeout(() => {
              this.$refs.uToast.show({
                title: '删除成功',
                position: 'bottom',
                type: 'success'
              })
            }, 250)
          } else {
            this.$refs.uToast.show({
              title: res.msg,
              position: 'bottom',
              type: 'error'
            })
          }
        })
    }
  }
}
</script>

<style lang="scss" scoped>
.seat-popup {
  width: 88vw;
  background: #f8f8f8;
  border-radius: 20rpx;
  padding: 30rpx;
  .title {
    font-size: 30rpx;
    font-weight: 500;
    color: #202123;
  }
  .number {
    font-size: 36rpx;
    font-weight: 600;
    color: #202123;
    margin: 20rpx 0 0;
    border-top: 1px solid #e9e9e9;
    padding: 40rpx 0;
    text-align: center;
  }
  .top-view {
    display: flex;
    align-items: center;
    .block {
      &:first-child {
        // margin-right: 20rpx;
      }
    }
  }
  .block {
    margin-bottom: 20rpx;
    background: #ffffff;
    border-radius: 20rpx;
    padding: 36rpx 30rpx;
    height: 168rpx;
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
  .btn-view {
    display: flex;
    align-items: center;
    margin-top: 40rpx;
    .del,
    .edit {
      text-align: center;
      flex: 1;
      height: 80rpx;
      background: #ffffff;
      border-radius: 73rpx;
      font-size: 30rpx;
      font-weight: 500;
      color: #ff5b4c;
      line-height: 80rpx;
    }
    .edit {
      background: #f33f3d;
      color: #fff;
      margin-left: 20rpx;
    }
  }
}
</style>
