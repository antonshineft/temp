// QA scan for a January week section. Paste into use_figma with WEEK id set.
const L=new Function('figma',(await figma.getNodeByIdAsync('420:12876')).characters)(figma); await L.init();
const wk=await figma.getNodeByIdAsync(WEEK);
const hexOf=c=>'#'+[c.r,c.g,c.b].map(v=>Math.round(v*255).toString(16).padStart(2,'0')).join('').toUpperCase();
const frames=wk.findAll(n=>n.type==='FRAME' && /^RMA Michigan_Instagram_Jan_/.test(n.name));
const issues=[], texts={};
for(const f of frames){ const H=f.height, safe=H>1350?H-340-150:1060;
  const logos=f.children.filter(n=>n.name==='RMA logo');
  if(logos.length!==1) issues.push([f.name,'logo count '+logos.length]);
  else { const l=logos[0]; if(Math.abs(l.x+l.width/2-540)>1) issues.push([f.name,'logo off-centre']); if(H===1350 && Math.round(l.y)!==1140) issues.push([f.name,'logo y '+l.y]); }
  texts[f.name]=[];
  for(const n of f.findAll(()=>true)){
    if('fills' in n && Array.isArray(n.fills)) for(const p of n.fills) if(p.type==='SOLID'){const h=hexOf(p.color); if(h==='#F2B489'||h==='#F66504') issues.push([f.name,'banned colour '+h+' on '+n.name]);}
    if(n.type!=='TEXT') continue;
    const fam=n.fontName===figma.mixed?n.getRangeFontName(0,1).family:n.fontName.family; if(fam!=='Lora'&&fam!=='DM Sans') issues.push([f.name,'font '+fam]);
    const bb=n.absoluteBoundingBox, fb=f.absoluteBoundingBox; const rx=bb.x-fb.x, ry=bb.y-fb.y;
    if(n.name!=='oversized question mark'){ if(ry+bb.height>safe+2) issues.push([f.name,'text below safe line: '+n.characters.slice(0,30)+' '+Math.round(ry+bb.height)]); if(rx<88||rx+bb.width>996) issues.push([f.name,'text outside margins: '+n.characters.slice(0,30)+' '+Math.round(rx)+'..'+Math.round(rx+bb.width)]);
      if(n.characters.trim().split(/\s+/).length>3 && n.textAutoResize==='HEIGHT' && L.isWidow(n)) issues.push([f.name,'widow: '+n.characters.slice(-30)]); }
    texts[f.name].push(n.characters); }
}
return {frames:frames.length, issues, texts};
