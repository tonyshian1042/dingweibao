<template>
  <view class="u-wrap">
    <u-toast ref="uToast" />
    <view class="u-menu-wrap">
      <scroll-view
        scroll-y
        scroll-with-animation
        class="u-tab-view menu-scroll-view"
        :scroll-top="scrollTop"
      >
        <view
          v-for="(item, index) in list"
          :key="index"
          class="u-tab-item"
          :class="[current == index ? 'u-tab-item-active' : '']"
          :data-current="index"
          @tap.stop="swichMenu(index)"
        >
          <text class="u-line-1">{{ item.name }}</text>
        </view>
        <view class="btn-view">
          <view class="edit-btn" @tap="openEditAreaPopup">
            <u-icon name="edit-pen" color="#f33f3d" size="28"></u-icon>
            <text>区域管理</text>
          </view>
        </view>
      </scroll-view>
      <view style="height:100vh" v-if="isReady">
        <block v-for="(item, index) in list" :key="index">
          <scroll-view scroll-y class="right-box" v-if="current == index">
            <view class="page-view">
              <view class="class-item">
                <view class="item-title" v-if="item.seat_list.length > 0">
                  <text>座位统计：{{ item.seat_list.length || 0 }}个</text>
                </view>
                <view class="item-container">
                  <view
                    class="thumb-box"
                    @tap="seatDetailShow(item1)"
                    v-for="(item1, index1) in item.seat_list"
                    :key="item1.id"
                  >
                    <view class="left">
                      <image src="@/static/images/seat.png" class="seat-icon" />
                      <text class="name u-line-1">{{ item1.name }}</text>
                    </view>
                    <!-- <text class="no">{{ item1.type }}</text> -->
                    <view class="right" v-if="isEdit">
                      <u-checkbox
                        class="checkbox"
                        v-model="item1.checked"
                        activeColor="#fa3533"
                        @change="checkChange($event, index, index1)"
                      ></u-checkbox>
                    </view>
                    <view class="right" v-else>
                      <text class="num">{{ item1.member_num }}</text>
                      <text>人</text>
                      <view class="icon">
                        <u-icon name="arrow-right" color="#9EA6B1" size="22"></u-icon>
                      </view>
                    </view>
                  </view>
                </view>
              </view>
            </view>
            <view class="empty-view" v-if="item.seat_list.length == 0 || !item.seat_list">
              <image src="@/static/images/empty_1.png" class="icon" />
              <view class="title">暂未设置座位</view>
              <view class="desc">请先添加座位后使用预约功能</view>
              <view class="add" @tap="addSeat">
                <u-icon name="plus" color="#ffffff" size="30"></u-icon>
                <text>新增座位</text>
              </view>
            </view>
          </scroll-view>
        </block>
        <view class="edit-bar" v-if="list[current].seat_list.length > 0 && !isEdit">
          <view class="btn" @tap="openEdit">编辑座位</view>
          <view class="btn" @tap="addSeat">
            <u-icon name="plus" color="#ffffff" size="30"></u-icon>
            <text>新增座位</text>
          </view>
        </view>
        <view class="edit-bar" v-if="isEdit">
          <view class="del" @tap="delSeat">
            <text>删除</text>
            <text v-if="delArr.length">已选{{ delArr.length }}项</text>
          </view>
          <view class="done" @tap="confirmEdit">完成</view>
        </view>
      </view>
    </view>
    <EditArea ref="editArea" @refresh="refresh" />
    <EditSeat ref="editSeat" :detail="curSeatDeatil" @refresh="refresh" />
    <!-- 新增座位信息 -->
    <Seat
      ref="seatDetail"
      :detail="curSeatDeatil"
      @refresh="refresh"
      @edit="editPopup"
      @close="showBar = true"
    />
  </view>
