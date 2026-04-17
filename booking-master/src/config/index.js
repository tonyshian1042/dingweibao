const CONFIG = {
  //开发环境配置
  development: {
    name: '订位宝',
    baseUrl: 'http://100.68.5.75:8081/api/index',
    // baseUrl: 'http://ceshidz.yifengshuyuan.com/api/index',
    // baseUrl: 'https://dz.yifengshuyuan.com/api/index',
    version: '1.2.0'
  },

  //生产环境配置
  production: {
    name: '订位宝',
    // baseUrl: 'http://ceshidz.yifengshuyuan.com/api/index',
    baseUrl: 'https://dz.yifengshuyuan.com/api/index',
    version: '1.2.0'
  }
}
export default CONFIG[process.env.NODE_ENV]
