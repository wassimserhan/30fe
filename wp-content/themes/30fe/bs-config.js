// BrowserSync config: proxy the local site but never inject the client script
// into wp-admin (it breaks the block editor, leaving edit screens blank).
module.exports = {
  proxy: 'http://127.0.0.1:8888/30fe/',
  files: ['**/*.php', 'build/*.js', 'build/*.css'],
  ignore: ['node_modules/**'],
  snippetOptions: {
    blacklist: ['/30fe/wp-admin/**', '/wp-admin/**', '/30fe/wp-login.php'],
  },
};
