<template>
  <view class="content">
    <mescroll-body :up="upOption" @init="mescrollInit" @down="downCallback" @up="upCallback">
      <view class="list-view">
        <view class="list" v-for="(item, index) in list" :key="item.id">
          <view class="name">{{ item.name }}</view>
          <view class="desc">{{ item.content }}</view>
        </view>
      </view>
    </mescroll-body>
  </view>
</template>

<script>
import MescrollMixin from '@/components/mescroll-body/mescroll-mixins.js'

export default {
  mixins: [MescrollMixin],
  data() {
    return {
      //上拉加载配置
      upOption: {
        empty: {
          icon: '/static/images/empty_2.png'
        }
      },
      // 列表数据
      list: []
    }
  },
  onLoad() {},
  methods: {
    /**
     * 上拉加载
     */
    upCallback(page) {
      this.$apis
        .storeMessageList()
        .then(res => {
          if (res.code === 1) {
            let curPageData = res.data.list
            let curPageLen = curPageData.length
            let totalSize = res.data.total
            if (page.num == 1) this.list = []
            this.list = [...this.list, ...curPageData]
            this.mescroll.endBySize(curPageLen, totalSize)
          }
        })
        .catch(() => {
          this.mescroll.endErr()
        })
    }
  }
}
</script>

<style lang="scss" scoped>
.content {
  .list-view {
    .list {
      margin: 30rpx;
      background: #ffffff;
      box-shadow: 0rpx 3rpx 18rpx 0rpx rgba(0, 0, 0, 0.08);
      border-radius: 20rpx;
      padding: 30rpx;
      .name {
        color: #202123;
        font-weight: 500;
        font-size: 30rpx;
      }
      .desc {
        color: #636d8f;
        font-weight: 500;
        font-size: 24rpx;
        margin-top: 10rpx;
      }
    }
  }
}
</style>
