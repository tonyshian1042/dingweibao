<template>
  <view class="content" :style="{ paddingBottom: isEdit ? '140rpx' : '0' }">
    <u-toast ref="uToast" />
    <mescroll-body :up="upOption" @init="mescrollInit" @down="downCallback" @up="upCallback">
      <view class="header-view">
        <view class="left" @tap="openFilter">
          <image src="@/static/images/filter_icon.png" class="icon" />
          <text class="str u-line-1" v-if="filterStr">{{ filterStr }}</text>
          <text class="val" v-else>筛选内容</text>
        </view>
        <view class="select-view" @tap="selectList" v-if="list.length > 0">
          <image src="@/static/images/select.png" class="icon" />
          <text>批量选择</text>
        </view>
      </view>
      <view
        :class="[item.checked && 'active', 'list']"
        v-for="(item, index) in list"
        @click.stop="checkboxChange(item)"
        :key="index"
      >
        <view class="info">
          <view class="name">{{ item.name }}{{ item.sex | formatSex }}</view>
          <view class="phone">
            <u-icon name="phone-fill" color="#000" size="28"></u-icon>
            <text>{{ item.mobile || '未留电话' }}</text>
          </view>
          <view class="checkbox" v-if="isEdit">
            <view @click.stop>
              <u-checkbox
                :value="item.checked"
                activeColor="#fa3533"
                @change="checkChange($event, index)"
              ></u-checkbox>
            </view>
          </view>
          <view class="sms" v-else @tap.stop="confirmSendSingle(item)">
            <u-icon name="email-fill" color="#636D8F" size="30"></u-icon>
            <text>发短信</text>
          </view>
        </view>
        <view class="count-view">
          <view class="item u-line-1">
            <text class="label">最近预约区域：</text>
            <text class="value u-line-1">{{ item.seatcate_text }}</text>
          </view>
          <view class="item">
            <text class="label">最近预约时段：</text>
            <text class="value">{{ item.times_text }}</text>
          </view>
        </view>
        <view class="count-view">
          <view class="item">
            <text class="label">平均预约人数：</text>
            <text class="value">{{ item.avg }}人</text>
          </view>
          <view class="item">
            <text class="label">累计预约次数：</text>
            <text class="value">{{ item.num }}次</text>
          </view>
        </view>
        <view class="time">最近预约时间：{{ item.lately_time }}</view>
      </view>
    </mescroll-body>
    <!-- 底部 -->
    <view class="edit-bar" v-if="isEdit">
      <u-checkbox v-model="isSelectAll" activeColor="#fa3533" @change="selectAll">全选</u-checkbox>
      <view class="right">
        <view class="back" @tap="selectList">返回</view>
        <view class="done" @tap="confirmSend">
          <u-icon name="email" color="#fff" size="30"></u-icon>
          <text>批量发短信({{ selectedCount }})</text>
        </view>
      </view>
    </view>

    <!-- 筛选内容 -->
    <CustomerFilter ref="filter" @confirm="confirmFilter" @getFilterVal="getFilterVal" />
  </view>
</template>

