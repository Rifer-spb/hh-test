module.exports = {
  transpileDependencies: true,
  configureWebpack: {
    devtool: 'source-map',
    performance: {
      hints: process.env.NODE_ENV === 'development' ? "warning" : false
    }
  },
  devServer: {
    host: '0.0.0.0' //localhost
  },
  chainWebpack: config => {
    //config.resolve.alias.set('vue', '@vue/compat');
    config.module
      .rule('vue')
      .use('vue-loader')
      .tap(options => {
        return {
          ...options,
          compilerOptions: {
            compatConfig: {
              MODE: 2
            }
          }
        }
      })
  },
};
