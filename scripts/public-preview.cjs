'use strict';

// Read-only preview: expose only the homepage and this theme's public assets.
const http = require('node:http');
const fs = require('node:fs/promises');
const path = require('node:path');

const port = 9401;
const origin = 'http://127.0.0.1:9400';
const theme = path.resolve(__dirname, '../wordpress-playground/wp-content/themes/shekinah');
const publicFiles = new Map([
  ['/wp-content/themes/shekinah/style.css', ['style.css', 'text/css; charset=utf-8']],
  ['/wp-content/themes/shekinah/navigation.js', ['navigation.js', 'application/javascript; charset=utf-8']],
  ['/wp-content/themes/shekinah/assets/logo.jpg', ['assets/logo.jpg', 'image/jpeg']],
  ...['adoracion-hero', 'biblia', 'celulas', 'ministerios', 'escuela', 'mensajes'].map((name) => [
    `/wp-content/themes/shekinah/assets/maqueta/${name}.jpg`,
    [`assets/maqueta/${name}.jpg`, 'image/jpeg'],
  ]),
]);

http.createServer(async (req, res) => {
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('Cache-Control', 'no-store');
  if (!['GET', 'HEAD'].includes(req.method)) {
    res.writeHead(405, { Allow: 'GET, HEAD' });
    return res.end('Método no permitido');
  }
  const pathname = new URL(req.url, 'http://127.0.0.1').pathname;
  try {
    if (pathname === '/') {
      const upstream = await fetch(origin + '/', {
        headers: { Cookie: 'playground_auto_login_already_happened=1' },
        redirect: 'manual',
        signal: AbortSignal.timeout(10000),
      });
      if (upstream.status !== 200 || upstream.headers.has('set-cookie')) throw new Error('Vista pública no disponible');
      const html = await upstream.text();
      if (html.includes('id="wpadminbar"') || html.includes('id="wp-toolbar"')) throw new Error('La página contiene una sesión de administrador');
      const publicHtml = html.replaceAll(origin, '');
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      return res.end(req.method === 'HEAD' ? undefined : publicHtml);
    }
    const asset = publicFiles.get(pathname);
    if (!asset) {
      res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
      return res.end('Página no disponible en la vista previa.');
    }
    const content = await fs.readFile(path.join(theme, asset[0]));
    res.writeHead(200, { 'Content-Type': asset[1] });
    return res.end(req.method === 'HEAD' ? undefined : content);
  } catch {
    res.writeHead(503, { 'Content-Type': 'text/plain; charset=utf-8' });
    return res.end('Vista previa no disponible. Comprueba que WordPress esté iniciado.');
  }
}).listen(port, '127.0.0.1', () => {
  console.log(`Vista previa de solo lectura: http://127.0.0.1:${port}`);
});
