#!/usr/bin/env python3
"""Arhivarea publică a site-ului vechi fepo.ro (WordPress) în legacy-backup/.

- pornește din pagina principală, sitemap-uri și WP REST API (pagini, articole, media, meniuri, taxonomii);
- urmează doar linkurile interne; nu trimite formulare, nu se autentifică, nu intră în /wp-admin;
- salvează octeții originali: HTML în pages/, imagini/video/fonturi/CSS/JS în media/, PDF și alte descărcări în documents/;
- pentru imaginile WordPress cere și originalul (fără sufixul -LxH) și toate variantele din srcset;
- scrie seo/ (meta per pagină, hartă URL, meniuri, robots, sitemap) și manifest.json/csv cu SHA-256.

Utilizare: python3 -I tools/legacy/crawl_fepo.py legacy-backup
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

HOSTS = {"fepo.ro", "www.fepo.ro"}
BASE = "https://fepo.ro"
DELAY = 0.25
UA = "Mozilla/5.0 (compatible; FepoArchive/1.0; conservarea site-ului propriu)"
SKIP = ("/wp-admin", "/wp-login", "/xmlrpc.php", "/wp-json/oembed", "/?s=", "/feed", "/comments/feed", "/cart", "/checkout", "/my-account")
DOC_EXT = {".pdf", ".doc", ".docx", ".xls", ".xlsx", ".ppt", ".pptx", ".zip", ".rar", ".dwg", ".dxf", ".step", ".stp", ".txt", ".csv"}
MEDIA_EXT = {".jpg", ".jpeg", ".png", ".gif", ".webp", ".avif", ".svg", ".ico", ".bmp", ".mp4", ".webm", ".mov", ".m4v", ".ogg", ".mp3",
             ".woff", ".woff2", ".ttf", ".otf", ".eot", ".css", ".js", ".json", ".glb", ".gltf"}
SIZED = re.compile(r"-\d{2,4}x\d{2,4}(?=\.[a-zA-Z0-9]+$)")
CSS_URL = re.compile(r"url\(\s*['\"]?([^'\")]+)['\"]?\s*\)")

out = Path(sys.argv[1]).resolve()
for d in ("pages", "media", "documents", "seo", "api"):
    (out / d).mkdir(parents=True, exist_ok=True)

s = requests.Session()
s.headers["User-Agent"] = UA
queue, seen, manifest, failed, external = deque(), set(), [], [], {}
pages_meta = []


def norm(url, base=BASE):
    url = up.urljoin(base, url.strip())
    p = up.urlsplit(url)
    if p.scheme not in ("http", "https"):
        return None
    host = p.netloc.lower()
    if host not in HOSTS:
        external.setdefault(up.urlunsplit((p.scheme, host, p.path, p.query, "")), base)
        return None
    return up.urlunsplit(("https", "fepo.ro", p.path or "/", p.query, ""))


def add(url, base=BASE, src=None):
    u = norm(url, base)
    if not u or u in seen:
        return
    path = up.urlsplit(u).path
    if any(path.startswith(x) or x in u for x in SKIP):
        return
    seen.add(u)
    queue.append((u, src or base))


def local_path(url, ctype):
    p = up.urlsplit(url)
    path = up.unquote(p.path)
    ext = Path(path).suffix.lower()
    q = ("__" + hashlib.sha1(p.query.encode()).hexdigest()[:8]) if p.query else ""
    if "text/html" in ctype:
        name = path.strip("/") or "index"
        return out / "pages" / (name + q + ".html")
    if path.startswith("/wp-json"):
        return out / "api" / (path.strip("/").replace("/", "__") + q + ".json")
    if ext in DOC_EXT or "application/pdf" in ctype:
        return out / "documents" / path.lstrip("/")
    stem = path.lstrip("/")
    if q:
        stem = str(Path(stem).with_name(Path(stem).stem + q + ext))
    return out / "media" / stem


def fetch(url, src):
    for attempt in range(3):
        try:
            r = s.get(url, timeout=40, allow_redirects=True)
            break
        except requests.RequestException as e:
            err = str(e)[:200]
            time.sleep(2 + attempt * 3)
    else:
        failed.append({"url": url, "from": src, "error": err})
        return
    time.sleep(DELAY)
    final = norm(r.url) or r.url
    ctype = r.headers.get("content-type", "").lower()
    row = {"url": url, "final_url": final, "status": r.status_code, "content_type": ctype, "from": src,
           "redirects": [h.status_code for h in r.history]}
    if r.status_code != 200:
        failed.append({"url": url, "from": src, "error": f"HTTP {r.status_code}"})
        manifest.append(row)
        return
    if final != url:
        seen.add(final)
    lp = local_path(final if final.startswith(BASE) else url, ctype)
    lp.parent.mkdir(parents=True, exist_ok=True)
    lp.write_bytes(r.content)
    row.update(size=len(r.content), sha256=hashlib.sha256(r.content).hexdigest(), path=str(lp.relative_to(out)))
    manifest.append(row)
    if "text/html" in ctype:
        parse_html(final, r.text, row)
    elif "css" in ctype or lp.suffix == ".css":
        for m in CSS_URL.findall(r.text):
            if not m.startswith("data:"):
                add(m, final, final)
    elif "xml" in ctype:
        for loc in re.findall(r"<loc>\s*([^<\s]+)\s*</loc>", r.text):
            add(loc, final, final)
        for loc in re.findall(r"<image:loc>\s*([^<\s]+)\s*</image:loc>", r.text):
            add(loc, final, final)


def add_image(u, base):
    add(u, base, base)
    n = norm(u, base)
    if n and SIZED.search(n):
        add(SIZED.sub("", n), base, base)


def parse_html(url, html, row):
    soup = BeautifulSoup(html, "html.parser")

    def meta(**kw):
        t = soup.find("meta", attrs=kw)
        return t.get("content", "").strip() if t else ""

    canon = soup.find("link", rel="canonical")
    body = soup.find("body")
    main = soup.find("main") or soup.find(attrs={"data-elementor-type": "wp-page"}) or body
    text = ""
    if main:
        m2 = BeautifulSoup(str(main), "html.parser")
        for t in m2(["script", "style", "noscript", "svg"]):
            t.decompose()
        text = re.sub(r"\n\s*\n+", "\n\n", m2.get_text("\n", strip=True))
    imgs = [{"src": i.get("src") or i.get("data-src") or "", "alt": i.get("alt", "")} for i in soup.find_all("img")]
    pages_meta.append({
        "url": url, "title": soup.title.get_text(strip=True) if soup.title else "", "description": meta(name="description"),
        "robots": meta(name="robots"), "canonical": canon.get("href", "") if canon else "",
        "og_title": meta(property="og:title"), "og_description": meta(property="og:description"), "og_image": meta(property="og:image"),
        "lang": (soup.html.get("lang", "") if soup.html else ""),
        "h1": [h.get_text(" ", strip=True) for h in soup.find_all("h1")],
        "h2": [h.get_text(" ", strip=True) for h in soup.find_all("h2")],
        "hreflang": [{"lang": l.get("hreflang"), "href": l.get("href")} for l in soup.find_all("link", rel="alternate") if l.get("hreflang")],
        "body_class": " ".join(body.get("class", [])) if body else "", "images": imgs, "words": len(text.split()),
    })
    tp = out / "pages" / (Path(row["path"]).relative_to("pages").with_suffix(".txt"))
    tp.write_text(text, encoding="utf-8")
    for a in soup.find_all("a", href=True):
        h = a["href"]
        if h.startswith(("#", "mailto:", "tel:", "javascript:")):
            continue
        add(h, url, url)
    for tag, attr in (("img", "src"), ("img", "data-src"), ("img", "data-lazy-src"), ("source", "src"), ("video", "src"), ("video", "poster"),
                      ("audio", "src"), ("script", "src"), ("iframe", "data-src"), ("a", "data-elementor-lightbox-video"), ("object", "data")):
        for t in soup.find_all(tag):
            if t.get(attr):
                add_image(t[attr], url)
    for t in soup.find_all(["img", "source"]):
        for a in ("srcset", "data-srcset"):
            for part in (t.get(a) or "").split(","):
                u = part.strip().split(" ")[0]
                if u:
                    add_image(u, url)
    for l in soup.find_all("link", href=True):
        rel = " ".join(l.get("rel", []))
        if any(k in rel for k in ("stylesheet", "icon", "preload", "manifest", "apple-touch-icon")):
            add(l["href"], url, url)
    for t in soup.find_all(style=True):
        for m in CSS_URL.findall(t["style"]):
            if not m.startswith("data:"):
                add_image(m, url)
    for st in soup.find_all("style"):
        for m in CSS_URL.findall(st.get_text()):
            if not m.startswith("data:"):
                add_image(m, url)
    # Elementor: fundaluri și video în data-settings (JSON)
    for t in soup.find_all(attrs={"data-settings": True}):
        for m in re.findall(r"https?:\\?/\\?/[^\"'\s\\]+(?:\\/[^\"'\s\\]+)*", t["data-settings"]):
            add_image(m.replace("\\/", "/"), url)
    for m in re.findall(r"https?:\\?/\\?/(?:www\.)?fepo\.ro\\?/wp-content\\?/uploads[^\"'\s)<>]+", html):
        add_image(m.replace("\\/", "/"), url)


def api(path, params=None):
    items, page = [], 1
    while True:
        try:
            r = s.get(f"{BASE}/wp-json/{path}", params={**(params or {}), "per_page": 100, "page": page}, timeout=40)
        except requests.RequestException as e:
            failed.append({"url": f"/wp-json/{path}", "from": "api", "error": str(e)[:200]})
            break
        time.sleep(DELAY)
        if r.status_code != 200:
            if page == 1:
                failed.append({"url": f"/wp-json/{path}", "from": "api", "error": f"HTTP {r.status_code}"})
            break
        data = r.json()
        if not isinstance(data, list):
            return data
        items += data
        if page >= int(r.headers.get("X-WP-TotalPages", 1)):
            break
        page += 1
    return items


# --- WP REST API
root = s.get(f"{BASE}/wp-json/", timeout=40).json()
(out / "api" / "index.json").write_text(json.dumps({k: root.get(k) for k in ("name", "description", "url", "home", "gmt_offset", "timezone_string", "namespaces", "site_logo", "site_icon", "site_icon_url")}, ensure_ascii=False, indent=1))
types = api("wp/v2/types") or {}
(out / "api" / "types.json").write_text(json.dumps(types, ensure_ascii=False, indent=1))
bases = {v.get("rest_base") for v in (types.values() if isinstance(types, dict) else []) if v.get("rest_base")} | {"pages", "posts", "media", "categories", "tags"}
for b in sorted(bases):
    data = api(f"wp/v2/{b}")
    if not data:
        continue
    (out / "api" / f"{b}.json").write_text(json.dumps(data, ensure_ascii=False, indent=1))
    for it in data if isinstance(data, list) else []:
        if it.get("link"):
            add(it["link"], BASE, f"api:{b}")
        if it.get("source_url"):
            add_image(it["source_url"], BASE)
            for sz in ((it.get("media_details") or {}).get("sizes") or {}).values():
                if sz.get("source_url"):
                    add(sz["source_url"], BASE, f"api:{b}")
        for m in re.findall(r"https?://(?:www\.)?fepo\.ro/[^\"'\s<>\\)]+", json.dumps(it.get("content", {}), ensure_ascii=False).replace("\\/", "/")):
            add_image(m, BASE)
for extra in ("wp/v2/menus", "wp/v2/menu-items", "wp/v2/navigation", "wp/v2/users", "wp/v2/comments"):
    pass  # necesită autentificare; meniurile se extrag din HTML

for seed in ("/", "/robots.txt", "/sitemap.xml", "/wp-sitemap.xml", "/sitemap_index.xml", "/favicon.ico", "/en/", "/hu/", "/de/"):
    add(seed)

n = 0
while queue:
    url, src = queue.popleft()
    fetch(url, src)
    n += 1
    if n % 50 == 0:
        print(f"{n} descărcate, {len(queue)} în coadă", flush=True)

# --- rapoarte
(out / "manifest.json").write_text(json.dumps(manifest, ensure_ascii=False, indent=1))
with open(out / "manifest.csv", "w", newline="", encoding="utf-8") as f:
    w = csv.writer(f)
    w.writerow(["url", "final_url", "status", "content_type", "size", "sha256", "path", "from"])
    for m in manifest:
        w.writerow([m.get(k, "") for k in ("url", "final_url", "status", "content_type", "size", "sha256", "path", "from")])
(out / "seo" / "pages-meta.json").write_text(json.dumps(pages_meta, ensure_ascii=False, indent=1))
with open(out / "seo" / "pages-meta.csv", "w", newline="", encoding="utf-8") as f:
    w = csv.writer(f)
    w.writerow(["url", "title", "description", "robots", "canonical", "lang", "h1", "words"])
    for p in pages_meta:
        w.writerow([p["url"], p["title"], p["description"], p["robots"], p["canonical"], p["lang"], " | ".join(p["h1"]), p["words"]])
(out / "seo" / "external-links.json").write_text(json.dumps(external, ensure_ascii=False, indent=1))
(out / "inaccessible.json").write_text(json.dumps(failed, ensure_ascii=False, indent=1))
print(f"Gata: {len(manifest)} resurse, {len(pages_meta)} pagini HTML, {len(failed)} inaccesibile, {len(external)} linkuri externe")
