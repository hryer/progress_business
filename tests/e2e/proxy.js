// Minimal prefix-stripping reverse proxy, the same job Caddy does in production:
// http://127.0.0.1:PREFIX_PORT/demo/progress_business/x  ->  PREFIX_UPSTREAM/x
const http = require('http');

const upstream = new URL(process.env.PREFIX_UPSTREAM || 'http://127.0.0.1:8080');
const port = Number(process.env.PREFIX_PORT || 19179);
const prefix = (process.env.PREFIX || '/demo/progress_business/').replace(/\/?$/, '/');

http
  .createServer((req, res) => {
    if (!req.url.startsWith(prefix) && req.url !== prefix.slice(0, -1)) {
      res.writeHead(404, { 'content-type': 'text/plain' });
      res.end('not under prefix');
      return;
    }
    const path = '/' + req.url.slice(prefix.length);
    const headers = { ...req.headers, host: upstream.host, 'x-forwarded-proto': 'http', 'x-forwarded-prefix': prefix.slice(0, -1) };
    const out = http.request(
      { hostname: upstream.hostname, port: upstream.port || 80, method: req.method, path, headers },
      (up) => {
        res.writeHead(up.statusCode || 502, up.headers);
        up.pipe(res);
      }
    );
    out.on('error', () => {
      res.writeHead(502);
      res.end('upstream error');
    });
    req.pipe(out);
  })
  .listen(port, '127.0.0.1');
