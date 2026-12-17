# Audit SEO pe tot sitemap-ul: status, canonical, noindex, titlu ≤ 70, descriere 70–170, un h1, x-default,
# JSON-LD valid, alt la imagini, unicitate, hreflang reciproc, legături interne rupte sau redirecționate.
# Folosire: python3 tools/seo/crawl.py https://argento-group.com
import re, json, sys, urllib.request, urllib.parse, collections, html
from html.parser import HTMLParser
BASE=(sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8090').rstrip('/')
PH=lambda: urllib.request.ProxyHandler({}) if ('127.0.0.1' in BASE or 'localhost' in BASE) else urllib.request.ProxyHandler()
op=urllib.request.build_opener(PH())
class NoRedir(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*a,**k): return None
nr=urllib.request.build_opener(NoRedir, PH())
def get(u):
    try:
        r=op.open(u, timeout=30); return r.status, r.read().decode('utf-8','replace'), dict(r.headers)
    except urllib.error.HTTPError as e: return e.code, '', {}
sm=get(BASE+'/sitemap.xml')[1]
urls=re.findall(r'<loc>([^<]+)</loc>', sm)
print('URL-uri în sitemap:', len(urls))
class P(HTMLParser):
    def __init__(s): super().__init__(); s.h1=0; s.imgs=[]; s.links=[]; s.alts={}; s.canon=None; s.robots=None; s.desc=None; s.title=''; s.intitle=False; s.lang=None; s.ld=[]; s.inld=False; s.buf=''
    def handle_starttag(s,t,a):
        a=dict(a)
        if t=='html': s.lang=a.get('lang')
        if t=='h1': s.h1+=1
        if t=='img': s.imgs.append(a)
        if t=='a' and a.get('href'): s.links.append(a['href'])
        if t=='link' and a.get('rel')=='canonical': s.canon=a.get('href')
        if t=='link' and a.get('rel')=='alternate' and a.get('hreflang'): s.alts[a['hreflang']]=a.get('href')
        if t=='meta' and a.get('name')=='robots': s.robots=a.get('content')
        if t=='meta' and a.get('name')=='description': s.desc=a.get('content')
        if t=='title' and not s.title: s.intitle=True
        if t=='script' and a.get('type')=='application/ld+json': s.inld=True; s.buf=''
    def handle_endtag(s,t):
        if t=='title': s.intitle=False
        if t=='script' and s.inld: s.inld=False; s.ld.append(s.buf)
    def handle_data(s,d):
        if s.intitle: s.title+=d
        if s.inld: s.buf+=d
issues=collections.defaultdict(list); pages={}; links=set()
for u in urls:
    st,body,h=get(u)
    if st!=200: issues['status'].append(f'{st} {u}'); continue
    p=P(); p.feed(body); pages[u]=p
    t=html.unescape(p.title.strip())
    if p.canon!=u: issues['canonical'].append(f'{u} -> {p.canon}')
    if p.robots and 'noindex' in p.robots: issues['noindex în sitemap'].append(u)
    if 'noindex' in h.get('X-Robots-Tag',''): issues['X-Robots noindex'].append(u)
    if not t or len(t)>70: issues['titlu'].append(f'{len(t)} {u} {t}')
    d=html.unescape(p.desc or '')
    if not (70<=len(d)<=170): issues['descriere'].append(f'{len(d)} {u}')
    if p.h1!=1: issues['h1'].append(f'{p.h1} {u}')
    if 'x-default' not in p.alts: issues['x-default'].append(u)
    for ld in p.ld:
        try: json.loads(ld)
        except Exception as e: issues['json-ld'].append(f'{u} {e}')
    for i in p.imgs:
        if 'alt' not in i: issues['img fără alt'].append(f"{u} {i.get('src')}")
    for l in p.links:
        full=urllib.parse.urljoin(u,l).split('#')[0]
        if full.startswith(BASE) and '/admin' not in full and '/documente/' not in full: links.add(full)
# unicitate
for k,f in (('titlu duplicat',lambda p:p.title.strip()),('descriere duplicată',lambda p:p.desc)):
    c=collections.defaultdict(list)
    for u,p in pages.items(): c[f(p)].append(u)
    for v,us in c.items():
        if len(us)>1: issues[k].append(f'{len(us)}× {v[:60]!r}: '+', '.join(x.replace(BASE,'') for x in us[:4]))
# hreflang reciproc
for u,p in pages.items():
    for lang,alt in p.alts.items():
        if lang=='x-default': continue
        if alt not in pages: issues['hreflang spre URL în afara sitemap'].append(f'{u} [{lang}] {alt}'); continue
        if pages[alt].alts.get(p.lang)!=u: issues['hreflang nereciproc'].append(f'{u} -> {alt}')
        if pages[alt].lang!=lang: issues['hreflang limbă greșită'].append(f'{alt} lang={pages[alt].lang} vs {lang}')
# linkuri interne
bad=[]
for l in sorted(links):
    if l in pages: continue
    try: r=nr.open(l, timeout=30); st=r.status
    except urllib.error.HTTPError as e: st=e.code
    if st>=400: bad.append(f'{st} {l}')
    elif st in (301,302) and not l.endswith('/solicita-oferta'): issues['link intern cu redirect'].append(l)
issues['link intern rupt']=bad
print('pagini verificate:', len(pages), '| legături interne:', len(links))
for k,v in issues.items():
    if v: print(f'\n## {k} ({len(v)})'); [print('  ',x) for x in v[:40]]
