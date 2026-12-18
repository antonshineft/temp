import re, sys
# Normalise an OpenArt SVG for Figma import and brand colours:
#  - zero-length dash dots ("0 N") -> "0.1 N" (Figma drops 0-length dashes)
#  - colour case/near-misses -> exact brand hexes
src, dst = sys.argv[1], sys.argv[2]
s = open(src, encoding='utf-8').read()
s = re.sub(r'stroke-dasharray="0(\s+[\d.]+)"', r'stroke-dasharray="0.1\1"', s)
s = re.sub(r'stroke-dasharray:\s*0(\s+[\d.]+)', r'stroke-dasharray:0.1\1', s)
s = re.sub(r'#ffffff\b', '#FFFFFF', s, flags=re.I)
s = re.sub(r'#003887\b', '#003887', s, flags=re.I)
s = re.sub(r'#dce5f3\b', '#DCE5F3', s, flags=re.I)
s = re.sub(r'#b9c9e4\b', '#B9C9E4', s, flags=re.I)
s = re.sub(r'<title>.*?</title>', '', s, flags=re.S)
open(dst, 'w', encoding='utf-8').write(s)
cols = sorted(set(c.upper() for c in re.findall(r'#[0-9a-fA-F]{6}', s)))
print(dst, 'colours:', cols)
