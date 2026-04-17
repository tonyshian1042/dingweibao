<template>
  <view class="content">
    <u-toast ref="uToast" />
    <MyLoading ref="loading" />
    <view class="header">
      <view class="left">
        <view class="title">当前剩余短信余额：</view>
        <view class="total">
          <text class="num">{{ storeInfo.price }}</text>
          <text class="unit">元</text>
        </view>
        <view class="desc" v-if="storeInfo.message_price_tips">
          {{ storeInfo.message_price_tips }}
        </view>
      </view>
      <view class="button" @tap="record">充值记录</view>
    </view>
    <view class="main">
      <view class="title">充值金额：</view>
      <view class="list">
        <view
          class="item"
          :class="{ active: item.checked }"
          v-for="(item, index) in list"
          :key="index"
          @tap="checkedChange(index)"
        >
          <view class="num">充值{{ item.price }}元</view>
          <view class="money">（到账{{ item.count }}元）</view>
        </view>
      </view>
    </view>
    <view class="pay">
      <text class="title">支付方式</text>
      <view class="right">
        <image src="@/static/images/weixin.png" mode="widthFix" class="icon" />
        <text>微信支付</text>
      </view>
    </view>
    <view class="fixed-view">
      <view class="agreement">
        <u-checkbox v-model="isAgree" shape="circle" active-color="#F33F3D"></u-checkbox>
        <text>点击充值即表示你已同意</text>
        <text @tap="agreementShow = true">《充值协议》</text>
      </view>
      <view class="button" @tap="recharge">充值</view>
    </view>

    <u-popup
      v-model="agreementShow"
      mode="bottom"
      :border-radius="20"
      closeable
      :mask-close-able="false"
    >
      <view class="rechange-rule">
        <view class="title">充值协议</view>
        <scroll-view scroll-y class="rule-main">
          <u-parse :html="storeInfo.recharge_agreement"></u-parse>
        </scroll-view>
        <u-button type="error" @click="agreementShow = false">确定</u-button>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  data() {
    return {
      agreementShow: false,
      isAgree: false,
      list: [],
      storeInfo: {} // 门店信息
    }
  },
  onShow() {
    this.getRechargeConfig()
  },
  onLoad() {},
  methods: {
    /**
     * 充值记录
     */
    record() {
      this.$Router.push({
        name: 'rechargeRecord'
      })
    },
    getRechargeConfig() {
      this.$getStore().then(res => {
        let info = res
        this.storeInfo = info
        let list = info.recharge_list
        let arr = []
        for (const key in list) {
          arr.push({
            price: key,
            count: list[key],
            checked: false
          })
        }
        arr[0].checked = true
        this.list = arr
        this.$refs.loading.close()
      })
    },
    recharge() {
      if (!this.isAgree) {
        this.$refs.uToast.show({
          title: '请阅读同意协议！',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      uni.login({
        success: result => {
          this.$apis
            .getOpenid({
              code: result.code
            })
            .then(res => {
              if (res.code === 1) {
                this.pay()
              } else {
                this.$refs.uToast.show({
                  title: res.msg,
                  position: 'bottom',
                  type: 'error'
                })
              }
            })
        }
      })
    },
    /**
     * 调起微信支付
     */
    pay() {
      const selectObj = this.list.find(item => item.checked)
      this.$apis
        .payMessage({
          price: selectObj.price
        })
        .then(res => {
          if (res.code === 1) {
            const payargs = res.data
            const _this = this
            uni.requestPayment({
              provider: 'wxpay',
              timeStamp: payargs.timeStamp,
              nonceStr: payargs.nonceStr,
              package: payargs.package,
              signType: payargs.signType,
              paySign: payargs.paySign,
              success(res) {
                if (res.errMsg == 'requestPayment:ok') {
                  _this.$Router.push({
                    name: 'rechargeSuccess'
                  })
                }
              },
              fail(res) {
                if (res.errMsg == 'requestPayment:fail cancel') {
                  _this.$refs.uToast.show({
                    title: '支付失败',
                    position: 'bottom',
                    type: 'error'
                  })
                }
              }
            })
          } else {
            _this.$refs.uToast.show({
              title: res.msg,
              position: 'bottom',
              type: 'error'
            })
          }
        })
    },
    checkedChange(index) {
      this.list.map(item => {
        item.checked = false
      })
      this.list[index].checked = true
    }
  }
}
</script>

<style lang="scss" scoped>
.content {
  padding: 20rpx;
  .header {
    background: #ffffff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    padding: 35rpx 30rpx;
    display: flex;
    .left {
      flex: 1;
    }
    .title {
      font-size: 28rpx;
      color: #202123;
    }
    .total {
      display: flex;
      align-items: flex-end;
      font-size: 64rpx;
      font-weight: 500;
      color: #f33f3d;
      line-height: 1;
      margin-top: 10rpx;
      .unit {
        font-size: 24rpx;
        margin-bottom: 6rpx;
      }
    }
    .desc {
      font-weight: 400;
      font-size: 24rpx;
      color: #888888;
      margin-top: 20rpx;
    }
    .button {
      width: 155rpx;
      height: 56rpx;
      background: #ff5b4c;
      border-radius: 28rpx;
      flex-shrink: 0;
      font-size: 28rpx;
      font-weight: 600;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 30rpx;
    }
  }
  .main {
    margin-top: 20rpx;
    background: #ffffff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    padding: 0 10rpx 30rpx 30rpx;
    .title {
      height: 100rpx;
      line-height: 100rpx;
      font-size: 30rpx;
      font-weight: 400;
      color: #4f555b;
      border-bottom: 1rpx solid #e9e9e9;
    }
    .list {
      display: flex;
      flex-wrap: wrap;
      margin-top: 10rpx;
      .item {
        width: 203rpx;
        height: 196rpx;
        background: #f8f8f8;
        border-radius: 20rpx;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        margin-right: 20rpx;
        margin-top: 20rpx;
        .num {
          font-size: 30rpx;
          font-weight: 600;
          color: #202123;
        }
        .money {
          font-size: 24rpx;
          font-weight: 400;
          color: #9ea6b1;
        }
      }
      .active {
        background: #f33f3d;
        box-shadow: 0rpx 4rpx 4rpx 0rpx #ff9c9b;
        transition: all 0.25s;
        .num,
        .money {
          color: #fff;
        }
      }
    }
  }
  .pay {
    margin-top: 20rpx;
    height: 110rpx;
    background: #ffffff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    padding: 0 30rpx;
    font-size: 28rpx;
    font-weight: 600;
    color: #202123;
    display: flex;
    align-items: center;
    .title {
      flex: 1;
    }
    .right {
      display: flex;
      align-items: center;
    }
    .icon {
      width: 32rpx;
      height: 32rpx;
      margin-right: 13rpx;
    }
  }
  .fixed-view {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    font-size: 24rpx;
    font-weight: 400;
    color: #4f555b;
    .agreement {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .button {
      height: 80rpx;
      line-height: 80rpx;
      background: #f33f3d;
      border-radius: 80rpx;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 30rpx;
      font-weight: 600;
      color: #ffffff;
      margin: 20rpx 30rpx 30rpx;
    }
    ::v-deep {
      .u-checkbox__label {
        margin-right: 10rpx !important;
      }
    }
  }
}
// 充值协议
.rechange-rule {
  background: rgba(255, 255, 255, 1);
  padding: 30rpx 30rpx 40rpx;

  .title {
    font-size: 32rpx;
    font-weight: 500;
    color: #202123;
    text-align: center;
    position: relative;
  }

  .rule-main {
    background: #f7f7f7;
    padding: 30rpx;
    line-height: 1.4;
    font-size: 32rpx;
    font-weight: 500;
    color: rgba(132, 144, 155, 1);
    margin-top: 30rpx;
    height: 70vh;
    box-sizing: border-box;
    margin-bottom: 30rpx;
    border-radius: 20rpx;
  }
}
</style>
