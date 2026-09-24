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
await visit('dark-login','/login');
await evaluate(`document.getElementById('email').value='admin@gmail.com';document.getElementById('password').value=${JSON.stringify(process.env.SD_REVIEW_PASSWORD)};document.querySelector('.auth-form-panel form').requestSubmit();`);
await new Promise(r=>setTimeout(r,900));
await visit('dark-navigation','/super-admin/dashboard');
console.log('colors',await evaluate(`JSON.stringify({sidebar:getComputedStyle(document.querySelector('.workspace-sidebar')).backgroundColor,active:getComputedStyle(document.querySelector('.custom-nav .active')).color,tabs:getComputedStyle(document.querySelector('.nav-pills')).backgroundColor})`));
await visit('dark-navigation-mobile','/super-admin/dashboard',390,844);
await evaluate(`document.querySelector('.workspace-menu-toggle').click()`);
console.log('mobile menu',await evaluate(`getComputedStyle(document.querySelector('.custom-nav')).display`));
console.log('runtime errors',JSON.stringify(errors));
await send('Browser.close');ws.close();
