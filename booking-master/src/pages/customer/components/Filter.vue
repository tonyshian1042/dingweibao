<template>
  <view class="filter-content">
    <u-popup v-model="show" mode="top" :border-radius="20">
      <view class="popup-view">
        <view class="filter-view">
          <view class="left">
            <image src="@/static/images/filter_icon.png" class="icon" />
            <text class="val">筛选内容</text>
          </view>
          <u-tag
            type="error"
            mode="light"
            shape="circle"
            border-color="#fff"
            text="重置"
            @click="reset"
          />
        </view>
        <scroll-view scroll-y style="height:57vh">
          <view class="block" v-for="(item, index) in filterList" :key="index">
            <view class="label">{{ item.name }}</view>
            <view class="item-view">
              <view
                class="item"
                :class="{ active: item1.checked }"
                v-for="(item1, index1) in item.list"
                :key="index1"
                @tap="clickItem(index, index1)"
              >
                {{ item1.name }}
              </view>
            </view>
            <view class="range-view" v-if="item.range">
              <input
                class="input"
                placeholder-style="color: #c0c4cc"
                type="text"
                v-model="item.range.start"
                :maxlength="3"
                placeholder="请输入数字"
                @input="numberCheck($event, item.id, 'start')"
              />
              <text class="line">-</text>
              <input
                class="input"
                placeholder-style="color: #c0c4cc"
                type="text"
                v-model="item.range.end"
                :maxlength="3"
                placeholder="请输入数字"
                @input="numberCheck($event, item.id, 'end')"
              />
              <text class="unit">{{ item.unit }}</text>
            </view>
          </view>
        </scroll-view>
        <view class="btn" @tap="confirmFilter">筛选</view>
      </view>
    </u-popup>
  </view>
</template>

