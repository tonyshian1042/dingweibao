<template>
  <view class="content">
    <MyLoading ref="loading" />
    <u-toast ref="uToast" />
    <u-modal
      v-model="modalShow"
      content="发送成功"
      z-index="99999"
      confirm-text="返回"
      @confirm="back"
    ></u-modal>
    <view class="block">
      <text class="label">发送给</text>
      <text class="value" style="color:#F33F3D">
        {{ list.length > 1 ? `${list.length}个客户` : list[0].name }}
      </text>
    </view>
    <view class="block" v-if="list.length > 1">
      <view class="desc" style="margin:0">
        <block v-for="(item, index) in list" :key="index">
          {{ index !== 0 ? '，' : '' }}{{ item.name }}
        </block>
      </view>
    </view>
    <view class="block" @tap="tamplatePopupShow = true">
      <text class="label" style="color:#4F555B">短信模版：</text>
      <text class="value" v-if="template.id">{{ template.name }}</text>
      <text class="value" v-else style="color: #c0c4cc">请选择短信模板</text>
      <u-icon name="arrow-right" color="#9EA6B1" size="30"></u-icon>
    </view>
    <view class="block" style="display:block" v-if="template.id">
      <view class="value">当前短信内容：</view>
      <view class="desc">{{ template.content }}</view>
    </view>
    <view class="fixed-bottom">
      <view class="tips">
        <text>请确保短信余额充足，当前短信剩余余额</text>
        <text style="color:#F33F3D">{{ storeInfo.price }}</text>
        <text>元</text>
      </view>
      <view class="btn" @tap="send">发送</view>
    </view>

    <u-popup
      v-model="tamplatePopupShow"
      mode="bottom"
      :border-radius="20"
      closeable
      :mask-close-able="false"
    >
      <view class="template-popup">
        <view class="title">选择模版</view>
        <scroll-view scroll-y class="scroll-box">
          <view class="list-view">
            <view
              class="list"
              :class="{ active: templateIndex == index }"
              v-for="(item, index) in templateList"
              :key="item.id"
              @tap="selectTemplate(item, index)"
            >
              <text style="flex:1">{{ item.name }}</text>
              <u-icon
                name="checkbox-mark"
                color="#f33f3d"
                size="30"
                v-if="templateIndex == index"
              ></u-icon>
            </view>
          </view>
          <view class="empty" v-if="templateList.length == 0">
            <u-empty></u-empty>
          </view>
        </scroll-view>
      </view>
    </u-popup>
    <!-- 短信不足 -->
    <SmsPopup ref="smsPopup" />
  </view>
</template>

<script>
export default {
  data() {
    return {
      modalShow: false,
      storeInfo: {}, // 门店信息
      list: [],
      template: {}, // 短信模板
      tamplatePopupShow: false,
      templateList: [], // 模板列表
      templateIndex: null
    }
  },
  onLoad() {
    this.list = this.$Route.query.data
    this.$getStore().then(res => {
      this.storeInfo = res
      this.$refs.loading.close()
    })
    this.getTemplateList()
  },
  methods: {
    back() {
      this.$Router.back()
    },
    /**
     * 切换模板
     */
    selectTemplate(data, index) {
      this.tamplatePopupShow = false
      this.template = data
      this.templateIndex = index
    },
    getTemplateList() {
      this.$apis.getTemplateList().then(res => {
        if (res.code === 1) {
          this.templateList = res.data.list
        }
      })
    },
    /**
     * 发送短信
     */
    send() {
      if (!this.template.id) {
        this.$refs.uToast.show({
          title: '请选择短信模板',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      let ids = []
      this.list.forEach(item => {
        ids.push(item.id)
      })
      this.$apis
        .sendSaleMessage({
          ids: ids.join(','),
          temp_id: this.template.id
        })
        .then(res => {
          if (res.code === 1) {
            this.modalShow = true
          } else if (res.code === 2) {
            this.$refs.smsPopup.open()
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
  padding-bottom: 220rpx;
}
.block {
  border-radius: 20rpx;
  background: #ffffff;
  box-shadow: 0rpx 3rpx 18rpx #00000014;
  margin: 30rpx;
  padding: 30rpx;
  display: flex;
  align-items: center;
  min-height: 110rpx;
  .label {
    color: #202123;
    font-weight: 600;
    font-size: 28rpx;
    width: 248rpx;
    display: inline-block;
    flex-shrink: 0;
  }
  .value {
    color: #202123;
    font-weight: 500;
    font-size: 30rpx;
    flex: 1;
    flex-shrink: 0;
  }
  .desc {
    color: #636d8f;
    font-weight: 500;
    font-size: 24rpx;
    line-height: 36rpx;
    margin-top: 20rpx;
  }
}
.fixed-bottom {
  position: fixed;
  bottom: 0;
  height: 200rpx;
  padding: 20rpx 0 30rpx;
  left: 20rpx;
  width: calc(100% - 40rpx);
  background: #fff;
  .tips {
    opacity: 0.5;
    text-align: center;
    color: #000000;
    font-size: 24rpx;
  }
  .btn {
    border-radius: 80rpx;
    background: #f33f3d;
    height: 80rpx;
    line-height: 80rpx;
    text-align: center;
    color: #ffffff;
    font-weight: 600;
    margin-top: 30rpx;
  }
}

.template-popup {
  background: #f8f8f8;
  .empty {
    padding-top: 160rpx;
  }
  .title {
    font-size: 32rpx;
    font-weight: 500;
    color: #202123;
    line-height: 100rpx;
    height: 100rpx;
    padding: 0 30rpx;
  }
  .scroll-box {
    box-sizing: border-box;
    height: 70vh;
    position: relative;
    .list {
      line-height: 1.6;
      min-height: 110rpx;
      padding: 20rpx 30rpx;
      font-size: 32rpx;
      font-weight: 400;
      color: #202123;
      background: #fff;
      position: relative;
      display: flex;
      align-items: center;
      &:last-child {
        &:before {
          height: 0;
        }
      }
      &:before {
        content: '';
        position: absolute;
        bottom: 0;
        height: 1px;
        background: #e9e9e9;
        left: 30rpx;
        width: calc(100% - 60rpx);
      }
    }
    .active {
      color: #f33f3d;
      transition: all 0.25s;
    }
  }
}
</style>
