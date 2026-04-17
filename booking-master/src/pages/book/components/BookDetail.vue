<template>
  <view>
    <u-toast ref="uToast" />
    <!-- 订位信息弹窗 -->
    <u-popup
      v-model="show"
      mode="center"
      :border-radius="20"
      closeable
      :mask-close-able="false"
      @close="close"
    >
      <view class="book-popup">
        <view class="title">当前订位信息</view>
        <view class="number">座位号:{{ book.seat_type }} - {{ book.seat_name }}</view>
        <view class="top-view">
          <view class="block" style="width:45%">
            <view class="label">客户名称</view>
            <view class="value name u-line-1">
              {{ book.book_name }}{{ book.sex | formatSex }}
            </view>
          </view>
          <view class="block" style="width:52%">
            <view class="label">预订时间</view>
            <view class="value">{{ book.book_time }}</view>
          </view>
        </view>
        <view class="block">
          <view class="label">预订手机号码</view>
          <view class="value u-flex">
            <text class="phone" @tap="makePhoneCall" v-if="book.mobile">
              {{ book.mobile }}
            </text>
            <text class="phone none" v-else>无手机号</text>
            <block v-if="book.mobile">
              <u-tag
                text="已发短信"
                type="warning"
                shape="circle"
                size="mini"
                mode="dark"
                v-if="book.is_message == '1'"
              />
              <view style="flex:1" v-else>
                <u-tag text="未发短信" type="info" shape="circle" size="mini" mode="dark" />
              </view>
              <view class="send" v-if="book.is_message != '1'" @tap="sendMessage">
                <u-icon name="email-fill" color="#636D8F" size="30"></u-icon>
                <text>补发短信</text>
              </view>
            </block>
          </view>
        </view>
        <view class="block">
          <view class="label">备注</view>
          <view class="remark" :class="{ none: book.remark === '' }">
            {{ book.remark || '无备注' }}
          </view>
        </view>
        <view class="btn-view">
          <view class="del" @tap="delBook">取消预订</view>
          <view class="edit" @tap="edit">修改信息</view>
        </view>
        <view class="copy-view" @tap="copy">
          <image src="@/static/images/copy_icon.png" class="icon" />
          <text>复制客户信息</text>
        </view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  name: 'bookDetail',
  props: {
    info: {
      type: Object,
      default() {
        return {}
      }
    }
  },
  data() {
    return {
      show: false,
      book: {}
    }
  },
  watch: {
    info: {
      handler(val) {
        this.book = this.$u.deepClone(val)
      },
      deep: true
    },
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
    /**
     * 复制客户信息
     */
    copy() {
      this.$utils.copyBookInfo(this.book)
    },
    makePhoneCall() {
      this.$utils.makePhoneCall(this.book.mobile)
    },
    /**
     * 编辑
     */
    edit() {
      this.$emit('edit', this.book)
    },
    /**
     * 删除
     */
    delBook() {
      this.$emit('del')
    },
    open() {
      this.show = true
    },
    close() {
      this.show = false
    },
    sendMessage() {
      this.$emit('sendSms')
    }
  }
}
</script>

<style lang="scss" scoped>
.book-popup {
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
    // height: 100rpx;
    // line-height: 100rpx;
    padding: 40rpx 0;
    text-align: center;
  }
  .top-view {
    display: flex;
    align-items: center;
    .block {
      &:first-child {
        margin-right: 3%;
      }
    }
  }
  .block {
    margin-bottom: 20rpx;
    background: #ffffff;
    border-radius: 20rpx;
    padding: 30rpx 20rpx;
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
      line-height: 1;
    }
    .name {
      text-align: left;
    }
    .phone {
      margin-right: 12rpx;
    }
    .send {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      font-size: 24rpx;
      font-weight: 500;
      color: #4f555b;
      text {
        margin-left: 10rpx;
      }
    }
    .remark {
      font-size: 32rpx;
      font-weight: 500;
      color: #ff6a00;
      line-height: 39rpx;
      margin-top: 15rpx;
      height: 80rpx;
    }
    .none {
      color: #9ea6b1;
    }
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
  .copy-view {
    display: inline-flex;
    margin: 50rpx auto 10rpx;
    transform: translateX(-50%);
    margin-left: 50%;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 24rpx;
    color: #636d8f;
    .icon {
      width: 32rpx;
      height: 32rpx;
      margin-right: 10rpx;
    }
  }
}
</style>
