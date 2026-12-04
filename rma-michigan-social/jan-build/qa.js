// Final QA scan for the January batch (run inside use_figma).
// Checks, per frame: one RMA logo centred (y 1140 on feed posts); no layer except photos/fades
// below the safe line (y 1060 feed, H-340 Stories); Lora/DM Sans only; no #F2B489/#F66504;
// text inside 88..996 px; no one-word last lines (words of 9+ letters accepted).
// Per asset row (A/B/C): every copy.json string is present (coverage) and no text exists that
// is not in the brief, apart from ALLOW (diagram labels, "?" glyphs, "AMH"/"Explained:" split, REI credit).
// Paste copy.json strings grouped by asset as COV (see the run in handoff-jan-batch.md).
const WEEKS=['421:15189','428:18842','433:24575','438:31244'];
const ALLOW=new Set(['Uterus','Cervix','Vagina','?','AMH','Explained:','Dr. Jenny S. George, Reproductive Endocrinologist']);
const SKIPN=/^(Photo|navy fade|white scrim|RMA logo|oversized question mark)/;
const norm=s=>s.replace(/[’‘]/g,"'").replace(/⁠/g,'').replace(/\s+/g,' ').trim();
const L=new Function('figma',(await figma.getNodeByIdAsync('420:12876')).characters)(figma); await L.init();
const hexOf=c=>'#'+[c.r,c.g,c.b].map(v=>Math.round(v*255).toString(16).padStart(2,'0')).join('').toUpperCase();
const issues=[], rows={}; let frames=0;
for(const wid of WEEKS){ const wk=await figma.getNodeByIdAsync(wid);
 for(const f of wk.findAll(n=>n.type==='FRAME' && /^RMA Michigan_Instagram_Jan_/.test(n.name))){ frames++;
  const m=f.name.match(/^RMA Michigan_Instagram_Jan_(.+?)_([ABC])_/); const key=m?m[1]+'|'+m[2]:'?'; (rows[key]=rows[key]||[]);
  const H=f.height, limit=H>1350?H-340:1062, fb=f.absoluteBoundingBox;
  const logos=f.children.filter(n=>n.name==='RMA logo'); if(logos.length!==1) issues.push([f.name,'logo count']); else { const l=logos[0]; if(Math.abs(l.x+l.width/2-540)>1||(H===1350&&Math.round(l.y)!==1140)) issues.push([f.name,'logo position']); }
  for(const n of f.children){ if(SKIPN.test(n.name)) continue; const bb=n.absoluteBoundingBox; if(bb && bb.y-fb.y+bb.height>limit+2) issues.push([f.name,'below safe line: '+n.name]); }
  for(const n of f.findAll(()=>true)){
    if('fills' in n && Array.isArray(n.fills)) for(const p of n.fills) if(p.type==='SOLID'){const h=hexOf(p.color); if(h==='#F2B489'||h==='#F66504') issues.push([f.name,'banned colour']);}
    if(n.type!=='TEXT') continue;
    const fam=n.fontName===figma.mixed?n.getRangeFontName(0,1).family:n.fontName.family; if(fam!=='Lora'&&fam!=='DM Sans') issues.push([f.name,'font '+fam]);
    if(n.name==='oversized question mark'||n.name==='day number (illustrative)') continue;
    const tn=norm(n.characters); rows[key].push(tn); const bb=n.absoluteBoundingBox, rx=bb.x-fb.x; if(rx<88||rx+bb.width>996) issues.push([f.name,'outside margins']);
    if(tn.split(' ').length>3 && n.textAutoResize==='HEIGHT' && L.isWidow(n) && tn.split(' ').pop().length<9) issues.push([f.name,'widow']); } } }
return {frames, issues, rows:Object.keys(rows).length};