<script>
import MescrollMixin from '@/components/mescroll-body/mescroll-mixins.js'
// TON-57: renamed local alias from 'Filter' to avoid Vue's
// reserved-HTML-element warning on the components key.
import CustomerFilter from './components/Filter'
import { formatSex } from '@/filters/filter.js'
export default {
  mixins: [MescrollMixin],
  components: {
    CustomerFilter
  },
  data() {
    return {
      isEdit: false,
      isSelectAll: false,
      //上拉加载配置
      upOption: {
        empty: {
          icon: '/static/images/empty_3.png'
        }
      },
      // 列表数据
      list: [],
      // 筛选条件
      filterData: {
        sex: '',
        type: '',
        seatcate_id: '',
        num: '',
        avg: '',
        lately_num: ''
      },
      filterStr: ''
    }
  },
  computed: {
    selectedCount() {
      let selectedCount = 0
      this.list.forEach(item => {
        if (item.checked === true) selectedCount++
      })
      return selectedCount
    }
  },
  watch: {
    list: {
      handler() {
        const findVal = this.list.find(item => {
          return item.checked === false
        })
        this.isSelectAll = findVal ? false : true
      },
      deep: true
    },
    isEdit: {
      handler(newVal) {
        this.$store.dispatch('tabBarConfig', {
          page: 'customer',
          name: this.$options.name,
          show: newVal
        })
      },
      immediate: true
    }
  },
  onShow() {
    this.$nextTick(() => {
      this.mescroll.resetUpScroll()
    })
  },
  onLoad() {},
  methods: {
    getFilterVal(str) {
      this.filterStr = str
    },
    openFilter() {
      this.$refs.filter.open()
    },
    checkboxChange(item) {
      if (!this.isEdit) return
      item.checked = !item.checked
    },
    /**
     * 选择全部
     */
    selectAll() {
      this.isSelectAll = !this.isSelectAll
      if (this.isSelectAll) {
        this.list.forEach(item => {
          item.checked = true
        })
      } else {
        this.list.forEach(item => {
          item.checked = false
        })
      }
    },
    /**
     * 单发送短信
     */
    confirmSendSingle(data) {
      if (this.$utils.withoutPermission(8)) return
      const selectArr = [
        {
          id: data.id,
          name: `${data.name}${formatSex(data.sex)}`
        }
      ]
      this.$Router.push({
        name: 'sendSms',
        params: {
          data: selectArr
        }
      })
    },
    /**
     * 批量发送短信
     */
    confirmSend() {
      if (this.$utils.withoutPermission(8)) return
      let selectArr = []
      this.list.forEach(item => {
        if (item.checked) {
          selectArr.push({
            id: item.id,
            name: `${item.name}${formatSex(item.sex)}`
          })
        }
      })
      if (selectArr.length === 0) {
        this.$refs.uToast.show({
          title: '请选择',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      this.selectList()
      setTimeout(() => {
        this.$Router.push({
          name: 'sendSms',
          params: {
            data: selectArr
          }
        })
      }, 50)
    },
    checkChange(e, index) {
      let list = this.list
      list[index].checked = e.value
      this.$set(this.list, index, list[index])
    },
    /**
     * 筛选
     */
    confirmFilter(data) {
      this.filterData = data
      this.list = []
      this.mescroll.resetUpScroll()
    },
    /**
     * 选择
     */
    selectList() {
      this.isEdit = !this.isEdit
      this.list.map(item => {
        item.checked = false
      })
    },
    /**
     * 上拉加载
     */
    upCallback(page) {
      this.$apis
        .getCustomerList({
          page: page.num,
          size: page.size,
          ...this.filterData
        })
        .then(res => {
          if (res.code === 1) {
            let curPageData = res.data.list
            curPageData.forEach(item => (item.checked = false))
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
.content /deep/ .mescroll-body {
  // padding-bottom: 140rpx !important;
  overflow: initial;
}
.header-view {
  position: sticky;
  top: 0;
  left: 0;
  width: 100%;
  height: 100rpx;
  padding: 0 30rpx;
  z-index: 2;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #fff;
  .left {
    display: flex;
    align-items: center;
    flex: 1;
    max-width: 66%;
    .icon {
      width: 24rpx;
      height: 24rpx;
      flex-shrink: 0;
      margin-right: 18rpx;
    }
    .str {
      color: #f33f3d;
    }
  }
  .select-view {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24rpx;
    font-weight: 400;
    color: #202123;
    width: 184rpx;
    height: 48rpx;
    border-radius: 30rpx;
    border: 1px solid #ebebeb;
    .icon {
      width: 34rpx;
      height: 34rpx;
      flex-shrink: 0;
      margin-right: 18rpx;
    }
  }
}
.list ::v-deep {
  .u-checkbox {
    display: initial !important;
  }
}
.list {
  background: #ffffff;
  box-shadow: 0rpx 3rpx 18rpx 1rpx rgba(0, 0, 0, 0.08);
  border-radius: 20rpx 20rpx 20rpx 20rpx;
  margin: 10rpx 30rpx 20rpx;
  padding: 30rpx 24rpx;
  border: 1px solid #fff;
  transition: all 0.2s;
  .info {
    display: flex;
    align-items: center;
    margin-bottom: 28rpx;
    .name {
      font-size: 28rpx;
      font-weight: 600;
      color: #636d8f;
      overflow: hidden;
      text-overflow: ellipsis;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
    }
    .phone {
      display: flex;
      align-items: center;
      font-size: 24rpx;
      font-weight: 400;
      color: #4f555b;
      margin-left: 10rpx;
      flex: 1;
      text {
        margin-left: 12rpx;
      }
    }
  }
  .sms {
    display: flex;
    align-items: center;
    font-size: 24rpx;
    font-weight: 600;
    color: #636d8f;
    text {
      margin-left: 12rpx;
    }
  }
  .count-view {
    margin-bottom: 10rpx;
    display: flex;
    .item {
      flex: 1;
      .label {
        font-size: 24rpx;
        font-weight: 400;
        color: #4f555b;
        line-height: 28rpx;
      }
      .value {
        margin-top: 10rpx;
        font-size: 24rpx;
        font-weight: 500;
        color: #f33f3d;
        line-height: 28rpx;
      }
    }
  }
  .time {
    margin-top: 20rpx;
    font-size: 24rpx;
    font-weight: 400;
    color: #9ea6b1;
    line-height: 28rpx;
  }
}
.active {
  border: 1px solid #f33f3d;
}

.edit-bar {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 140rpx;
  display: flex;
  align-items: center;
  padding: 0 30rpx;
  background: #fff;
  box-shadow: 0 3rpx 18rpx rgba(0, 0, 0, 0.08);
  .right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: flex-end;
  }
  .back {
    width: 156rpx;
    height: 64rpx;
    border-radius: 64rpx;
    border: 3rpx solid rgba(255, 182, 170, 1);
    box-sizing: border-box;
    background: rgba(255, 241, 239, 1);
    box-shadow: 0rpx 3rpx 18rpx rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 91, 76, 1);
    font-weight: 500;
    font-size: 30rpx;
    margin-right: 20rpx;
  }
  .done {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 64rpx;
    min-width: 320rpx;
    border-radius: 64rpx;
    background: rgba(243, 63, 61, 1);
    line-height: 64rpx;
    text-align: center;
    font-size: 30rpx;
    font-weight: 500;
    color: #fff;
    padding: 0 20rpx;
    text {
      margin-left: 12rpx;
    }
  }
}
</style>
