<template>
  <view class="content">
    <view class="list">
      <swipe-action
        :show="item.show_action"
        v-for="(item, index) in listArr"
        :index="index"
        :key="index"
        @click="optionsHandle($event, item)"
        @content-click="clickList(item)"
        @open="actionOpen"
        :vibrate-short="true"
        :options="item.options"
      >
        <view class="item" :class="item.statusClassName">
          <view class="left">
            <view class="top">
              <view class="place">
                <image src="@/static/images/seat_lock.png" class="icon" v-if="item.is_lock" />
                <image src="@/static/images/seat.png" class="icon" v-else />
                <text class="text" :class="{ lock: item.is_lock }">
                  {{ item.seat_type }} - {{ item.seat_name }}
                </text>
              </view>
              <block v-if="!item.is_lock && item.is_book">
                <u-tag
                  text="未发短信"
                  shape="circle"
                  type="info"
                  size="mini"
                  mode="dark"
                  v-if="item.mobile && item.is_message != '1'"
                />
                <u-tag
                  text="有备注"
                  shape="circle"
                  type="warning"
                  size="mini"
                  mode="dark"
                  v-if="item.remark"
                />
                <text class="name u-line-1"> {{ item.book_name }}{{ item.sex | formatSex }} </text>
              </block>
            </view>
            <view class="bottom">
              <text class="time" v-if="item.is_lock">该座位已锁定,左滑可解锁</text>
              <block v-else>
                <text class="time" v-if="item.is_book">预约时间:{{ item.book_time }}</text>
                <text class="time" v-else>空位,左滑可锁定,点击进入可预约</text>
                <text class="num" v-if="item.is_book">预约人数:{{ item.book_member }}人</text>
              </block>
            </view>
          </view>
          <view class="lock-status" v-if="item.is_lock">已锁定</view>
          <view class="empty-status" v-if="!item.is_lock && !item.is_book">可预约</view>
          <view class="right-icon">
            <u-icon name="arrow-right" color="#9EA6B1" size="24"></u-icon> </view
        ></view>
      </swipe-action>
    </view>
  </view>
</template>

<script>
export default {
  name: 'List',
  props: {
    list: {
      type: Array,
      default() {
        return []
      }
    }
  },
  data() {
    return {
      listArr: []
    }
  },
  watch: {
    list: {
      handler(val) {
        this.listArr = this.$u.deepClone(val)
        this.getOptions()
        this.sortList()
      },
      immediate: true,
      deep: true
    }
  },
  methods: {
    /**
     * 排序
     */
    sortList() {
      const list = this.$u.deepClone(this.listArr)
      let freeList = []
      let bookList = []
      let lockList = []
      list.map(item => {
        const { is_lock, is_book } = item
        if (is_lock) {
          lockList.push(item)
        } else {
          if (is_book) {
            bookList.push(item)
          } else {
            freeList.push(item)
          }
        }
      })
      this.listArr = [...freeList, ...bookList, ...lockList]
    },
    getOptions() {
      const list = this.$u.deepClone(this.listArr)
      list.forEach(data => {
        const { is_lock, is_book } = data
        let options = []
        if (is_lock) {
          options = [
            {
              text: '解锁',
              func: 'lock',
              icon:
                'data:image/png;base64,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',
              style: {}
            }
          ]
          data.statusClassName = 'isLock'
        } else {
          if (is_book) {
            options = [
              {
                text: '删除',
                func: 'cancel',
                icon:
                  'data:image/png;base64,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',
                style: {}
              }
            ]
            data.statusClassName = 'cancel'
          } else {
            options = [
              {
                text: '锁定',
                func: 'lock',
                icon:
                  'data:image/png;base64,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',
                style: {}
              }
            ]
            data.statusClassName = 'free'
          }
        }
        data.options = options
      })
      this.listArr = list
    },
    /**
     * 取消预约、锁定座位、解锁座位
     */
    optionsHandle(e, data) {
      if (this.$utils.withoutPermission(1)) return
      this.$emit(data.options[0].func, data)
    },
    /**
     * 打开预约详情或者新增
     */
    clickList(data) {
      this.$emit('click', data)
    },
    /**
     * 左滑
     */
    actionOpen(index) {
      this.listArr[index].show_action = true
      this.listArr.map((val, idx) => {
        if (index != idx) {
          this.listArr[idx].show_action = false
        }
      })
    }
  }
}
</script>

<style lang="scss">
.list {
  margin: 10rpx 0 0;
  border-radius: 20rpx 20rpx 0rpx 0rpx;
  .lock {
    color: #fe863b;
    color: #9ea6b1;
  }

  .baseClass {
    content: '';
    top: 0;
    right: 0;
    position: absolute;
    width: 20rpx;
    height: 100%;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 0 20rpx 20rpx 0;
    transition: all 0.2s;
  }
  .isLock {
    &:after {
      @extend .baseClass;
      background: #fe863b;
    }
  }
  .cancel {
    &:after {
      @extend .baseClass;
      background: #f33f3d;
    }
  }
  .free {
    &:after {
      @extend .baseClass;
      background: #00c657;
    }
  }
  .item {
    width: calc(100vw - 60rpx);
    margin: 10rpx 30rpx 10rpx;
    height: 144rpx;
    background: #fff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    padding: 30rpx;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    .left {
      width: 90%;
      flex: 1;
      .top {
        display: flex;
        align-items: center;
        .place {
          flex: 1;
          font-size: 28rpx;
          font-weight: 600;
          color: #202123;
          display: flex;
          align-items: center;
          .icon {
            width: 36rpx;
            height: 36rpx;
            flex-shrink: 0;
            margin-right: 2rpx;
          }
          .text {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
            overflow: hidden;
          }
        }
        .name {
          font-size: 28rpx;
          font-weight: 600;
          color: #636d8f;
          max-width: 30%;
        }
      }
      .bottom {
        margin-top: 10rpx;
        display: flex;
        align-items: center;
        font-size: 24rpx;
        font-weight: 400;
        color: #9ea6b1;
        .time {
          flex: 1;
        }
      }
    }
    .lock-status {
      background: #fff1e8;
      color: #fe863b;
      height: 50rpx;
      line-height: 50rpx;
      border-radius: 50rpx;
      padding: 0 20rpx;
      flex-shrink: 0;
      font-size: 22rpx;
      font-weight: 600;
      position: relative;
      padding-left: 40rpx;
      &:before {
        content: '';
        position: absolute;
        top: 50%;
        left: 14rpx;
        transform: translateY(-50%);
        background: #fe863b;
        width: 20rpx;
        height: 20rpx;
        border-radius: 50%;
      }
    }
    .empty-status {
      background: #f2f9f3;
      color: #5cbf66;
      height: 50rpx;
      line-height: 50rpx;
      border-radius: 50rpx;
      padding: 0 20rpx;
      flex-shrink: 0;
      font-size: 22rpx;
      font-weight: 600;
      position: relative;
      padding-left: 40rpx;
      &:before {
        content: '';
        position: absolute;
        top: 50%;
        left: 14rpx;
        transform: translateY(-50%);
        background: #5cbf66;
        width: 20rpx;
        height: 20rpx;
        border-radius: 50%;
      }
    }
    .right-icon {
      flex-shrink: 0;
      margin-left: 20rpx;
    }
  }
}
</style>
