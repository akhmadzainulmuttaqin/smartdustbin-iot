import {writeFile} from 'node:fs/promises';
const pages = await (await fetch('http://127.0.0.1:9228/json')).json();
const ws = new WebSocket(pages[0].webSocketDebuggerUrl);
await new Promise(r => ws.addEventListener('open',r,{once:true}));
let id=0; const pending = new Map(); const errors=[];
ws.addEventListener('message',({data})=>{const result=JSON.parse(data); if(result.id){pending.get(result.id)?.(result);pending.delete(result.id);} if(result.method==='Runtime.exceptionThrown')errors.push(result.params.exceptionDetails.text);});
const send=(method,params={})=>new Promise(resolve=>{const key=++id;pending.set(key,resolve);ws.send(JSON.stringify({id:key,method,params}));});
const evaluate=async expression=>(await send('Runtime.evaluate',{expression,returnByValue:true})).result?.result?.value;
await send('Page.enable'); await send('Runtime.enable');
async function visit(name,path,width=1440,height=1050){
 await send('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:width<500});
 await send('Page.navigate',{url:'http://127.0.0.1:8088'+path});
 await new Promise(r=>setTimeout(r,1400));
 console.log(name,await evaluate('JSON.stringify({title:document.title,width:innerWidth,scroll:document.documentElement.scrollWidth,h1:document.querySelector("h1")?.innerText})'));
 await new Promise(r=>setTimeout(r,700));
 const shot=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});
 await writeFile('scratch/frontend-'+name+'.png',Buffer.from(shot.result.data,'base64'));
}
await send('Page.addScriptToEvaluateOnNewDocument',{source:`window.monitorFail=false;window.fetch=async()=>{if(window.monitorFail)throw Error('offline');return {ok:true,json:async()=>({success:true,data:[{id:1,name:'Lobby bin',capacity:24,status:'active',last_seen:'a few seconds'},{id:2,name:'Lobby bin',capacity:65,status:'offline',last_seen:'5 minutes'},{id:3,name:'Food Court bin',capacity:92,status:'maintenance',last_seen:'a minute'}]})}};`});
for (const width of [1440,390]) {
 await visit('monitor-'+width,'/monitor-preview.html',width,1050);
 await evaluate(`document.querySelector('[data-device-monitor]').scrollIntoView({block:'start'})`);
 await new Promise(r=>setTimeout(r,700));
 const shot=await send('Page.captureScreenshot',{format:'png'});await writeFile('scratch/monitor-'+width+'.png',Buffer.from(shot.result.data,'base64'));
 const info=await evaluate(`({overflow:document.documentElement.scrollWidth>innerWidth,values:[...document.querySelectorAll('[data-device-level]')].map(e=>e.textContent),states:[...document.querySelectorAll('[data-device-status]')].map(e=>e.textContent)})`);
 console.log(width,JSON.stringify(info));if(info.overflow||info.values.join()!=='24%,65%,92%')throw Error('Monitor layout or ID update failed');
}
await evaluate(`window.monitorFail=true;document.querySelector('[data-monitor-refresh]').click()`);
await new Promise(r=>setTimeout(r,200));
console.log('failure state',await evaluate(`document.querySelector('[data-monitor-connection]').textContent`));
await evaluate(`window.monitorFail=false;document.querySelector('[data-monitor-refresh]').click()`);
await new Promise(r=>setTimeout(r,200));
console.log('recovered',await evaluate(`document.querySelector('[data-monitor-connection]').dataset.state`));
console.log('errors',JSON.stringify(errors));await send('Browser.close');ws.close();

