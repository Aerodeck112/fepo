#!/usr/bin/env python3
"""Captură publică a site-ului argento-group.com (Odoo) pentru conservare.

Ce face:
- pornește din sitemap.xml, pagina principală și variantele de limbă;
- urmează doar linkurile interne (același host), cu pauză între cereri;
- salvează octeții originali pentru pagini, CSS, JS, imagini, fonturi și documente;
- pentru imaginile Odoo cere și atașamentul original (data-original-id / data-original-src);
- scrie manifest.json și manifest.csv (URL, limbă, tip, dimensiune, SHA-256, cale locală, stare).

Nu trimite formulare, nu se autentifică și nu urmează /web/login, /web/session etc.
Utilizare: python3 -I crawl.py <director_iesire>
"""
import csv
import hashlib
import json
import re
import sys
import time
import urllib.parse as up
from collections import deque
from pathlib import Path

import requests
from bs4 import BeautifulSoup

HOST = "www.argento-group.com"
BASE = f"https://{HOST}"
LANGS = ["", "en", "hu"]  # ro_RO implicit, /en, /hu (din selectorul de limbă)
DELAY = 0.35
UA = "Mozilla/5.0 (compatible; ArgentoArchive/1.0; conservare site propriu)"
SKIP_PREFIXES = (
    "/web/login", "/web/signup", "/web/reset_password", "/web/session", "/web/database",
    "/odoo", "/my", "/shop/cart", "/website/social/", "/website/lang/", "/web/webclient",
    "/website/translations", "/website/snippet", "/website/track", "/calendar",
)
PAGE_TYPES = ("text/html",)
# Rute găsite prin sondare (nu apar în sitemap sau meniu)
EXTRA_SEEDS = ["/blog", "/terms", "/website/info", "/contactus-thank-you", "/your-ticket-has-been-submitted"]
ODOO_IMG = re.compile(r"^/web/image/(\d+)(?:-[0-9a-f]+)?(?:/|$)")

out = Path(sys.argv[1]).resolve()
files_dir = out / "fisiere"
files_dir.mkdir(parents=True, exist_ok=True)

s = requests.Session()
s.headers["User-Agent"] = UA

records = {}          # url -> record
linked_from = {}      # url -> set(page urls)
external = {}         # url -> set(page urls)
queue = deque()
seen = set()


def norm(url, base=None):
    if base:
        url = up.urljoin(base, url)
    p = up.urlsplit(url)
    if p.scheme not in ("http", "https"):
        return None
    host = p.netloc.lower()
    if host in ("argento-group.com",):
        host = HOST
    path = p.path or "/"
    return up.urlunsplit(("https", host, path, p.query, ""))


def is_internal(url):
    return up.urlsplit(url).netloc == HOST


def local_path(url, ctype):
    p = up.urlsplit(url)
    path = up.unquote(p.path)
    if path.endswith("/"):
        path += "index"
    if ctype.startswith("text/html") and not path.endswith(".html"):
        path += ".html"
    if p.query:
        q = hashlib.sha1(p.query.encode()).hexdigest()[:10]
        stem, dot, ext = path.rpartition(".")
        path = f"{stem}__q{q}.{ext}" if dot and "/" not in ext else f"{path}__q{q}"
    safe = re.sub(r"[^A-Za-z0-9._/\-]", "_", path).lstrip("/")
    return Path(HOST) / safe


def enqueue(url, src=None, kind="any"):
    if not url:
        return
    if not is_internal(url):
        if src:
            external.setdefault(url, set()).add(src)
        return
    path = up.urlsplit(url).path
    if path.startswith(SKIP_PREFIXES):
        records.setdefault(url, {"url": url, "status": "exclus (rută de sistem/autentificare)", "kind": kind})
        return
    if src:
        linked_from.setdefault(url, set()).add(src)
    m = ODOO_IMG.match(path)
    if m and path != f"/web/image/{m.group(1)}":
        # varianta afișată poate fi redimensionată/optimizată; cerem și atașamentul integral
        enqueue(f"{BASE}/web/image/{m.group(1)}", url, "odoo-original")
    if url in seen:
        return
    seen.add(url)
    queue.append((url, kind))


