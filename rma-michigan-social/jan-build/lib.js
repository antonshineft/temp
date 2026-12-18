// RMA of Michigan · January 2027 build helpers (run via new Function('figma', SRC)(figma))
const C={NAVY:'#003887',DEEP:'#062D50',W:'#FFFFFF',MIST:'#ECF1F8',LINE:'#D6DDE8',INK:'#1A1A2E',BODY:'#3A3A4A',GREY:'#6E7482',SAND:'#FFF8F1'};
const hex=h=>({r:parseInt(h.slice(1,3),16)/255,g:parseInt(h.slice(3,5),16)/255,b:parseInt(h.slice(5,7),16)/255});
const S=(h,op)=>[{type:'SOLID',color:hex(h),opacity:op==null?1:op}];
const q=s=>s.replace(/'/g,'’').replace(/OB\/GYN/g,'OB/'+String.fromCharCode(0x2060)+'GYN').replace(/Pre-Pregnancy/g,'Pre-'+String.fromCharCode(0x2060)+'Pregnancy');
const LS=String.fromCharCode(0x2028);
const bot=n=>n.y+n.height;
async function init(){
  for(const s of ['Bold','SemiBold','Regular','Italic','Medium','Bold Italic']) await figma.loadFontAsync({family:'Lora',style:s});
  for(const s of ['Medium','Regular','SemiBold','Bold']) await figma.loadFontAsync({family:'DM Sans',style:s});
}
function F(parent,name,x,y,bg,h){const f=figma.createFrame(); f.name=name; f.resize(1080,h||1350); f.fills=S(bg||C.W); f.clipsContent=true; parent.appendChild(f); f.x=x; f.y=y; return f;}
function T(p,chars,o){o=o||{}; const t=figma.createText(); t.fontName={family:o.font||'Lora',style:o.style||'Regular'}; t.fontSize=o.size||36;
  t.lineHeight={unit:'PERCENT',value:(o.lh||1.25)*100}; if(o.ls) t.letterSpacing={unit:'PERCENT',value:o.ls};
  t.characters=o.raw?chars:q(chars); t.fills=S(o.color||C.INK,o.op); t.textAlignHorizontal=o.align||'LEFT'; if(o.ps) t.paragraphSpacing=o.ps;
  p.appendChild(t); if(o.w){t.textAutoResize='HEIGHT'; t.resize(o.w,t.height); while(wordW(t)>o.w && t.fontSize>20) t.fontSize=t.fontSize-2;} else t.textAutoResize='WIDTH_AND_HEIGHT';
  t.x=o.x||0; t.y=o.y||0; t.name=o.name||t.characters.slice(0,60); return t;}
function fit(t,maxW,minSize){while(t.width>maxW && t.fontSize>(minSize||20)) t.fontSize=t.fontSize-2; return t;}
function fontOf(t){return t.fontName===figma.mixed?t.getRangeFontName(0,1):t.fontName;}
function wordW(t){let m=0; const tmp=figma.createText(); tmp.fontName=fontOf(t); tmp.fontSize=t.fontSize===figma.mixed?t.getRangeFontSize(0,1):t.fontSize; tmp.letterSpacing=t.letterSpacing===figma.mixed?{unit:'PERCENT',value:0}:t.letterSpacing; for(const w of t.characters.split(/\s+/)){ if(!w) continue; tmp.characters=w; if(tmp.width>m) m=tmp.width; } tmp.remove(); return Math.ceil(m)+4;}
function bal(t,minFrac){const W0=t.width,H0=t.height; let lo=Math.max(Math.round(W0*(minFrac||.55)),wordW(t)),hi=Math.round(W0); if(lo>=hi) return t; while(hi-lo>3){const m=Math.round((lo+hi)/2); t.resize(m,t.height); if(t.height>H0+0.5) lo=m; else hi=m;} t.resize(hi,t.height); return t;}
function isWidow(t){const w=t.characters.trim().split(/\s+/); if(w.length<3) return false; const tmp=t.clone(); t.parent.appendChild(tmp); tmp.characters=t.characters.trim().slice(0,t.characters.trim().lastIndexOf(' ')); tmp.resize(t.width,tmp.height); const r=lines(tmp)<lines(t); tmp.remove(); return r;}
function noWidow(t,minSize){if(t.characters.trim().split(/\s+/).length<=3) return t; const w0=t.width, s0=t.fontSize; if(!isWidow(t)) return t; for(let f=0.96;f>=0.7;f-=0.04){ t.resize(Math.round(w0*f),t.height); if(t.width>=wordW(t) && !isWidow(t)) return t; } t.resize(w0,t.height); let sz=s0; const floor=Math.max(minSize||20,Math.round(s0*0.9)); while(isWidow(t) && sz>floor){ sz-=2; t.fontSize=sz; } if(isWidow(t)) t.fontSize=s0; return t;}
function lines(t){return Math.round(t.height/(t.fontSize*(t.lineHeight.unit==='PERCENT'?t.lineHeight.value/100:t.lineHeight.value/t.fontSize)));}
function IMG(p,hash,iw,ih,crop,x,y,w,h,fx,fy,name){let [cx,cy,cw,ch]=crop||[0,0,iw,ih]; const ar=w/h;
  if(cw/ch>ar){const nw=ch*ar; cx+=(cw-nw)*(fx==null?.5:fx); cw=nw;} else {const nh=cw/ar; cy+=(ch-nh)*(fy==null?.5:fy); ch=nh;}
  const r=figma.createRectangle(); r.resize(w,h); r.fills=[{type:'IMAGE',imageHash:hash,scaleMode:'CROP',imageTransform:[[cw/iw,0,cx/iw],[0,ch/ih,cy/ih]]}];
  p.appendChild(r); r.x=x; r.y=y; r.name=name||"Photo"; return r;}
function GRAD(p,x,y,w,h,stops,color,dir,name){const r=figma.createRectangle(); r.resize(w,h);
  const tf=dir==='right'?[[1,0,0],[0,1,0]]:dir==='left'?[[-1,0,1],[0,1,0]]:dir==='up'?[[0,-1,1],[1,0,0]]:[[0,1,0],[-1,0,1]];
  r.fills=[{type:'GRADIENT_LINEAR',gradientTransform:tf,gradientStops:stops.map(([pos,a])=>({position:pos,color:Object.assign(hex(color||C.NAVY),{a})}))}];
  p.appendChild(r); r.x=x; r.y=y; r.name=name||'navy fade'; return r;}
function RECT(p,x,y,w,h,fill,op,radius,name){const r=figma.createRectangle(); r.resize(w,h); r.fills=S(fill,op); if(radius) r.cornerRadius=radius; p.appendChild(r); r.x=x; r.y=y; r.name=name||'shape'; return r;}
function HR(p,x,y,w,color,op,weight){const r=RECT(p,x,y,w,weight||2,color||C.LINE,op,0,'hairline'); return r;}
const ICONS={};
function ICON(p,name,size,color,x,y,sw){const src=ICONS[name]; if(!src) throw new Error('missing icon '+name);
  let svg='<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="'+color+'" stroke-width="'+(sw||2)+'" stroke-linecap="round" stroke-linejoin="round">'+src.replace(/currentColor/g,color)+'</svg>';
  const n=figma.createNodeFromSvg(svg); n.rescale(size/24); p.appendChild(n); n.x=x; n.y=y; n.name='lucide/'+name; return n;}
async function LOGO(p,white,H){const s=await figma.getNodeByIdAsync(white?'152:6940':'45:255'); const l=s.clone(); p.appendChild(l); l.rescale(200/l.width);
  l.x=Math.round((1080-l.width)/2); l.y=(H&&H>1350)?Math.round(H-340-l.height-40):1140; l.name='RMA logo'; return l;}
function LABEL(parent,txt,x,y,size){const t=figma.createText(); t.fontName={family:'Lora',style:'Bold'}; t.fontSize=size||44; t.characters=txt; t.fills=S(C.NAVY); parent.appendChild(t); t.x=x; t.y=y; t.name='label: '+txt.slice(0,40); return t;}
function rich(t,ranges){for(const [a,b,o] of ranges){ if(o.style) t.setRangeFontName(a,b,{family:o.font||'Lora',style:o.style}); if(o.color) t.setRangeFills(a,b,S(o.color,o.op)); if(o.under) t.setRangeTextDecoration(a,b,'UNDERLINE'); }}
return {C,hex,S,q,LS,bot,init,F,T,fit,bal,wordW,isWidow,noWidow,lines,IMG,GRAD,RECT,HR,ICONS,ICON,LOGO,LABEL,rich};
