// BrowserSync config: proxy the local site for front-end live reload.
// wp-admin doesn't work through the proxy (blank block editor, saves failing on
// CORS), so admin and login pages are redirected to the real local server.
const target = 'http://127.0.0.1:8888';

module.exports = {
  proxy: `${target}/30fe/`,
  files: ['**/*.php', 'build/*.js', 'build/*.css'],
  ignore: ['node_modules/**'],
  middleware: [
    (req, res, next) => {
      const isAdmin = /^\/30fe\/(wp-admin|wp-login\.php)/.test(req.url);
      // Front-end AJAX stays on the proxy
      if (req.method !== 'GET' || !isAdmin || req.url.includes('admin-ajax.php')) return next();
      res.writeHead(302, { Location: target + req.url });
      res.end();
    },
  ],
};
