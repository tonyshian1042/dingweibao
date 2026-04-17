<template>
  <view class="content" :style="{ paddingTop: paddingHeight }">
    <u-toast ref="uToast" />
    <MyLoading ref="loading" />
    <mescroll-body @init="mescrollInit" @down="downCallback" @up="upCallback" height="100vh">
      <Store :store="storeInfo" />
      <Calendar ref="calendar" @updateDate="updateDate" />
      <Tab @change="tabChange" />
      <List
        ref="list"
        :list="list"
        @click="listClickHandle"
        @cancel="listCancelBook"
        @lock="lockSeat"
      />
    </mescroll-body>

    <!-- 预约详情 -->
    <BookDetail
      ref="bookDetail"
      :info="curListData"
      @edit="openEditPopup"
      @del="openCancelPopup"
      @sendSms="sendMessage"
    />
    <!-- 编辑新增预约信息 -->
    <EditBook
      ref="editBook"
      :info="curListData"
      :market="market"
      :date="date"
      @confirm="confirmBook"
    />
    <CancelBook ref="cancelBook" @cancel="cancelBook" />
    <!-- 短信余额不足 -->
    <SmsPopup ref="smsPopup" />
    <MobileTip ref="mobileTip" />
    <BookSuccess ref="bookSuccess" :detail="curListData" />
  </view>
</template>

