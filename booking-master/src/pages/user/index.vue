<template>
  <view class="content" :style="{ paddingTop: paddingHeight }">
    <MyLoading ref="loading" />
    <view class="wrap">
      <image src="@/static/images/user_bg.png" mode="widthFix" class="bg" />
      <view class="header">
        <image :src="storeInfo.store_image" class="avatar" />
        <view class="info">
          <view class="name">{{ storeInfo.store_name }}</view>
          <view class="total">短信余额 {{ storeInfo.price }}</view>
        </view>
        <view class="button" @tap="linkTo('recharge', 5)">充值</view>
        <!-- 占位 -->
        <view class="line"></view>
      </view>
      <view class="block store">
        <view class="name">门店信息</view>
        <view class="item">
          <u-icon name="phone-fill" color="#000" size="30"></u-icon>
          <text @tap="makePhoneCall(storeInfo.mobile)">{{ storeInfo.mobile }}</text>
        </view>
        <view class="item">
          <u-icon name="map-fill" color="#000" size="30"></u-icon>
          <text>{{ storeInfo.address }}</text>
        </view>
      </view>
      <view class="block sms-template" @tap="linkTo('smsTemplate', 6)">
        <image src="@/static/images/sms.png" mode="widthFix" class="sms" />
        <view class="sms-info">
          <view class="title">短信模板查看</view>
          <view class="desc">共{{ smsTemplateNum }}个模板</view>
        </view>
        <u-icon name="more-dot-fill" color="#000" size="44"></u-icon>
      </view>
      <view class="block list" @tap="linkTo('bookHistory', 3)">
        <u-icon name="clock" color="#000" size="44"></u-icon>
        <text class="name">订座历史</text>
      </view>
      <view class="block list" @tap="linkTo('sms', 4)">
        <u-icon name="chat" color="#000" size="44"></u-icon>
        <text class="name">短信明细</text>
      </view>
      <view class="block list" @tap="linkTo('marketing', 8)">
        <u-icon name="order" color="#000" size="44"></u-icon>
        <text class="name">营销任务</text>
      </view>
      <view class="block list" @tap="makePhoneCall(storeInfo.cust_mobile)">
        <u-icon name="server-fill" color="#000" size="44"></u-icon>
        <text class="name">联系客服</text>
      </view>
      <view class="block list" @tap="showActionSheet">
        <u-icon :name="logoutPng" color="#000" size="44"></u-icon>
        <text class="name">退出登录</text>
      </view>
    </view>
    <view class="copyright">
      <Copyright />
    </view>

    <!-- 退出登录 -->
    <u-action-sheet
      v-model="sheetShow"
      :list="actions"
      :tips="tips"
      :mask-close-able="false"
      safe-area-inset-bottom
      border-radius="20"
      @click="logout"
      @close="closeSheet"
    >
    </u-action-sheet>
  </view>
</template>

<script>
export default {
  data() {
    return {
      logoutPng: require('@/static/images/logout.png'),
      paddingHeight: 0,
      storeInfo: {}, // 门店信息
      sheetShow: false, // 退出登录
      smsTemplateNum: 0, // 短信模板数量
      tips: {
        text: '退出登录会清除您的登录信息，确认退出吗？',
        color: '#909399',
        fontSize: 24
      },
      actions: [
        {
          text: '退出登录',
          color: '#ee0a24'
        }
      ]
    }
  },
  onShow() {
    this.$getStore().then(res => {
      this.storeInfo = res
      this.$refs.loading.close()
    })
    // 短信模板数量
    this.$apis
      .storeMessageList()
      .then(res => {
        if (res.code === 1) {
          this.smsTemplateNum = res.data?.list?.length || 0
        }
      })
      .catch(err => {
        // TON-63: don't let transient API errors surface as mystery
        // page errors (see TON-61 for the '#333;' precedent).
        console.warn('storeMessageList failed:', err)
      })
  },
  onLoad() {
    // #ifdef MP-WEIXIN
    this.paddingHeight = `${uni.getSystemInfoSync().statusBarHeight +
      uni.getMenuButtonBoundingClientRect().height}px`
    // #endif
  },
  methods: {
    /**
     * 跳转
     */
    linkTo(link, type) {
      if (this.$utils.withoutPermission(type)) return
      this.$Router.push({
        name: link
      })
    },
    makePhoneCall(phoneNumber) {
      if (this.$utils.withoutPermission(7)) return
      this.$utils.makePhoneCall(phoneNumber)
    },
    logout() {
      uni.showTabBar()
      uni.clearStorage()
      this.$Router.replace({
        name: 'login'
      })
    },
    /**
     * 打开登录
     */
    showActionSheet() {
      uni.hideTabBar()
      this.sheetShow = true
    },
    /**
     * 关闭登录
     */
    closeSheet() {
      this.sheetShow = false
      setTimeout(() => {
        uni.showTabBar()
      }, 200)
    }
  }
}
</script>

<style lang="scss" scoped>
.content {
  background: #fff;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: 100vh;
  position: relative;
  .wrap {
    flex: 1;
  }
  .bg {
    width: 100%;
    height: auto;
    position: absolute;
    top: 0;
    left: 0;
  }
  .header {
    display: flex;
    align-items: center;
    padding: 30rpx;
    position: relative;
    z-index: 2;
    .avatar {
      width: 110rpx;
      height: 110rpx;
      background: #fff;
      border-radius: 55rpx;
      flex-shrink: 0;
      margin-right: 20rpx;
    }
    .info {
      flex: 1;
    }
    .name {
      color: #fff;
      font-size: 30rpx;
      font-weight: 600;
      color: #ffffff;
      overflow: hidden;
      text-overflow: ellipsis;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
    }
    .total {
      margin-top: 10rpx;
      font-size: 26rpx;
      font-weight: 400;
      color: #fdd3a1;
    }
    .button {
      width: 106rpx;
      height: 56rpx;
      background: #f8f8f8;
      border-radius: 28rpx;
      flex-shrink: 0;
      font-size: 28rpx;
      font-weight: 600;
      color: #ff5b4c;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .line {
      height: 400rpx;
      background: #ffffff;
      border-radius: 20rpx 20rpx 0rpx 0rpx;
      position: absolute;
      z-index: 3;
      bottom: -400rpx;
      left: 0;
      width: 100%;
    }
  }
  .block {
    margin: 30rpx 30rpx;
    background: #ffffff;
    box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
    border-radius: 20rpx;
    padding: 30rpx;
    position: relative;
    z-index: 2;
  }
  .store {
    .name {
      font-size: 28rpx;
      font-weight: 600;
      color: #202123;
    }
    .item {
      margin-top: 30rpx;
      display: flex;
      align-items: center;
      font-size: 24rpx;
      font-weight: 400;
      color: #4f555b;
    }
    text {
      margin-left: 10rpx;
    }
  }
  .sms-template {
    display: flex;
    align-items: center;
    .sms {
      flex-shrink: 0;
      width: 72rpx;
      height: 72rpx;
      margin-right: 20rpx;
    }
    .sms-info {
      flex: 1;
      .title {
        font-size: 28rpx;
        font-weight: 600;
        color: #202123;
      }
      .desc {
        margin-top: 8rpx;
        font-size: 24rpx;
        font-weight: 400;
        color: #f33f3d;
      }
    }
  }
  .list {
    display: flex;
    align-items: center;
    .name {
      margin-left: 20rpx;
      font-size: 28rpx;
      font-weight: 600;
      color: #202123;
    }
  }
  .copyright {
    text-align: center;
    margin: 40rpx;
  }
}
</style>
