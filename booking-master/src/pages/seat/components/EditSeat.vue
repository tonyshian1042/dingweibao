<template>
  <view>
    <u-toast ref="uToast" z-index="10745" />
    <u-popup
      v-model="show"
      mode="bottom"
      z-index="10745"
      :border-radius="20"
      :mask-close-able="false"
      @open="isOpen"
    >
      <view class="seat-edit-popup">
        <view class="title">编辑座位信息</view>
        <view class="block" @tap="openAreaPopup">
          <view class="label">所属区域:</view>
          <view class="name" style="color: #c0c4cc" v-if="seat.categoryId == undefined">
            请选择所属区域
          </view>
          <view class="name" v-else>{{ seat.categoryName }}</view>
          <u-icon name="arrow-right" color="#9EA6B1" size="24"> </u-icon>
        </view>
        <view class="block">
          <view class="label">座位名称:</view>
          <u-input v-model="seat.name" class="input" type="text" placeholder="如A14、C3，平安房" />
        </view>
        <view class="block">
          <view class="label">容纳人数:</view>
          <u-input
            v-model="seat.member_num"
            :custom-style="customStyle"
            class="input"
            type="text"
            placeholder="请填写人数,如12-15"
          />
          <text style="margin-left:20rpx">人</text>
        </view>
        <view class="block textarea">
          <view class="label" style="margin-top:14rpx">备注:</view>
          <u-input
            v-model="seat.remark"
            class="input"
            type="textarea"
            :auto-height="false"
            :fixed="true"
            :clearable="false"
            :maxlength="20"
            placeholder="请填写备注,最长20个字(可选)"
          />
        </view>
        <view class="btn-view">
          <view class="cancel" @tap="close">取消</view>
          <view class="confirm" @tap="save">保存</view>
        </view>
      </view>
    </u-popup>

    <SelectArea ref="selectArea" :categoryId="seat.categoryId" @confirm="confirmSelectArea" />
  </view>
</template>

<script>
import SelectArea from './SelectArea'
export default {
  name: 'editSeat',
  components: {
    SelectArea
  },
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
      show: false,
      seat: {},
      areaPopupShow: true,
      customStyle: ''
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
    },
    open() {
      this.show = true
    },
    isOpen() {
      this.seat = this.$u.deepClone(this.detail)
    },
    confirmSelectArea(detail) {
      this.$set(this.seat, 'categoryId', detail.id)
      this.$set(this.seat, 'categoryName', detail.name)
    },
    openAreaPopup() {
      this.$refs.selectArea.open()
    },
    save() {
      // 没有id即为新增
      if (this.seat.id) {
        this.$apis
          .seatUpdate({
            id: this.seat.id,
            name: this.seat.name,
            seatcate_id: this.seat.categoryId,
            type: this.seat.type,
            member_num: this.seat.member_num,
            remark: this.seat.remark
          })
          .then(res => {
            if (res.code === 1) {
              this.close()
              this.$refs.uToast.show({
                title: '保存成功',
                position: 'bottom',
                type: 'success'
              })
              this.$emit('refresh', this.seat)
            } else {
              this.$refs.uToast.show({
                title: res.msg,
                position: 'bottom',
                type: 'error'
              })
            }
          })
      } else {
        if (this.$u.test.isEmpty(this.seat.categoryId)) {
          this.$refs.uToast.show({
            title: '请选择座位区域',
            position: 'bottom',
            type: 'error'
          })
          return
        }
        if (this.$u.test.isEmpty(this.seat.name)) {
          this.$refs.uToast.show({
            title: '请填写座位名称',
            position: 'bottom',
            type: 'error'
          })
          return
        }
        this.$apis
          .addSeat({
            seatcate_id: this.seat.categoryId,
            name: this.seat.name,
            type: this.seat.type,
            member_num: this.seat.member_num,
            remark: this.seat.remark
          })
          .then(res => {
            if (res.code === 1) {
              this.close()
              this.$refs.uToast.show({
                title: '新增成功',
                position: 'bottom',
                type: 'success'
              })
              this.$emit('refresh')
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
}
</script>

<style lang="scss" scoped>
.seat-edit-popup {
  width: 100%;
  background: #f8f8f8;
  border-radius: 20rpx;
  padding: 30rpx;
  height: 90vh;
  .title {
    font-size: 30rpx;
    font-weight: 500;
    color: #202123;
    margin: 0 10rpx 30rpx;
  }
  .block {
    min-height: 110rpx;
    background: #ffffff;
    border-radius: 20rpx;
    display: flex;
    align-items: center;
    padding: 20rpx 30rpx;
    margin-bottom: 20rpx;
    .name {
      flex: 1;
      font-size: 30rpx;
      font-weight: 500;
      color: #202123;
    }
    .label {
      font-size: 30rpx;
      font-weight: 400;
      color: #4f555b;
      flex-shrink: 0;
      width: 200rpx;
    }
    .input {
      width: 100%;
      flex: 1;
      flex-shrink: 0;
    }
    .seat {
      font-size: 36rpx;
      font-weight: bold;
      color: #202123;
    }
  }
  .textarea {
    align-items: flex-start;
  }
  ::v-deep {
    textarea {
      height: 100rpx !important;
    }
  }
  .btn-view {
    display: flex;
    align-items: center;
    position: absolute;
    bottom: 40rpx;
    left: 30rpx;
    width: calc(100% - 60rpx);
    .cancel,
    .confirm {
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
    .confirm {
      background: #f33f3d;
      color: #fff;
      margin-left: 20rpx;
    }
  }
}
</style>