<script>
import MescrollMixin from '@/components/mescroll-body/mescroll-mixins.js'
import Store from './components/Store'
import Calendar from './components/Calendar'
import Tab from './components/Tab'
import List from './components/List'
import BookDetail from './components/BookDetail'
import EditBook from './components/EditBook'
import CancelBook from './components/CancelBook'
import MobileTip from './components/MobileTip'
import BookSuccess from './components/BookSuccess'
export default {
  mixins: [MescrollMixin],
  components: {
    Store,
    Calendar,
    Tab,
    List,
    BookDetail,
    EditBook,
    CancelBook,
    MobileTip,
    BookSuccess
  },
  data() {
    return {
      curListData: {}, // 当前点击list行数据
      // 列表数据
      list: [],
      paddingHeight: 0,
      date: '', // 日期
      market: {}, // 午晚市数据,初始化一定要传
      storeInfo: {}, // 门店信息
      isLoading: false,
      isMobileTip: false // 是否已经提示过电话弹窗
    }
  },
  onShow() {
    this.$nextTick(() => {
      this.mescroll.resetUpScroll()
    })
    this.$getStore().then(res => {
      this.storeInfo = res
      this.$refs.loading.close()
    })
  },
  onLoad() {
    // #ifdef MP-WEIXIN
    const data = wx.getMenuButtonBoundingClientRect()
    this.paddingHeight = `${data.top}px`
    // #endif
  },
  methods: {
    /**
     * 打开取消预约弹窗
     */
    openCancelPopup() {
      this.$refs.cancelBook.open()
    },
    /**
     * 打开编辑预约信息弹窗
     */
    openEditPopup() {
      this.$refs.editBook.open()
    },
    /**
     * 左滑删除要取消的项
     */
    listCancelBook(data) {
      this.curListData = data
      this.openCancelPopup()
    },
    /**
     * 补发短信
     */
    sendMessage() {
      this.$apis
        .sendBookMessage({
          id: this.curListData.book_id
        })
        .then(res => {
          if (res.code === 1) {
            this.curListData.is_message = true
            this.$refs.uToast.show({
              title: '发送成功',
              type: 'success'
            })
            this.refresh()
          } else if (res.code === 2) {
            this.$refs.smsPopup.open()
          } else {
            this.$refs.uToast.show({
              title: res.msg,
              type: 'error'
            })
          }
        })
    },
    /**
     * 锁定或解锁座位
     */
    lockSeat(data) {
      if (this.$utils.withoutPermission(1)) return
      this.$apis
        .lockSeat({
          date: this.date,
          type: this.market.type,
          id: data.id,
          is_lock: !data.is_lock
        })
        .then(res => {
          if (res.code === 1) {
            this.$refs.uToast.show({
              title: data.is_lock ? '解锁成功' : '锁定成功',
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
    /**
     * 请求取消预约
     */
    cancelBook() {
      const { book_id } = this.curListData
      this.$apis
        .cancelBook({
          id: book_id
        })
        .then(res => {
          if (res.code === 1) {
            this.$refs.uToast.show({
              title: '取消成功',
              position: 'bottom',
              type: 'success'
            })
            this.refresh()
            this.$refs.bookDetail.close()
            this.$refs.cancelBook.close()
          } else {
            this.$refs.uToast.show({
              title: res.msg,
              position: 'bottom',
              type: 'error'
            })
          }
        })
    },
    /**
     * 点击预约列表查看详情（已预约）或者新增预约（未预约）
     */
    listClickHandle(data) {
      if (this.$utils.withoutPermission(1)) return
      const { book_time, is_lock } = data
      if (is_lock) return
      if (book_time) {
        const date = new Date(book_time.replace(/\-/g, '/')) // iOS转一下格式2022-02-02转为2022/02/02
        const hours = date.getHours() < 10 ? `0${date.getHours()}` : date.getHours()
        const minutes = date.getMinutes() < 10 ? `0${date.getMinutes()}` : date.getMinutes()
        data.format_time = `${hours}:${minutes}`
      }
      this.curListData = data
      if (data.book_id) {
        // 有id,打开详情
        this.$refs.bookDetail.open()
      } else {
        this.curListData.format_time = ''
        // 没id,打开新增
        this.$refs.editBook.open()
      }
    },
    /**
     * 更新获取日期
     */
    updateDate(date) {
      this.date = date
      this.list = []
      this.refresh()
    },
    /**
     * 刷新列表数据
     */
    refresh() {
      this.$nextTick(() => {
        this.mescroll.resetUpScroll()
      })
    },
    /**
     * 选择早午市
     */
    tabChange(data) {
      this.market = data
      this.list = []
      this.refresh()
    },
    /**
     * 提交预约或者修改预约
     */
    confirmBook(data) {
      const { format_time, sex, id, book_name, mobile, book_id, book_member, remark } = data
      if (this.$u.test.isEmpty(book_name)) {
        this.$refs.uToast.show({
          title: '请输入姓名',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      if (this.$u.test.isEmpty(format_time)) {
        this.$refs.uToast.show({
          title: '请选择预订时间',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      if (!mobile && !this.isMobileTip) {
        this.$refs.mobileTip.open()
        this.isMobileTip = true
        return
      }
      if (mobile && !this.$u.test.mobile(mobile)) {
        this.$refs.uToast.show({
          title: '请输入正确的手机号',
          position: 'bottom',
          type: 'error'
        })
        return
      }
      if (book_id) {
        // 有book_id修改
        this.$apis
          .bookUpdate({
            seat_id: id,
            book_id: book_id,
            name: book_name,
            sex,
            book_member,
            book_time: `${this.date} ${format_time}`,
            mobile,
            remark
          })
          .then(res => {
            this.isMobileTip = false
            if (res.code === 1) {
              data.book_time = `${this.date} ${format_time}`
              this.curListData = data
              this.curListData.is_message = data.mobile ? true : false // 已发送短信
              this.refresh()
              this.$refs.editBook.close()
              this.$refs.bookDetail.close()
              this.$refs.bookSuccess.open()
            } else if (res.code === 2) {
              // 短信余额不足
              data.book_time = `${this.date} ${format_time}`
              this.curListData = data
              this.curListData.is_message = false // 未发送短信
              this.refresh()
              this.$refs.editBook.close()
              this.$refs.bookDetail.close()
              this.$refs.smsPopup.open()
            } else {
              this.$refs.uToast.show({
                title: res.msg,
                position: 'bottom',
                type: 'error'
              })
            }
          })
          .catch(() => {
            this.isMobileTip = false
          })
      } else {
        // 无book_id新增
        this.$apis
          .addBook({
            seat_id: id,
            type: this.market.type,
            name: book_name,
            sex,
            book_member,
            book_time: `${this.date} ${format_time}`,
            mobile,
            remark
          })
          .then(res => {
            this.isMobileTip = false
            data.book_time = `${this.date} ${format_time}`
            this.curListData = data
            if (res.code === 1) {
              this.curListData.is_message = data.mobile ? true : false // 已发送短信
              this.refresh()
              this.$refs.editBook.close()
              this.$refs.bookSuccess.open()
            } else if (res.code === 2) {
              this.curListData.is_message = false // 未发送短信
              this.refresh()
              this.$refs.editBook.close()
              this.$refs.smsPopup.open()
            } else {
              this.$refs.uToast.show({
                title: res.msg,
                position: 'bottom',
                type: 'error'
              })
            }
          })
          .catch(() => {
            this.isMobileTip = false
          })
      }
    },
    /**
     * 上拉加载
     */
    upCallback(page) {
      if (this.isLoading) return
      this.isLoading = true
      this.$apis
        .getBookList({
          page: page.num,
          size: page.size,
          date: this.date,
          type: this.market.type // 1=午市,2=晚上
        })
        .then(res => {
          this.isLoading = false
          let curPageData = res.data.list
          let curPageLen = curPageData.length
          let totalSize = res.data.total
          if (page.num == 1) this.list = [] //如果是第一页需手动置空列表
          this.list = [...this.list, ...curPageData] //追加新数据
          this.mescroll.endBySize(curPageLen, totalSize)
        })
        .catch(() => {
          this.isLoading = false

          this.mescroll.endErr()
        })
    }
  }
}
</script>

<style lang="scss" scoped>
.content /deep/ .mescroll-body {
  overflow: initial;
}
::v-deep {
  .u-subsection {
    border-radius: 34rpx !important;
    background: #f8f8f8 !important;
  }
  .u-item-bg {
    border-radius: 32rpx !important;
  }
  .u-tag {
    margin-right: 10rpx;
  }
  .u-input__textarea {
    padding: 0 !important;
  }
}
.content {
  position: relative;
  min-height: 100vh;
  background: #f8f8f8;
  &::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 300rpx;
    background: #f33f3d;
  }
}
</style>