<script>
export default {
  // TON-57: renamed from 'Filter' to avoid Vue warning about
  // reserved HTML element name (collides with SVG <filter>).
  name: 'CustomerFilter',
  data() {
    return {
      show: false,
      filterStr: '',
      // 筛选条件
      filterList: [
        {
          id: 'sex', // 客户性别
          name: '客户性别',
          list: [
            {
              id: '',
              name: '全部',
              checked: true
            },
            {
              id: '1',
              name: '先生',
              checked: false
            },
            {
              // TON-60: dz_book_customer.sex is enum('0','1') with
              // '0'=女士, '1'=先生 (matches src/common/index.js sexList).
              // Was '2' which matched no rows.
              id: '0',
              name: '女士',
              checked: false
            }
          ]
        },
        {
          id: 'timeRange', // 预约时段
          name: '预约时段',
          list: [
            {
              id: '',
              name: '全部',
              checked: true
            },
            {
              id: '1',
              name: '午市',
              checked: false
            },
            {
              id: '2',
              name: '晚市',
              checked: false
            }
          ]
        },
        {
          id: 'area', // 座位区域
          name: '座位区域',
          list: [
            {
              id: '',
              name: '全部',
              checked: true
            }
          ]
        },
        {
          id: 'count', // 预约次数
          name: '预约次数',
          range: {
            start: '',
            end: ''
          },
          unit: '次',
          list: [
            {
              id: '',
              name: '全部',
              min: '',
              max: '',
              checked: true
            },
            {
              id: '1',
              name: '1次',
              min: 1,
              max: 1,
              checked: false
            },
            {
              id: '2',
              name: '2次',
              min: 2,
              max: 2,
              checked: false
            },
            {
              id: '3',
              name: '3-5次',
              min: 3,
              max: 5,
              checked: false
            },
            {
              id: '4',
              name: '5次以上',
              min: 5,
              max: 999,
              checked: false
            }
          ]
        },
        {
          id: 'people', // 预约人数
          name: '预约人数',
          range: {
            start: '',
            end: ''
          },
          unit: '人',
          list: [
            {
              id: '',
              name: '全部',
              min: '',
              max: '',
              checked: true
            },
            {
              id: '1',
              name: '2人',
              min: 2,
              max: 2,
              checked: false
            },
            {
              id: '2',
              name: '4人',
              min: 4,
              max: 4,
              checked: false
            },
            {
              id: '3',
              name: '8人',
              min: 8,
              max: 8,
              checked: false
            },
            {
              id: '4',
              name: '10人',
              min: 10,
              max: 10,
              checked: false
            },
            {
              id: '5',
              name: '10人以上',
              min: 10,
              max: 999,
              checked: false
            }
          ]
        },
        {
          id: 'time', // 预约时间
          name: '最近预约时间',
          range: {
            start: '',
            end: ''
          },
          unit: '天',
          list: [
            {
              id: '',
              name: '全部',
              min: '',
              max: '',
              checked: true
            },
            {
              id: '1',
              name: '最近3天',
              min: 0,
              max: 3,
              checked: false
            },
            {
              id: '2',
              name: '最近7天',
              min: 0,
              max: 7,
              checked: false
            },
            {
              id: '3',
              name: '最近14天',
              min: 0,
              max: 14,
              checked: false
            },
            {
              id: '4',
              name: '最近30天',
              min: 0,
              max: 30,
              checked: false
            },
            {
              id: '5',
              name: '最近3个月',
              min: 0,
              max: 90,
              checked: false
            },
            {
              id: '6',
              name: '最近半年',
              min: 0,
              max: 180,
              checked: false
            }
          ]
        }
      ]
    }
  },
  watch: {
    show: {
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
  mounted() {
    this.getAreaList()
  },
  methods: {
    open() {
      this.show = true
    },
    close() {
      this.show = false
    },
    reset() {
      const list = this.filterList
      for (let i = 0; i < list.length; i++) {
        if (list[i].range) {
          list[i].range.start = ''
          list[i].range.end = ''
        }
        for (let j = 0; j < list[i].list.length; j++) {
          list[i].list[j].checked = false
        }
        list[i].list[0].checked = true
      }
    },
    numberCheck($event, id, valType) {
      const obj = this.filterList.find(item => item.id === id)
      let val = $event.target.value
      val = val.replace(/\D/g, '')
      if (val > 0) {
        //01 = > 1
        if (val[0] == 0) {
          val = val.substr(1)
        }
      } else if (val == 0) {
        // 00 => 0
        val = val.slice(0, 1)
      }
      if (val.length >= 4) return
      this.$nextTick(() => {
        obj.range[valType] = val
        for (let i = 0; i < obj.list.length; i++) {
          if (obj.range.start == obj.list[i].min && obj.range.end == obj.list[i].max) {
            this.$set(obj.list[i], 'checked', true)
          } else {
            this.$set(obj.list[i], 'checked', false)
          }
        }
      })
    },
    clickItem(index, index1) {
      const fartherList = this.filterList[index]
      let list = fartherList.list
      list.forEach(item => {
        this.$set(item, 'checked', false)
      })
      if (this.filterList[index]?.range) {
        this.filterList[index].range.start = list[index1].min
        this.filterList[index].range.end = list[index1].max
      }
      this.$set(list[index1], 'checked', true)
    },
    /**
     * 确定筛选内容
     */
    confirmFilter() {
      this.filterStr = ''
      this.$emit('confirm', {
        sex: this.getFilterVal('sex').id,
        type: this.getFilterVal('timeRange').id,
        seatcate_id: this.getFilterVal('area').id,
        num: `${this.getFilterVal('count').join(',')}`,
        avg: `${this.getFilterVal('people').join(',')}`,
        lately_num: `${this.getFilterVal('time').join(',')}`
      })
      this.$emit('getFilterVal', this.filterStr)
      this.close()
    },
    getFilterVal(id) {
      const list = this.filterList
      for (let i = 0; i < list.length; i++) {
        if (list[i].id === id) {
          if (list[i].range) {
            let start = Number(list[i].range.start)
            let end = Number(list[i].range.end)
            if (start > end) {
              ;[start, end] = [end, start] //解构交换值
              this.$set(list[i].range, 'start', start)
              this.$set(list[i].range, 'end', end)
            }
            if ((start > 0 || end > 0) && start != end) {
              this.filterStr += this.filterStr
                ? `,${start}-${end}${list[i].unit}`
                : `${start}-${end}${list[i].unit}`
            } else if ((start > 0 || end > 0) && start == end) {
              // 最大和最小相等
              this.filterStr += this.filterStr
                ? `,${start}${list[i].unit}`
                : `${start}${list[i].unit}`
            }
            return [start, end]
          } else {
            for (let j = 0; j < list[i].list.length; j++) {
              if (list[i].list[j].checked) {
                if (list[i].list[j].id != '') {
                  this.filterStr += this.filterStr
                    ? `,${list[i].list[j].name}`
                    : list[i].list[j].name
                }
                return list[i].list[j]
              }
            }
          }
          break
        }
      }
    },
    /**
     * 获取座位区域列表
     */
    getAreaList() {
      this.$apis.seatcateAllList().then(res => {
        if (res.code === 1) {
          const list = res.data?.list
          if (list.length > 0) {
            // 查找出座位区域的筛选条件数据
            const obj = this.filterList.find(item => item.id === 'area')
            list.forEach(item => {
              obj.list.push({
                id: item.id,
                name: item.name,
                checked: false
              })
            })
          }
        }
      })
    }
  }
}
</script>

<style lang="scss">
.filter-view {
  display: flex;
  align-items: center;
  margin-bottom: 30rpx;
  flex: 1;
  .left {
    display: flex;
    align-items: center;
    flex: 1;
    .icon {
      width: 24rpx;
      height: 24rpx;
      flex-shrink: 0;
      margin-right: 18rpx;
    }
  }
}
.input {
  background: #f8f8f8;
  border-radius: 12rpx;
  padding: 0 14rpx;
  flex: 1;
  height: 72rpx;
  color: #333;
  text-align: center;
}
.popup-view {
  padding: 30rpx;
  background: #ffffff;
}
.block {
  margin-bottom: 10rpx;
  .label {
    font-size: 26rpx;
    font-weight: 400;
    color: #4f555b;
  }
  .item-view {
    margin-top: 20rpx;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    .item {
      display: flex;
      align-items: center;
      justify-content: center;
      min-width: 106rpx;
      height: 56rpx;
      background: #f8f8f8;
      border-radius: 56rpx;
      font-size: 28rpx;
      font-weight: 600;
      color: #4f555b;
      padding: 0 24rpx;
      margin: 0 20rpx 20rpx 0;
      transition: all 0.2s;
    }
    .active {
      background: #f33f3d;
      color: #ffffff;
      transition: all 0.2s;
    }
  }
  .range-view {
    display: flex;
    align-items: center;
    margin-bottom: 30rpx;
    .line {
      font-size: 30rpx;
      font-weight: 400;
      color: #9ea6b1;
      margin: 0 20rpx;
      flex-shrink: 0;
    }
    .unit {
      margin-left: 20rpx;
      color: #9ea6b1;
      font-size: 26rpx;
    }
  }
}
.btn {
  width: 100%;
  margin-top: 30rpx;
  line-height: 80rpx;
  height: 80rpx;
  background: #f33f3d;
  border-radius: 80rpx;
  text-align: center;
  font-size: 30rpx;
  font-weight: 600;
  color: #ffffff;
}
</style>