def lang_of(url):
    seg = up.urlsplit(url).path.strip("/").split("/")[0]
    return seg if seg in ("en", "hu") else "ro"


CSS_URL = re.compile(r"url\(\s*['\"]?([^'\")]+)['\"]?\s*\)")
CSS_IMPORT = re.compile(r"@import\s+['\"]([^'\"]+)['\"]")


def parse_html(url, body):
    soup = BeautifulSoup(body, "html.parser")
    for a in soup.find_all("a", href=True):
        h = a["href"].strip()
        if h.startswith(("mailto:", "tel:", "javascript:", "#")):
            continue
        enqueue(norm(h, url), url, "link")
    for tag, attr in (("link", "href"), ("script", "src"), ("img", "src"), ("source", "src"),
                      ("video", "src"), ("video", "poster"), ("iframe", "src"), ("embed", "src")):
        for el in soup.find_all(tag):
            v = el.get(attr)
            if v and not v.startswith("data:"):
                enqueue(norm(v, url), url, tag)
    for el in soup.find_all(True):
        for attr in ("srcset", "data-srcset"):
            if el.get(attr):
                for part in el[attr].split(","):
                    u = part.strip().split(" ")[0]
                    if u:
                        enqueue(norm(u, url), url, "srcset")
        for attr in ("data-src", "data-original-src", "data-bg", "data-background"):
            if el.get(attr) and not el[attr].startswith("data:"):
                enqueue(norm(el[attr], url), url, attr)
        oid = el.get("data-original-id")
        if oid and oid.isdigit():
            enqueue(f"{BASE}/web/image/{oid}", url, "odoo-original")
        if el.get("style"):
            for u in CSS_URL.findall(el["style"]):
                if not u.startswith("data:"):
                    enqueue(norm(u, url), url, "style")
    for st in soup.find_all("style"):
        for u in CSS_URL.findall(st.get_text()):
            if not u.startswith("data:"):
                enqueue(norm(u, url), url, "style")
    for m in soup.find_all("meta"):
        if m.get("property", "").startswith("og:image") or m.get("name", "") in ("twitter:image",):
            enqueue(norm(m.get("content", ""), url), url, "meta-image")
    # variante de limbă anunțate de pagină
    for l in soup.find_all("link", rel=lambda r: r and "alternate" in r):
        if l.get("hreflang"):
            enqueue(norm(l["href"], url), url, "hreflang")
    meta = {
        "title": soup.title.get_text(strip=True) if soup.title else None,
        "description": (soup.find("meta", attrs={"name": "description"}) or {}).get("content"),
        "canonical": (soup.find("link", rel="canonical") or {}).get("href"),
        "html_lang": (soup.html or {}).get("lang") if soup.html else None,
        "h1": [h.get_text(" ", strip=True) for h in soup.find_all("h1")],
        "hreflang": {l["hreflang"]: l["href"] for l in soup.find_all("link", rel=lambda r: r and "alternate" in r) if l.get("hreflang")},
        "generator": (soup.find("meta", attrs={"name": "generator"}) or {}).get("content"),
        "forms": [{"action": f.get("action"), "fields": [i.get("name") for i in f.find_all(["input", "textarea", "select"]) if i.get("name")]} for f in soup.find_all("form")],
        "imgs_without_alt": sum(1 for i in soup.find_all("img") if not (i.get("alt") or "").strip()),
        "imgs_total": len(soup.find_all("img")),
    }
    main = soup.find("main") or soup.find(id="wrap") or soup.body
    text = main.get_text("\n", strip=True) if main else ""
    return meta, text


def parse_css(url, body):
    t = body.decode("utf-8", "replace")
    for u in CSS_URL.findall(t) + CSS_IMPORT.findall(t):
        if not u.startswith("data:"):
            enqueue(norm(u, url), url, "css-ref")


def fetch(url, kind):
    # Odoo ține limba în cookie-ul frontend_lang; fără resetare, după /hu paginile RO
    # sunt redirecționate 303 spre /hu. Fiecare cerere pleacă fără sesiune, cu limba URL-ului.
    lang_cookie = {"ro": "ro_RO", "en": "en_US", "hu": "hu_HU"}[lang_of(url)]
    for attempt in range(3):
        try:
            s.cookies.clear()
            r = s.get(url, timeout=60, allow_redirects=True, cookies={"frontend_lang": lang_cookie})
            return r
        except requests.RequestException as e:
            err = str(e)
            time.sleep(2 * (attempt + 1))
    return err


