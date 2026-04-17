<template>
  <view class="content">
    <u-toast ref="uToast" />
    <image src="@/static/images/logo.png" mode="widthFix" class="logo" />
    <view class="title">{{ appName }}</view>
    <view class="desc">智能订座短信&订座信息管理</view>
    <view class="login-box">
      <view class="input-group">
        <u-input class="input" type="nubmer" v-model="mobile" placeholder="请输入手机号码" />
      </view>
      <view class="input-group">
        <u-input class="input" type="nubmer" v-model="code" placeholder="请输入验证码" />
        <text class="sms" @tap="getSmsCode"> {{ codeTips }}</text>
      </view>
    </view>
    <view class="login-btn">
      <u-button :custom-style="customStyle" type="primary" shape="circle" ripple @click="login">
        登录
      </u-button>
    </view>
    <view class="account" @tap="makePhoneCall">暂无账号? 点此电话咨询</view>
    <u-verification-code ref="uCode" @change="codeChange"></u-verification-code>
  </view>
</template>

<script>
import config from '@/config'
export default {
  data() {
    return {
      codeTips: '获取验证码',
      customStyle: {
        height: '80rpx',
        background: '#f33f3d',
        borderRadius: '73rpx'
      },
      mobile: '',
      code: '',
      storeInfo: {},
      appName: config.name
    }
  },
  onLoad() {
    this.$apis.getConfig().then(res => {
      if (res.code === 1) {
        this.storeInfo = res.data
      }
    })
  },
  methods: {
    makePhoneCall() {
      this.$utils.makePhoneCall(this.storeInfo.cust_mobile)
    },
    /**
     * 短信验证码提示
     */
    codeChange(text) {
      this.codeTips = text
    },
    /**
     * 获取短信验证码
     */
    getSmsCode() {
      if (this.$refs.uCode.canGetCode) {
        if (!this.$u.test.mobile(this.mobile)) {
          this.$refs.uToast.show({
            title: '  请输入正确的手机号',
            position: 'bottom',
            type: 'error'
          })
          return
        }
        this.$apis
          .getSmsCode({
            mobile_no: this.mobile
          })
          .then(res => {
            if (res.code === 1) {
              this.$refs.uToast.show({
                title: '验证码已发送',
                position: 'bottom',
                type: 'success'
              })
              // 通知验证码组件内部开始倒计时
              this.$refs.uCode.start()
            } else {
              this.$refs.uToast.show({
                title: res.msg,
                position: 'bottom',
                type: 'error'
              })
            }
          })
      }
    },
    login() {
      const { mobile, code } = this
      if (!this.$u.test.mobile(mobile)) {
        this.$refs.uToast.show({
          title: '请输入正确的手机号',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      if (this.$u.test.isEmpty(code)) {
        this.$refs.uToast.show({
          title: '请输入验证码',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      this.$apis
        .login({
          mobile,
          code
        })
        .then(res => {
          if (res.code === 1) {
            uni.setStorageSync('token', res.data.token)
            this.$Router.pushTab({
              name: 'book'
            })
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
.content {
  min-height: 100vh;
  padding-top: 40rpx;
  text-align: center;
  position: relative;
  &::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 620rpx;
    background: #f33f3d;
  }
  .logo {
    width: 308rpx;
    height: 308rpx;
    margin: 0 auto;
    position: relative;
    z-index: 2;
  }
  .title {
    font-size: 64rpx;
    font-weight: 600;
    color: #fff;
    position: relative;
    z-index: 2;
  }
  .desc {
    margin-top: 20rpx;
    font-size: 26rpx;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.7);
    line-height: 37rpx;
    letter-spacing: 5rpx;
    position: relative;
    z-index: 2;
  }
  .login-box {
    width: 80%;
    background: #ffffff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    position: relative;
    z-index: 2;
    margin: 60rpx auto 0;
    padding: 0 30rpx;
    .input-group {
      display: flex;
      align-items: center;
      &:first-child {
        border-bottom: 1px solid #e9e9e9;
      }
    }
    .sms {
      font-size: 30rpx;
      font-weight: 400;
      color: #ff5b4c;
    }
    ::v-deep {
      .input {
        flex: 1;
        padding-right: 30rpx;
      }
      .u-input__input {
        height: 110rpx;
        line-height: 110rpx;
      }
    }
  }
  .login-btn {
    width: 80%;
    margin: 60rpx auto 0;
    .button {
      height: 80rpx;
      background: #f33f3d;
      border-radius: 73rpx;
    }
  }
  .account {
    position: fixed;
    bottom: 60rpx;
    left: 50%;
    transform: translateX(-50%);
    font-size: 28rpx;
    font-weight: 400;
    color: #636d8f;
  }
}
</style>
