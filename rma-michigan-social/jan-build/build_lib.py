import json, re, sys, os
LU='/tmp/claude-0/-home-user-temp/3047d1b8-546c-5f35-8280-8fa0da77934c/scratchpad/lucide/pkg/package/icons'
names="""stethoscope graduation-cap scan-search activity microscope route signpost git-fork map-pin user-round clipboard-list search
message-circle-question message-circle circle-help notebook-pen message-square mail phone calendar-days calendar-check list-checks headset laptop
history calendar-heart pill pill-bottle heart-pulse users file-text notebook-tabs refresh-cw message-square-text heart-handshake send inbox lightbulb
shield-check info target test-tube droplet flask-conical egg scale syringe snowflake thermometer-snowflake calendar calendar-clock calendar-sync
footprints arrow-right check square circle-check circle-dot clock calendar-x2 calendar-plus2 move-right repeat hospital briefcase-medical""".split()
icons={}; missing=[]
for n in names:
    p=os.path.join(LU,n+'.svg')
    if not os.path.exists(p): missing.append(n); continue
    s=open(p).read(); s=re.sub(r'<!--.*?-->','',s,flags=re.S)
    inner=re.search(r'<svg[^>]*>(.*)</svg>',s,re.S).group(1)
    icons[n]=re.sub(r'\s+',' ',inner).strip()
print('missing:',missing, 'have', len(icons), file=sys.stderr)
src=open('lib.js').read().replace('const ICONS={};','const ICONS='+json.dumps(icons)+';')
open('lib_full.js','w').write(src)
print(len(src), file=sys.stderr)
