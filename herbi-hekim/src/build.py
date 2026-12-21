import json,gzip,base64,sys
import os,sys
sys.path.insert(0,os.path.dirname(os.path.abspath(__file__)))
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
import static
ST=static.build(os.environ.get('LINK','https://elvinkerimov1-create.github.io/herbi-hekim/'))
CSS2=static.CSS
loader=f'''<!DOCTYPE html>
<html lang="az"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hərbi-həkim ekspertizası — Xəstəliklər cədvəli</title>
<meta name="author" content="Tibb xidməti leytenantı Elvin Kərimov">
<meta name="description" content="78 maddə üzrə I, II, III qrafalara görə yararlılıq kateqoriyaları, Əsasnamənin fəsilləri, 1–3 nömrəli cədvəllər, sual-cavab və hesablamalar.">
<meta property="og:type" content="website">
<meta property="og:locale" content="az_AZ">
<meta property="og:site_name" content="Hərbi-həkim ekspertizası">
<meta property="og:title" content="Hərbi-həkim ekspertizası — Xəstəliklər cədvəli">
<meta property="og:description" content="78 maddə üzrə I, II, III qrafalara görə yararlılıq kateqoriyaları, fəsillər, cədvəllər, sual-cavab və hesablamalar.">
<meta property="og:url" content="https://elvinkerimov1-create.github.io/herbi-hekim/">
<meta property="og:image" content="https://elvinkerimov1-create.github.io/herbi-hekim/og.jpg">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#2f5d50">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" href="icon-192.png">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Hərbi-həkim">
<meta name="claude:search" content="Azərbaycan Respublikasının hərbi-həkim ekspertizası haqqında Əsasnaməsinə əsaslanan sorğu tətbiqi: xəstəliklər cədvəlinin 78 maddəsi üzrə I, II, III qrafalara görə yararlılıq kateqoriyaları, fəsillər, əlavə cədvəllər, axtarış, sual-cavab və bədən kütləsi indeksi kimi hesablamalar. Yan menyulu, yaşıl başlıqlı sorğu kitabçası.">
<script>document.documentElement.className="js";</script>
<style>body{{margin:0;background:#f4f5f7}}html.js body{{font:15px system-ui,sans-serif;color:#1c2230;display:grid;place-items:center;min-height:100vh;text-align:center;padding:16px;box-sizing:border-box}}html.js.fb body{{display:block}}#l{{max-width:440px;line-height:1.5;margin:0 auto}}#l b{{display:block;font-size:17px;margin-bottom:8px}}#l small{{color:#667}}html:not(.js) #l,html.js #st{{display:none}}html.js.fb #st{{display:block}}
{CSS2}</style>
</head><body><div id="l">Yüklənir…<br><small>Hazırladı: tibb xidməti leytenantı Elvin Kərimov</small></div>
{ST}
<script>
(function(){{
var L=document.getElementById("l");
var P="{P}";
function h(s){{var a=0xdeadbeef,b=0x41c6ce57;for(var i=0;i<s.length;i++){{var c=s.charCodeAt(i);a=Math.imul(a^c,2654435761);b=Math.imul(b^c,1597334677);}}
a=Math.imul(a^(a>>>16),2246822507);a^=Math.imul(b^(b>>>13),3266489909);b=Math.imul(b^(b>>>16),2246822507);b^=Math.imul(a^(a>>>13),3266489909);return 4294967296*(2097151&b)+(a>>>0);}}
function bad(m){{L.innerHTML="<b>"+m+"</b><small>Hazırladı: tibb xidməti leytenantı Elvin Kərimov</small>";}}
var done=0,T=setTimeout(function(){{if(!done){{bad("Tam versiya açıla bilmədi — aşağıda sadə oxu rejimi.");document.documentElement.className="js fb";}}}},6000);
function go(t){{done=1;clearTimeout(T);document.open();document.write(t);document.close();}}
if(h(P)!=={H}){{done=1;bad("Fayl dəyişdirilib və ya zədələnib. Orijinal nüsxədən istifadə edin.");return;}}
function inf(d){{var p=0,b=0,c=0,o=new Uint8Array(d.length*5),n=0;
function E(k){{if(n+k>o.length){{var t=new Uint8Array(Math.max(o.length*2,n+k));t.set(o);o=t;}}}}
function B(k){{while(c<k){{b|=d[p++]<<c;c+=8;}}var v=b&((1<<k)-1);b>>>=k;c-=k;return v;}}
function H(l,m){{var C=new Uint16Array(16),S=new Uint16Array(m),O=new Uint16Array(16),i;for(i=0;i<m;i++)C[l[i]]++;C[0]=0;for(i=1;i<16;i++)O[i]=O[i-1]+C[i-1];for(i=0;i<m;i++)if(l[i])S[O[l[i]]++]=i;return{{c:C,s:S}};}}
function D(h){{var code=0,f=0,x=0;for(var L=1;L<16;L++){{code|=B(1);var k=h.c[L];if(code<f+k)return h.s[x+code-f];x+=k;f+=k;f<<=1;code<<=1;}}throw 0;}}
var LB=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258],LE=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0],
DB=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577],DE=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13],
OR=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];
var fl=new Uint8Array(288),i;for(i=0;i<288;i++)fl[i]=i<144?8:i<256?9:i<280?7:8;var FL=H(fl,288),fd=new Uint8Array(30).fill(5),FD=H(fd,30);
var last;do{{last=B(1);var t=B(2);
 if(t===0){{b=0;c=0;var len=d[p]|d[p+1]<<8;p+=4;E(len);o.set(d.subarray(p,p+len),n);n+=len;p+=len;continue;}}
 var lt,dt;
 if(t===1){{lt=FL;dt=FD;}}else{{var hl=B(5)+257,hd=B(5)+1,hc=B(4)+4,cl=new Uint8Array(19);for(i=0;i<hc;i++)cl[OR[i]]=B(3);var ch=H(cl,19),ls=new Uint8Array(hl+hd);
  for(i=0;i<hl+hd;){{var s=D(ch);if(s<16)ls[i++]=s;else{{var r,v=0;if(s===16){{v=ls[i-1];r=3+B(2);}}else if(s===17)r=3+B(3);else r=11+B(7);while(r--)ls[i++]=v;}}}}
  lt=H(ls.subarray(0,hl),hl);dt=H(ls.subarray(hl),hd);}}
 for(;;){{var y=D(lt);if(y<256){{E(1);o[n++]=y;}}else if(y===256)break;else{{y-=257;var L=LB[y]+B(LE[y]),z=D(dt),q=DB[z]+B(DE[z]);E(L);for(var j=0;j<L;j++){{o[n]=o[n-q];n++;}}}}}}
}}while(!last);return o.subarray(0,n);}}

function slow(){{try{{var r=inf(b.subarray(10));go(typeof TextDecoder!=="undefined"?new TextDecoder("utf-8").decode(r):decodeURIComponent(escape(u8s(r))));}}catch(e){{done=1;bad("Fayl açıla bilmədi. Başqa brauzerdə yoxlayın.");}}}}
function u8s(r){{var s="";for(var i=0;i<r.length;i+=8192)s+=String.fromCharCode.apply(null,r.subarray(i,i+8192));return s;}}
var bs=atob(P),b=new Uint8Array(bs.length);for(var i=0;i<bs.length;i++)b[i]=bs.charCodeAt(i);
if(typeof DecompressionStream!=="undefined"&&typeof Response!=="undefined"){{try{{new Response(new Blob([b]).stream().pipeThrough(new DecompressionStream("gzip"))).text().then(go,slow);}}catch(e){{slow();}}}}else slow();
}})();
</script></body></html>'''
open(W+'../index.html','w').write(loader)
print(len(app),len(loader),H)

# saytın əlavə faylları (ikonlar, manifest, offline) index.html-in yanına
import shutil,glob
for dst in [W+'../', '/home/user/herbi-hekim/']:
    if os.path.isdir(dst):
        for f in glob.glob(W+'site/*'):
            if not f.endswith('art.html'): shutil.copy(f, dst)
        if dst != W+'../': shutil.copy(W+'../index.html', dst)