def main():
    # 1. surse de pornire
    sm = s.get(f"{BASE}/sitemap.xml", timeout=30).text
    sitemap_urls = re.findall(r"<loc>([^<]+)</loc>", sm)
    (out / "sitemap.xml").write_text(sm)
    (out / "robots.txt").write_text(s.get(f"{BASE}/robots.txt", timeout=30).text)
    starts = [f"{BASE}/"] + sitemap_urls + [BASE + p for p in EXTRA_SEEDS]
    for u in starts:
        u = norm(u)
        p = up.urlsplit(u).path
        for lg in LANGS:
            enqueue(norm(f"{BASE}/{lg}{p}" if lg else u), None, "seed")
    texts = {}
    while queue:
        url, kind = queue.popleft()
        time.sleep(DELAY)
        r = fetch(url, kind)
        rec = {"url": url, "kind": kind, "lang": lang_of(url)}
        if isinstance(r, str):
            rec.update(status="eșuat", error=r)
            records[url] = rec
            continue
        ctype = r.headers.get("content-type", "").split(";")[0].strip()
        rec.update(http=r.status_code, final_url=r.url, content_type=ctype,
                   redirects=[h.url for h in r.history])
        final = norm(r.url)
        if r.history and final != url:
            rec["status"] = f"redirect {r.history[0].status_code} → {final}"
            records[url] = rec
            enqueue(final, url, kind)
            continue
        if r.status_code != 200:
            rec["status"] = f"HTTP {r.status_code}"
            records[url] = rec
            continue
        body = r.content
        lp = local_path(url, ctype)
        dest = files_dir / lp
        dest.parent.mkdir(parents=True, exist_ok=True)
        dest.write_bytes(body)
        rec.update(status="salvat", size=len(body), sha256=hashlib.sha256(body).hexdigest(),
                   path=str(Path("fisiere") / lp),
                   content_disposition=r.headers.get("content-disposition"),
                   last_modified=r.headers.get("last-modified"))
        if ctype in PAGE_TYPES:
            meta, text = parse_html(url, body)
            rec["page"] = meta
            texts[url] = text
        elif ctype == "text/css":
            parse_css(url, body)
        records[url] = rec
        print(f"[{len(records):4}] {rec['status']:8} {ctype:28} {url}", flush=True)

    # texte extrase
    tdir = out / "texte"
    for url, text in texts.items():
        lp = local_path(url, "text/html").with_suffix(".txt")
        d = tdir / lp
        d.parent.mkdir(parents=True, exist_ok=True)
        d.write_text(f"URL: {url}\n\n{text}\n")

    rows = []
    for url, rec in sorted(records.items()):
        rec["linked_from"] = sorted(linked_from.get(url, []))[:20]
        rec["sitemap"] = url in {norm(u) for u in sitemap_urls}
        rows.append(rec)
    (out / "manifest.json").write_text(json.dumps(rows, ensure_ascii=False, indent=1))
    with open(out / "manifest.csv", "w", newline="") as f:
        w = csv.writer(f)
        w.writerow(["url", "limba", "tip", "http", "stare", "dimensiune", "sha256", "cale_locala",
                    "in_sitemap", "titlu", "gasit_pe"])
        for r in rows:
            w.writerow([r["url"], r.get("lang"), r.get("content_type"), r.get("http"), r.get("status"),
                        r.get("size"), r.get("sha256"), r.get("path"), r.get("sitemap"),
                        (r.get("page") or {}).get("title"), " | ".join(r["linked_from"][:3])])
    (out / "linkuri-externe.json").write_text(json.dumps({u: sorted(v)[:10] for u, v in sorted(external.items())}, ensure_ascii=False, indent=1))
    print(f"GATA: {len(rows)} intrări, {sum(1 for r in rows if r.get('status')=='salvat')} salvate, {len(external)} linkuri externe")


if __name__ == "__main__":
    main()
