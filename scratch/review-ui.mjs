import { writeFile } from 'node:fs/promises';
const pages = await (await fetch('http://127.0.0.1:9228/json')).json();
const ws = new WebSocket(pages[0].webSocketDebuggerUrl);
await new Promise(resolve => ws.addEventListener('open', resolve, { once: true }));
let serial = 0;
const pending = new Map();
ws.addEventListener('message', ({data}) => { const result = JSON.parse(data); if (result.id) { pending.get(result.id)?.(result); pending.delete(result.id); } });
const send = (method, params = {}) => new Promise(resolve => { const id = ++serial; pending.set(id, resolve); ws.send(JSON.stringify({id, method, params})); });
await send('Page.enable');
for (const [name, path, width, height] of [['landing-desktop','/',1440,1000], ['landing-mobile','/',390,844], ['login-mobile','/login',390,844]]) {
  await send('Emulation.setDeviceMetricsOverride', {width,height,deviceScaleFactor:1,mobile:width<500});
  await send('Page.navigate',{url:'http://127.0.0.1:8088'+path});
  await new Promise(resolve => setTimeout(resolve, 1800));
  const check = await send('Runtime.evaluate', {expression: `JSON.stringify({title:document.title,width:innerWidth,scroll:document.documentElement.scrollWidth,heading:document.querySelector('h1')?.innerText,styles:!!document.querySelector('link[href*="design-system"]'),errors:document.body.innerText.includes('Stack trace')})`,returnByValue:true});
  console.log(name, check.result?.result?.value);
  if (path === '/login') {
    console.log('password toggle', (await send('Runtime.evaluate',{expression:`document.querySelector('[data-password-toggle]').click();document.getElementById('password').type`,returnByValue:true})).result?.result?.value);
  }
  const shot = await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});
  await writeFile('scratch/'+name+'.png',Buffer.from(shot.result.data,'base64'));
}
await send('Browser.close');
ws.close();
