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
await visit('workflow-report','/workflow-review-report.html',390,1000);
console.log('photo controls',await evaluate(`(()=>{const input=document.getElementById('evidence_image');return {visible:input.getBoundingClientRect().height>0,required:input.required}})()`));
await evaluate(`(()=>{const input=document.getElementById('evidence_image'), files=new DataTransfer();files.items.add(new File([new Uint8Array([137,80,78,71])],'test.png',{type:'image/png'}));input.files=files.files;previewImage(input)})()`);
await new Promise(r=>setTimeout(r,300));
const result=await evaluate(`(()=>{const remove=document.querySelector('#imagePreviewContainer button'),input=document.getElementById('evidence_image');const visible=remove.getBoundingClientRect().height>0;remove.click();return {removeVisible:visible,cleared:input.files.length===0,previewHidden:document.getElementById('imagePreviewContainer').classList.contains('d-none')}})()`);
console.log('photo removal',JSON.stringify(result));
if(!result.removeVisible||!result.cleared||!result.previewHidden)throw Error('Photo removal failed');
await visit('workflow-schedules','/workflow-review-schedules.html',1440,1000);
console.log('schedule controls',await evaluate(`({forms:document.querySelectorAll('form[action*="/schedules/"]').length,status:document.querySelector('select[name="status"]').value,unknown:document.body.innerText.includes('UNKNOWN')})`));
console.log('runtime errors',JSON.stringify(errors));
await send('Browser.close');ws.close();
