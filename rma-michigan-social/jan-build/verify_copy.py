import json, re, sys
t=open('brief.txt',encoding='utf-8').read()
def norm(s):
    s=s.replace('​','').replace('●','').replace('’',"'").replace('‘',"'").replace('“','"').replace('”','"')
    s=re.sub(r'\b[123]\.\s',' ',s)  # list numerals in brief
    return re.sub(r'\s+',' ',s).strip()
T=norm(t)
d=json.load(open('copy.json',encoding='utf-8'))
bad=0; n=0
def chk(s,where):
    global bad,n; n+=1
    if norm(s) not in T: bad+=1; print('NOT FOUND',where,'|',s)
for k,a in d.items():
    blocks=[]
    for key in ('slides','stories'):
        for i,s in enumerate(a.get(key,[])): blocks.append((f'{k}.{key}[{i}]',s))
    for key in ('feed','static'):
        if key in a: blocks.append((f'{k}.{key}',a[key]))
    for where,s in blocks:
        for f in ('h0','h','h2','lead'):
            if f in s: chk(s[f],where+'.'+f)
        for f in ('b','list'):
            for x in s.get(f,[]): chk(x,where+'.'+f)
print(n,'strings checked,',bad,'not found')
