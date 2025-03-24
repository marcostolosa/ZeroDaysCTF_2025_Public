import pty from 'node-pty';
import { createWebSocketStream, WebSocketServer } from 'ws';
import { parse } from 'url';
import { promises as fs } from 'fs';
import http from 'http';
import * as path from 'path';

const port = 80;

const requestListener = function (req, res) {
	var filePath = '/app' + req.url;
    if (filePath == '/app/')
        filePath = '/app/index.html';
	filePath = path.normalize(filePath);
	if(!filePath.startsWith('/app/')){
		console.log('Path traversal attempt rejected: '+req.url);
		res.writeHead(500);
		res.end("error");
        return;
	}
	var extname = path.extname(filePath);
	var contentType = 'text/html';
    switch (extname) {
        case '.js':
            contentType = 'text/javascript';
            break;
        case '.css':
            contentType = 'text/css';
            break;
        case '.json':
            contentType = 'application/json';
            break;
        case '.png':
            contentType = 'image/png';
            break;
        case '.jpg':
            contentType = 'image/jpg';
            break;
        case '.wav':
            contentType = 'audio/wav';
            break;
    }
    fs.readFile(filePath)
        .then(contents => {
            res.setHeader("Content-Type", contentType);
            res.writeHead(200);
            res.end(contents);
        })
        .catch(err => {
            res.writeHead(500);
            res.end("error");
            //res.end(err);
        });
};

const server = http.createServer(requestListener);

const wss = new WebSocketServer({ noServer: true });
wss.on('connection', (ws) => {
    console.log('new connection');
    const duplex = createWebSocketStream(ws, { encoding: 'utf8' });
    const proc = pty.spawn('sudo', ['-u','layperson','ash'], { name: 'xterm-color', cwd: '/home/layperson/'});
    const onData = proc.onData((data) => duplex.write(data));
    const exit = proc.onExit(() => {
        console.log("process exited");
        onData.dispose();
        exit.dispose();
    });

    duplex.on('data', (data) => proc.write(data.toString()));

    ws.on('close', function () {
        console.log('stream closed');
        proc.kill();
        duplex.destroy();
    });
});

server.on('upgrade', function upgrade(request, socket, head) {
  const { pathname } = parse(request.url);
  if (pathname === '/') {
    wss.handleUpgrade(request, socket, head, function done(ws) {
        wss.emit('connection', ws, request);
    });
  } else {
    socket.destroy();
  }
});

server.listen(port);
