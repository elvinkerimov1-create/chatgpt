# Builds the JavaScript-free version shown in previews (WhatsApp, Quick Look)
import json, os, html
W = os.path.dirname(os.path.abspath(__file__)) + '/'
E = lambda s: html.escape(str(s), quote=False)

COL = {'A': '#1f8a4c', 'B': '#4f9a2f', 'C': '#d97706', 'Ç': '#2563eb', 'D': '#c62828'}
CAT = [('A', 'Hərbi xidmətə yararlıdır'), ('B', 'Sıradankənar hərbi xidmətə yararlıdır'),
       ('C', 'Sülh dövründə hərbi xidmətə yararsız, müharibə dövründə məhdud yararlıdır'),
       ('Ç', 'Hərbi xidmətə müvəqqəti yararsızdır'), ('D', 'Həm sülh, həm də müharibə dövründə hərbi xidmətə yararsızdır')]
ABBR = [('HDQ', 'hava-desant qoşunları'), ('ÜH', 'HDQ-nin, Dövlət Sərhəd Xidmətinin üzən heyəti'),
        ('DP', 'dəniz piyadası'), ('XQ', 'xüsusi qurğular'), ('FƏRDİ', 'yararlılıq fərdi müəyyən edilir'),
        ('YS', 'həmin qoşun növündə / ixtisasda xidmətə yararsızdır')]
ABBR[1] = ('ÜH', 'Hərbi Dəniz Qüvvələrinin, Dövlət Sərhəd Xidmətinin üzən heyəti')
G = ['I', 'II', 'III']


def badge(g, raw):
    raw = (raw or '').strip()
    if raw in ('', '—', '-'):
        return f'<span class="k na">{g}: —</span>'
    if raw == '?':
        return f'<span class="k na">{g}: göstərilməyib</span>'
    c = COL.get(raw[0], '#98a2b3')
    return f'<span class="k" style="border-color:{c}"><i style="background:{c}">{g}</i>{E(raw)}</span>'


def cats(cs):
    return '<div class="ks">' + ''.join(badge(G[j], c) for j, c in enumerate(cs)) + '</div>'


def build(link=None):
    D = json.load(open(W + 'data.json'))
    X = json.load(open(W + 'extra.json'))
    CH = json.load(open(W + 'ch.json'))
    o = []
    o.append('<header class="sh"><h1>Hərbi-həkim ekspertizası haqqında Əsasnamə</h1>'
             '<p>Nazirlər Kabinetinin 29.02.2008-ci il tarixli 59 nömrəli qərarı (23.10.2026-cı il redaksiyası)</p></header>')
    note = ('<div class="note"><b>Sadə oxu rejimi.</b> Fayl önizləmədə (WhatsApp, Fayllar) açılıb. '
            'Burada mətn və cədvəllər oxunur, amma axtarış, sual-cavab və hesablamalar işləmir.')
    if link:
        note += f' Tam versiya: <a href="{E(link)}">{E(link)}</a>'
    o.append(note + '</div>')
    # contents
    secs = []
    for a in D:
        if not secs or secs[-1][0] != a['s']:
            secs.append([a['s'], a['n'], a['n']])
        secs[-1][2] = a['n']
    o.append('<nav><h2>Mündəricat</h2><p><b>Xəstəliklər cədvəli (IX fəsil)</b></p><ul>' +
             ''.join(f'<li><a href="#m{n}">{E(s)}</a> <small>(maddə {n}{'–'+str(m) if m!=n else ''})</small></li>' for s, n, m in secs) +
             '</ul><p><b>Əsasnamənin fəsilləri</b></p><ul>' +
             ''.join(f'<li><a href="#f{i}">{E(c["r"])}. {E(c["t"])}</a></li>' for i, c in enumerate(CH)) +
             '</ul><p><b>Cədvəllər</b></p><ul>' +
             ''.join(f'<li><a href="#t{t["id"]}">{t["id"]} nömrəli cədvəl — {E(t["title"])}</a></li>' for t in X['T']) +
             '</ul></nav>')
    o.append('<section class="leg"><h2>Kateqoriyalar</h2>' +
             ''.join(f'<div><span class="k" style="border-color:{COL[k]}"><i style="background:{COL[k]}">{k}</i></span> {E(t)}</div>' for k, t in CAT) +
             '<p><b>Qrafalar:</b> I — ilkin qeydiyyat, çağırış; II — müddətli hərbi qulluqçular; III — zabit, gizir, kontrakt.</p>'
             '<p><b>Qısaltmalar:</b> ' + '; '.join(f'{k} — {E(t)}' for k, t in ABBR) +
             '; A-2, A-3, A-4 — 3 nömrəli cədvəl (a) üzrə təyinat göstəricisi.</p></section>')
    # articles
    o.append('<h2 class="part">Xəstəliklər cədvəli</h2>')
    cur = None
    for a in D:
        if a['s'] != cur:
            cur = a['s']
            o.append(f'<h3 class="sec">{E(cur)}</h3>')
        b = [f'<article id="m{a["n"]}"><h4>Maddə {a["n"]}. {E(a["t"])}</h4>']
        if a['c']:
            b.append(cats(a['c']))
        for k, t, cs in a['i']:
            b.append(f'<div class="it"><p><b>{E(k)})</b> {E(t)}</p>{cats(cs)}</div>')
        if a['e']:
            ex = []
            for p in a['e']:
                if isinstance(p, str):
                    ex.append(f'<p>{E(p)}</p>')
                else:
                    ex.append('<div class="tw"><table class="dt">' + ''.join(
                        '<tr>' + ''.join(f'<td>{E(c)}</td>' for c in r) + '</tr>' for r in p['tbl']) + '</table></div>')
            b.append(f'<details><summary>Maddə {a["n"]} — izah</summary>{"".join(ex)}</details>')
        o.append(''.join(b) + '<a class="up" href="#top">↑ mündəricat</a></article>')
    # chapters
    o.append('<h2 class="part">Əsasnamənin fəsilləri</h2>')
    for i, c in enumerate(CH):
        o.append(f'<section id="f{i}"><h3 class="sec">{E(c["r"])}. {E(c["t"])}</h3>' +
                 ''.join(f'<p>{E(t)}</p>' for pt, t in c['p']) + '<a class="up" href="#top">↑ mündəricat</a></section>')
    # tables
    o.append('<h2 class="part">Cədvəllər</h2>')
    for t in X['T']:
        o.append(f'<section id="t{t["id"]}"><h3 class="sec">{t["id"]} nömrəli cədvəl. {E(t["title"])}</h3>{t["html"]}'
                 '<a class="up" href="#top">↑ mündəricat</a></section>')
    o.append('<footer class="sf">Hazırladı: tibb xidməti leytenantı Elvin Kərimov</footer>')
    return '<div id="st"><a id="top"></a>' + '\n'.join(o) + '</div>'


