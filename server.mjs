// Node.js 24 LTS. Alleen op loopback, achter een HTTPS-proxy.
import {createServer} from 'node:http';
import {readFileSync,mkdirSync} from 'node:fs';
import {join} from 'node:path';
import {randomBytes} from 'node:crypto';
import {DatabaseSync} from 'node:sqlite';
import {homedir} from 'node:os';
const port=Number(process.env.PORT||3080);
const origin=process.env.PUBLIC_ORIGIN||'http://127.0.0.1:'+port;
if(new URL(origin).origin!==origin||(!origin.startsWith('https://')&&origin!=='http://127.0.0.1:'+port))throw Error('Gebruik een HTTPS-origin zonder pad');
const html=readFileSync(new URL('./Wachtwoordtool.html',import.meta.url),'utf8').replace('<head>','<head><meta name="intraflow-server" content="1">');
if(!html.includes('name="intraflow-server"'))throw Error('HTML ontbreekt');
const dir=process.env.DATA_DIR||join(homedir(),'.intraflow-wachtwoord');
mkdirSync(dir,{recursive:true,mode:0o700});
const db=new DatabaseSync(join(dir,'links.sqlite'));
db.exec('PRAGMA secure_delete=ON; PRAGMA busy_timeout=3000; CREATE TABLE IF NOT EXISTS links(id TEXT PRIMARY KEY,iv TEXT,ct TEXT,until INTEGER); CREATE INDEX IF NOT EXISTS expiry ON links(until)');
const cleanup=db.prepare('DELETE FROM links WHERE until<=?');
const purge=()=>cleanup.run(Date.now());
purge();setInterval(purge,60000).unref();
const insert=db.prepare('INSERT INTO links VALUES (?,?,?,?)');
const consume=db.prepare('DELETE FROM links WHERE id=? AND until>? RETURNING iv,ct');
const ttl=new Map(Object.entries({'5min':300,'10min':600,'1hour':3600,'1day':86400,'1week':604800}));
let budget=60;setInterval(()=>budget=60,60000).unref();
const server=createServer(async(req,res)=>{
 res.setHeader('Cache-Control','no-store');
 res.setHeader('Referrer-Policy','no-referrer');
 res.setHeader('X-Content-Type-Options','nosniff');
 res.setHeader('Content-Security-Policy',"frame-ancestors 'none'; object-src 'none'; base-uri 'none'");
 const send=(status,data={})=>{res.writeHead(status,{'Content-Type':'application/json'});res.end(JSON.stringify(data))};
 try{
  if(req.method==='GET'&&req.url==='/'){res.writeHead(200,{'Content-Type':'text/html; charset=utf-8'});return res.end(html)}
  if(req.method!=='POST'||!['/api/create','/api/read'].includes(req.url))return send(404);
  if(req.headers.origin!==origin||req.headers['content-type']!=='application/json'||req.headers['x-requested-with']!=='JSONHttpRequest')return send(403);
  if(!Number(req.headers['content-length'])||Number(req.headers['content-length'])>1024)return send(413);
  let raw='';for await(const chunk of req)raw+=chunk;
  let data;try{data=JSON.parse(raw)}catch{return send(400)}
  if(!data||typeof data!=='object')return send(400);
  if(req.url==='/api/read'){
   if(typeof data.id!=='string'||!/^[a-f0-9]{48}$/.test(data.id))return send(400);
   const item=consume.get(data.id,Date.now());
   return item?send(200,item):send(410)
  }
  const {iv,ct,expire}=data;
  if(Object.keys(data).length!==3||!ttl.has(expire)||typeof iv!=='string'||typeof ct!=='string'||!/^[a-zA-Z0-9+/]{16}$/.test(iv)||ct.length<24||ct.length>256||Buffer.from(ct,'base64').toString('base64')!==ct)return send(400);
  if(budget<=0||db.prepare('SELECT count(*) AS n FROM links').get().n>=10000)return send(429);
  budget--;
  const id=randomBytes(24).toString('hex');
  insert.run(id,iv,ct,Date.now()+1000*ttl.get(expire));
  send(201,{id})
 }catch{send(500)}
});
server.requestTimeout=15000;
server.listen(port,'127.0.0.1',()=>console.log('Wachtwoordtool op '+origin));
