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
 const shot=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});
 await writeFile('scratch/frontend-'+name+'.png',Buffer.from(shot.result.data,'base64'));
}
for(const [name,width,height] of [['users',1440,1050],['users',390,1000],['tasks',1440,1050],['devices',1440,1050],['dashboard',1440,1050],['dashboard',900,1100]]) {
 await visit('stats-'+name+'-'+width,'/stats-review-'+name+'.html',width,height);
 const metrics=await evaluate(`(()=>{const cards=[...document.querySelectorAll('.statistics-grid .stats-glass')];return {overflow:document.documentElement.scrollWidth>innerWidth,cards:cards.map(c=>{const r=c.getBoundingClientRect(),i=c.querySelector('.glass-icon-circle,.glass-icon'),b=i.getBoundingClientRect();return {height:r.height,centered:Math.abs(r.x+r.width/2-b.x-b.width/2)<1,icon:getComputedStyle(i).color,label:getComputedStyle(c.querySelector('p')).color}})}})()`);
 console.log(name,width,JSON.stringify(metrics));
 if(metrics.overflow||metrics.cards.some(c=>!c.centered)) throw new Error('Layout regression');
}
console.log('runtime errors',JSON.stringify(errors));
await send('Browser.close');ws.close();
