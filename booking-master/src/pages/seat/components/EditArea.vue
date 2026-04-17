<template>
  <view class="eait-area">
    <u-toast ref="uToast" z-index="10745" />
    <u-popup
      v-model="show"
      mode="bottom"
      z-index="10745"
      :border-radius="20"
      :mask-close-able="false"
      closeable
      @open="getList"
      @close="close"
    >
      <view class="popup-view">
        <view class="title">区域管理</view>
        <view class="input-view" v-if="isAdd">
          <u-input
            style="flex:1"
            class="input"
            type="text"
            v-model="addName"
            :clearable="false"
            :custom-style="customStyle"
            placeholder="请输入如大厅、包房、大厅C区"
          />
          <view class="btn-view">
            <view class="btn" @tap="cancel">取消</view>
            <view class="btn confirm" @tap="addArea">确定</view>
          </view>
        </view>
        <view class="add-view" v-else @tap="isAdd = true">
          <u-icon name="plus" color="#F33F3D" size="30"></u-icon>
          <text>快捷创建座位区域</text>
        </view>

        <scroll-view scroll-y style="height:75vh">
          <view class="list-view">
            <view class="list" v-for="(item, index) in area" :key="item.id">
              <view class="name u-line-1">{{ item.name }}</view>
              <view class="close" @tap="delArea(item.id)">
                <u-icon name="close" color="#4F555B" size="30"></u-icon>
              </view>
            </view>
          </view>
        </scroll-view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'editArea',
  data() {
    return {
      show: false,
      area: [],
      customStyle: {
        flex: 1,
        height: '110rpx'
      },
      addName: '',
      isAdd: false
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
    close() {
      this.show = false
      this.cancel()
    },
    open() {
      this.show = true
    },
    cancel() {
      this.isAdd = false
      this.addName = ''
    },
    /**
     * 新增区域
     */
    addArea() {
      if (this.$u.test.isEmpty(this.addName)) {
        this.$refs.uToast.show({
          title: '请输入区域名称',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      this.$apis
        .addSeatCategory({
          name: this.addName
        })
        .then(res => {
          if (res.code === 1) {
            this.$refs.uToast.show({
              title: '新增成功',
              position: 'bottom',
              type: 'success'
            })
            this.addName = ''
            this.getList()
            this.$emit('refresh')
          } else {
            this.$refs.uToast.show({
              title: res.msg,
              position: 'bottom',
              type: 'error'
            })
          }
        })
    },
    /**
     * 删除区域
     */
    delArea(id) {
      const _this = this
      uni.showModal({
        title: '提示',
        content: '确认删除该区域？',
        success(res) {
          if (res.confirm) {
            _this.$apis
              .delSeatCategory({
                seatcate_id: id
              })
              .then(res => {
                if (res.code === 1) {
                  _this.$refs.uToast.show({
                    title: '删除成功',
                    position: 'bottom',
                    type: 'success'
                  })
                  _this.getList()
                  _this.$emit('refresh')
                } else {
                  _this.$refs.uToast.show({
                    title: res.msg,
                    position: 'bottom',
                    type: 'error'
                  })
                }
              })
          }
        }
      })
    },
    getList() {
      this.$apis.seatcateAllList().then(res => {
        if (res.code === 1) {
          const list = res.data?.list || []
          let area = []
          list.map(item => {
            area.push({
              id: item.id,
              name: item.name
            })
          })
          this.area = area
        }
      })
    }
  }
}
</script>

<style lang="scss" scoped>
.popup-view {
  background: #f8f8f8;
  border-radius: 20rpx 20rpx 0 0;
  .title {
    height: 100rpx;
    line-height: 100rpx;
    font-size: 32rpx;
    font-weight: 500;
    color: #202123;
    padding: 0 30rpx;
  }
  .input-view {
    display: flex;
    align-items: center;
    height: 110rpx;
    background: #ffffff;
    border-radius: 20rpx;
    padding: 30rpx;
    margin: 0 20rpx 20rpx;
    .btn-view {
      display: flex;
      align-items: center;
      .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 106rpx;
        height: 56rpx;
        background: #f8f8f8;
        border-radius: 56rpx;
        font-size: 28rpx;
        font-weight: 600;
        color: #f33f3d;
      }
      .confirm {
        margin-left: 10rpx;
        color: #fff;
        background: #f33f3d;
      }
    }
  }
  .add-view {
    height: 110rpx;
    background: #ffffff;
    border-radius: 20rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30rpx;
    font-weight: 500;
    color: #4f555b;
    margin: 0 20rpx 20rpx;
    text {
      margin-left: 20rpx;
    }
  }
  .list {
    width: 100%;
    height: 110rpx;
    background: #ffffff;
    display: flex;
    align-items: center;
    padding: 0 30rpx;
    position: relative;
    &:last-child {
      &:after {
        height: 0;
      }
    }
    &:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 30rpx;
      width: calc(100% - 60rpx);
      height: 1px;
      background: #e9e9e9;
    }
    .name {
      font-size: 32rpx;
      font-weight: 500;
      color: #202123;
      flex: 1;
    }
    .close {
      padding: 20rpx;
    }
  }
}
</style>
