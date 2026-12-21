import json,gzip,base64,sys
import os
W=os.path.dirname(os.path.abspath(__file__))+'/'
s=open(W+'template.html').read()
x=json.load(open(W+'extra.json'))
guard='''<script>
(function(){
  document.addEventListener("contextmenu",function(e){e.preventDefault();});
  document.addEventListener("keydown",function(e){
    var k=(e.key||"").toLowerCase();
    if((e.ctrlKey||e.metaKey)&&(k==="u"||k==="s"))e.preventDefault();
    if(k==="f12"||((e.ctrlKey||e.metaKey)&&e.shiftKey&&(k==="i"||k==="j"||k==="c")))e.preventDefault();
  });
})();
</script>
</body>'''
app=s.replace('/*DATA*/',open(W+'data.json').read()).replace('/*CH*/',open(W+'ch.json').read()).replace('/*EXTRA*/',json.dumps(x,ensure_ascii=False,separators=(',',':')).replace('</','<\\/'))
app=app.replace('</body>',guard,1)
pass
P=base64.b64encode(gzip.compress(app.encode('utf-8'),9,mtime=0)).decode()
def cyrb53(st,seed=0):
    h1=(0xdeadbeef^seed)&0xffffffff;h2=(0x41c6ce57^seed)&0xffffffff
    for ch in st:
        c=ord(ch)
        h1=((h1^c)*2654435761)&0xffffffff
        h2=((h2^c)*1597334677)&0xffffffff
    h1=((h1^(h1>>16))*2246822507)&0xffffffff
    h1^=((h2^(h2>>13))*3266489909)&0xffffffff
    h2=((h2^(h2>>16))*2246822507)&0xffffffff
    h2^=((h1^(h1>>13))*3266489909)&0xffffffff
    return 4294967296*(2097151&h2)+(h1&0xffffffff)
H=cyrb53(P)
loader=f'''<!DOCTYPE html>
<html lang="az"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hərbi-həkim ekspertizası — Xəstəliklər cədvəli</title>
<meta name="author" content="Tibb xidməti leytenantı Elvin Kərimov">
<style>body{{font:15px system-ui,sans-serif;color:#1c2230;background:#f4f5f7;margin:0;display:grid;place-items:center;min-height:100vh;text-align:center}}</style>
</head><body><div id="l">Yüklənir…<br><small>Hazırladı: tibb xidməti leytenantı Elvin Kərimov</small></div>
<noscript>Bu səhifə JavaScript tələb edir.</noscript>
<script>
(function(){{
var P="{P}";
function h(s){{var a=0xdeadbeef,b=0x41c6ce57;for(var i=0;i<s.length;i++){{var c=s.charCodeAt(i);a=Math.imul(a^c,2654435761);b=Math.imul(b^c,1597334677);}}
a=Math.imul(a^(a>>>16),2246822507);a^=Math.imul(b^(b>>>13),3266489909);b=Math.imul(b^(b>>>16),2246822507);b^=Math.imul(a^(a>>>13),3266489909);return 4294967296*(2097151&b)+(a>>>0);}}
function bad(m){{document.getElementById("l").innerHTML="<b>"+m+"</b><br><small>Hazırladı: tibb xidməti leytenantı Elvin Kərimov</small>";}}
if(h(P)!=={H}){{bad("Fayl dəyişdirilib və ya zədələnib. Orijinal nüsxədən istifadə edin.");return;}}
if(typeof DecompressionStream==="undefined"){{bad("Brauzer köhnədir. Chrome, Edge, Firefox və ya Safari-nin son versiyasından istifadə edin.");return;}}
var b=Uint8Array.from(atob(P),function(c){{return c.charCodeAt(0);}});
new Response(new Blob([b]).stream().pipeThrough(new DecompressionStream("gzip"))).text().then(function(t){{document.open();document.write(t);document.close();}},function(){{bad("Fayl açıla bilmədi.");}});
}})();
</script></body></html>'''
open(W+'../index.html','w').write(loader)
print(len(app),len(loader),H)