CSS = '''#st{max-width:860px;margin:0 auto;padding:12px 14px 40px;text-align:left;font:15px/1.5 -apple-system,system-ui,sans-serif;color:#1c2230}
#st h1{font-size:22px;line-height:1.2;margin:4px 0}#st .sh p{color:#5b6472;margin:0 0 10px;font-size:13px}
#st .note{background:#fff4dc;border:1px solid #f0d58a;border-radius:8px;padding:10px 12px;font-size:14px;margin:8px 0 14px}
#st .note a{word-break:break-all}
#st h2{font-size:19px;margin:22px 0 8px}#st h2.part{border-bottom:3px solid #1f5f4a;padding-bottom:4px;margin-top:34px}
#st h3.sec{font-size:16px;background:#1f5f4a;color:#fff;padding:7px 10px;border-radius:6px;margin:22px 0 8px}
#st h4{font-size:15.5px;margin:0 0 6px}#st nav ul{margin:4px 0 10px;padding-left:20px}#st nav li{margin:3px 0}
#st a{color:#1f5f4a}#st small{color:#667}
#st article{background:#fff;border:1px solid #dde1e6;border-radius:8px;padding:10px 12px;margin:10px 0}
#st .it{border-top:1px solid #eef0f3;padding-top:6px;margin-top:6px}#st .it p{margin:0 0 4px}
#st .ks{display:flex;flex-wrap:wrap;gap:5px;margin:4px 0}
#st .k{display:inline-flex;align-items:center;border:1.5px solid #98a2b3;border-radius:5px;font-size:13px;font-weight:600;padding:0 6px 0 0;overflow:hidden;background:#fff}
#st .k i{font-style:normal;color:#fff;padding:1px 6px;margin-right:5px}#st .k.na{padding:1px 6px;color:#667;font-weight:500}
#st .leg div{margin:4px 0}#st .leg .k{padding:0}#st .leg .k i{margin:0}
#st details{margin-top:8px;font-size:14px}#st summary{color:#1f5f4a;font-weight:600}
#st .up{display:block;font-size:12.5px;margin-top:6px}
#st .tw{overflow-x:auto;margin:6px 0}#st table.dt{border-collapse:collapse;font-size:12.5px}
#st table.dt td{border:1px solid #dde1e6;padding:4px 6px;vertical-align:top}
#st tr.h td{background:#f3f5f8;font-weight:600;text-align:center}#st tr.cap td{background:#fbfbfc}
#st td.ys{background:#fdecec;color:#a51d1d;font-weight:650;text-align:center}#st td.ys2{background:#fdf3f3}
#st td.fd{background:#fff4dc;color:#7a5200;font-weight:600;text-align:center}
#st .sf{margin-top:30px;color:#667;font-size:13px;text-align:center}'''
