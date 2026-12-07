#!/usr/bin/env python3
import argparse
import http.client
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import urlsplit


class TenantProxy(BaseHTTPRequestHandler):
    protocol_version = 'HTTP/1.0'
    excluded = {'connection', 'proxy-connection', 'keep-alive', 'transfer-encoding', 'te', 'trailer', 'upgrade'}

    def forward(self):
        address = urlsplit(self.path if self.path.startswith('http://') else 'http://' + self.headers.get('Host', '') + self.path)
        domain = self.server.base_domain
        if address.scheme != 'http' or address.username or not address.hostname or not (
            address.hostname == domain or address.hostname.endswith('.' + domain)
        ):
            self.send_error(403, 'This development proxy only forwards ClientQ tenant requests.')
            return
        if self.headers.get('Transfer-Encoding'):
            self.send_error(411, 'Content-Length is required.')
            return
        try:
            length = int(self.headers.get('Content-Length', '0'))
        except ValueError:
            self.send_error(400, 'Invalid Content-Length.')
            return
        if not 0 <= length <= 4 * 1024 * 1024:
            self.send_error(413, 'Request too large.')
            return
        body = self.rfile.read(length) if length else None
        headers = {name: value for name, value in self.headers.items() if name.lower() not in self.excluded}
        headers['Host'] = address.netloc
        headers['Connection'] = 'close'
        path = address.path or '/'
        if address.query:
            path += '?' + address.query
        upstream = http.client.HTTPConnection(self.server.upstream_host, self.server.upstream_port, timeout=90)
        started = False
        try:
            upstream.request(self.command, path, body, headers)
            response = upstream.getresponse()
            self.send_response(response.status)
            for name, value in response.getheaders():
                if name.lower() not in self.excluded:
                    self.send_header(name, value)
            self.send_header('Connection', 'close')
            self.end_headers()
            started = True
            if self.command != 'HEAD':
                while chunk := response.read1(65536):
                    self.wfile.write(chunk)
                    self.wfile.flush()
        except (BrokenPipeError, ConnectionResetError):
            self.log_error('Client disconnected.')
        except (OSError, http.client.HTTPException) as error:
            self.log_error('Upstream request failed: %s', error)
            if not started:
                self.send_error(502, 'The local ClientQ server is unavailable.')
        finally:
            upstream.close()
            self.close_connection = True

    do_GET = forward
    do_POST = forward
    do_PUT = forward
    do_PATCH = forward
    do_DELETE = forward
    do_HEAD = forward
    do_OPTIONS = forward


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description='Local-only Android emulator proxy preserving ClientQ tenant hosts.')
    parser.add_argument('--port', type=int, default=8099)
    parser.add_argument('--upstream-host', default='127.0.0.1')
    parser.add_argument('--upstream-port', type=int, default=8080)
    parser.add_argument('--base-domain', default='clientq.local')
    args = parser.parse_args()
    server = ThreadingHTTPServer(('127.0.0.1', args.port), TenantProxy)
    server.upstream_host = args.upstream_host
    server.upstream_port = args.upstream_port
    server.base_domain = args.base_domain
    print(f'ClientQ development proxy ready on 127.0.0.1:{args.port}', flush=True)
    server.serve_forever()
