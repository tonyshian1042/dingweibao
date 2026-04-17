<script>
export default {
  onLaunch: function() {},
  onShow: function() {},
  onHide: function() {}
}
</script>

<style lang="scss">
/*每个页面公共css */
@import 'uview-ui/index.scss';

body,
html,
page {
  background: #fff;
  font-family: -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Helvetica, Segoe UI, Arial,
    Roboto, 'PingFang SC', 'miui', 'Hiragino Sans GB', 'Microsoft Yahei', sans-serif;
}

.content {
  // max-width: 750px;
  margin: 0 auto;
}

image,
img {
  display: block;
  will-change: transform;
}

view {
  box-sizing: border-box;
  -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
  -webkit-tap-highlight-color: transparent;
  outline: none;
  background: none;
  text-decoration: none;
}

::v-deep {
  .u-input__textarea {
    padding: 0 !important;
  }
}
::-webkit-scrollbar {
  width: 0;
  height: 0;
  background-color: transparent;
  color: transparent;
  display: none;
}
</style>