</template>
<script>
import EditArea from './components/EditArea'
import EditSeat from './components/EditSeat'
import Seat from './components/Seat'
export default {
  components: {
    EditArea,
    EditSeat,
    Seat
  },
  data() {
    return {
      isEdit: false,
      list: [],
      scrollTop: 0, //tab标题的滚动条位置
      current: 0, // 预设当前项的值
      menuHeight: 0, // 左边菜单的高度
      menuItemHeight: 0, // 左边菜单item的高度
      isReady: false,
      isEdit: false,
      curSeatDeatil: {}, // 当前点击的详情
      delArr: []
    }
  },
  watch: {
    list: {
      handler(val) {
        let delArr = []
        val.map(item => {
          if (item.seat_list?.length) {
            item.seat_list.map(it => {
              if (it.checked) {
                delArr.push(it.id)
              }
            })
          }
        })
        this.delArr = delArr
      },
      deep: true
    }
  },
  onShow() {
    this.getSeatList()
  },
  methods: {
    delSeat() {
      if (this.delArr.length === 0) {
        this.$refs.uToast.show({
          title: '请选择删除项',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      this.$apis
        .delSeat({
          ids: this.delArr.join(',')
        })
        .then(res => {
          if (res.code === 1) {
            this.isEdit = false
            this.$refs.uToast.show({
              title: '删除成功',
              position: 'bottom',
              type: 'success'
            })
            this.refresh()
          } else {
            this.$refs.uToast.show({
              title: res.msg,
              position: 'bottom',
              type: 'error'
            })
          }
        })
    },
    checkChange(e, index, index1) {
      let list = this.list
      list[index].seat_list[index1].checked = e.value
      this.$set(this.list[index].seat_list, index1, list[index].seat_list[index1])
    },
    confirmEdit() {
      this.isEdit = false
      this.list.map(item => {
        if (item.seat_list?.length) {
          item.seat_list.map(it => {
            it.checked = false
          })
        }
      })
      this.delArr = []
    },
    openEdit() {
      if (this.$utils.withoutPermission(2)) return
      this.isEdit = true
    },
    /**
     * 新增座位
     */
    addSeat() {
      if (this.$utils.withoutPermission(2)) return
      this.curSeatDeatil = {
        categoryId: this.list[this.current].id,
        categoryName: this.list[this.current].name
      }
      this.$refs.editSeat.open()
    },
    refresh(curSeatDeatil) {
      this.curSeatDeatil = curSeatDeatil || {}
      this.getSeatList()
    },
    openEditAreaPopup() {
      this.$refs.editArea.open()
    },
    editPopup() {
      this.$refs.editSeat.open()
    },
    /**
     * 座位详情
     */
    seatDetailShow(detail) {
      if (this.$utils.withoutPermission(2)) return
      if (this.isEdit) return
      this.curSeatDeatil = detail
      this.curSeatDeatil.categoryId = this.list[this.current].id
      this.curSeatDeatil.categoryName = this.list[this.current].name
      this.$refs.seatDetail.open()
      // this.showBar = false
    },
    /**
     * 获取列表
     */
    getSeatList() {
      this.$apis.seatcateAllList().then(res => {
        if (res.code === 1) {
          this.list = res.data.list
          this.list.map(item => {
            if (item.seat_list?.length) {
              item.seat_list.map(it => {
                it.checked = false
              })
            }
          })
          this.isReady = true
        }
      })
    },
    // 点击左边的栏目切换
    async swichMenu(index) {
      if (index == this.current) return
      this.current = index
      this.list.map(item => {
        if (item.seat_list?.length) {
          item.seat_list.map(it => {
            it.checked = false
          })
        }
      })
      this.isEdit = false
      this.delArr = []
      // 如果为0，意味着尚未初始化
      if (this.menuHeight == 0 || this.menuItemHeight == 0) {
        await this.getElRect('menu-scroll-view', 'menuHeight')
        await this.getElRect('u-tab-item', 'menuItemHeight')
      }
      // 将菜单菜单活动item垂直居中
      this.scrollTop = index * this.menuItemHeight + this.menuItemHeight / 2 - this.menuHeight / 2
    },
    // 获取一个目标元素的高度
    getElRect(elClass, dataVal) {
      new Promise((resolve, reject) => {
        const query = uni.createSelectorQuery().in(this)
        query
          .select('.' + elClass)
          .fields({ size: true }, res => {
            // 如果节点尚未生成，res值为null，循环调用执行
            if (!res) {
              setTimeout(() => {
                this.getElRect(elClass)
              }, 10)
              return
            }
            this[dataVal] = res.height
          })
          .exec()
      })
    }
  }
}
</script>

<style lang="scss" scoped>
::v-deep {
  .u-checkbox {
    display: initial !important;
  }
}
.u-wrap {
  height: calc(100vh);
  /* #ifdef H5 */
  height: calc(100vh - var(--window-top));
  /* #endif */
  display: flex;
  flex-direction: column;
  position: relative;
  background: #f33f3d;
}

.u-menu-wrap {
  flex: 1;
  display: flex;
  overflow: hidden;
  border-radius: 20rpx 20rpx 0 0;
  background: #fff;
}

.u-tab-view {
  height: 100%;
  background: #f8f8f8;
  width: 240rpx;
}

.u-tab-item {
  width: 240rpx;
  height: 110rpx;
  background: #f8f8f8;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  font-weight: 400;
  line-height: 1;
  color: #4f555b;
  font-size: 28rpx;
  padding-left: 40rpx;
}

.u-tab-item-active {
  position: relative;
  color: #202123;
  font-size: 30rpx;
  font-weight: 600;
  background: #fff;
}

.u-tab-item-active::before {
  content: '';
  position: absolute;
  border-left: 6rpx solid #f33f3d;
  height: 44rpx;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
}
.btn-view {
  padding-bottom: 40rpx;
}
.edit-btn {
  width: 182rpx;
  height: 55rpx;
  border-radius: 55rpx;
  border: 1rpx solid #ffb6aa;
  box-sizing: border-box;
  background: #ffffff;
  text-align: center;
  color: #f33f3d;
  font-size: 28rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 28rpx auto 0;
  text {
    margin-left: 10rpx;
  }
}

.right-box {
  background-color: rgb(255, 255, 255);
  height: calc(100% - 100rpx);
  width: calc(100vw - 240rpx);
}

.page-view {
  padding: 0 30rpx 30rpx 30rpx;
}

.class-item {
  margin-bottom: 30rpx;
  background-color: #fff;
  border-radius: 8rpx;
  &:last-child {
    margin-bottom: 0;
  }
}

.item-title {
  font-size: 24rpx;
  font-weight: 400;
  color: #4f555b;
  height: 74rpx;
  line-height: 74rpx;
}

.item-container {
  display: flex;
  flex-wrap: wrap;
}

.thumb-box {
  width: 100%;
  display: flex;
  align-items: center;
  margin-top: 40rpx;
  padding: 24rpx 20rpx;
  color: #202123;
  font-size: 28rpx;
  font-weight: 600;
  height: 87rpx;
  border-radius: 10rpx;
  background: #ffffff;
  box-shadow: 0rpx 3rpx 18rpx #00000014;
  &:first-child {
    margin-top: 0;
  }
  .left {
    display: flex;
    align-items: center;
    width: 70%;
    flex: 1;
    .name {
      margin-left: 6rpx;
      flex: 1;
    }
    .seat-icon {
      flex-shrink: 0;
      width: 24rpx;
      height: 24rpx;
    }
    .no {
      color: #636d8f;
      margin-left: 10rpx;
      flex: 1;
    }
  }
  .right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    width: 30%;
    .num {
      color: #f33f3d;
    }
  }
}
.edit-bar {
  width: 100%;
  display: flex;
  padding: 30rpx;
  height: 100rpx;
  align-items: center;
  justify-content: center;
  background: #fff;
  .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1;
    height: 80rpx;
    border-radius: 80rpx;
    border: 3rpx solid #ffb6aa;
    box-sizing: border-box;
    background: #fff1ef;
    color: #ff5b4c;
    font-weight: 500;
    font-size: 30rpx;
    &:last-child {
      margin-left: 10rpx;
      background: #f33f3d;
      color: #ffffff;
      border: none;
    }
    text {
      margin-left: 8rpx;
    }
  }
  .del {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 274rpx;
    padding: 0 50rpx;
    height: 64rpx;
    border-radius: 64rpx;
    border: 3rpx solid #ffb6aa;
    box-sizing: border-box;
    background: #fff1ef;
    color: #ff5b4c;
    font-weight: 500;
    font-size: 30rpx;
  }
  .done {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 156rpx;
    height: 64rpx;
    border-radius: 64rpx;
    background: #4f555b;
    color: #ffffff;
    font-weight: 600;
    font-size: 30rpx;
    margin-left: 20rpx;
  }
}
.empty-view {
  display: flex;
  align-items: center;
  flex-direction: column;
  margin-top: 120rpx;
  .icon {
    width: 200rpx;
    height: 200rpx;
  }
  .title {
    margin-top: 100rpx;
    font-size: 30rpx;
    font-weight: 500;
    color: #202123;
  }
  .desc {
    margin-top: 4rpx;
    font-size: 24rpx;
    font-weight: 400;
    color: #9ea6b1;
  }
  .add {
    margin-top: 78rpx;
    width: 290rpx;
    height: 86rpx;
    background: #f33f3d;
    border-radius: 86rpx;
    font-size: 30rpx;
    font-weight: 500;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    text {
      margin-left: 20rpx;
    }
  }
}
</style>
