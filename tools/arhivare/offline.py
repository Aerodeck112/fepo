#!/usr/bin/env python3
"""Construiește copia navigabilă offline din captura publică.

Copiază HTML și CSS în <captura>/offline/ și rescrie URL-urile interne spre fișierele
salvate în <captura>/fisiere/ (căi relative). Octeții originali din fisiere/ rămân neatinși.
Utilizare: python3 -I offline.py <director_captura>
"""
import json
import os
import re
import sys
import urllib.parse as up
from pathlib import Path

root = Path(sys.argv[1]).resolve()
rows = json.load(open(root / "manifest.json"))
HOST = "www.argento-group.com"

by_url = {r["url"]: r for r in rows}


def resolve(url, depth=0):
    r = by_url.get(url)
    if not r or depth > 5:
        return None
    if r.get("status") == "salvat":
        return r["path"]
    st = r.get("status", "")
    if st.startswith("redirect") and "→" in st:
        return resolve(st.split("→", 1)[1].strip(), depth + 1)
    return None


def norm(u, base):
    u = u.strip()
    if not u or u.startswith(("data:", "mailto:", "tel:", "javascript:", "#")):
        return None, ""
    full = up.urljoin(base, u)
    p = up.urlsplit(full)
    if p.netloc not in (HOST, "argento-group.com"):
        return None, ""
    frag = f"#{p.fragment}" if p.fragment else ""
    return up.urlunsplit(("https", HOST, p.path or "/", p.query, "")), frag


def offline_target(saved_path):
    """HTML și CSS trăiesc în offline/, restul rămâne în fisiere/."""
    if saved_path.endswith((".html", ".css")) or "__q" in saved_path and saved_path.endswith(".css"):
        return Path("offline") / Path(saved_path).relative_to("fisiere")
    return Path(saved_path)


def rel(from_file, to_file):
    return os.path.relpath(root / to_file, (root / from_file).parent).replace(os.sep, "/")


ATTR = re.compile(r'(\s(?:href|src|data-src|data-original-src|poster|content)=)(["\'])(.*?)\2', re.S)
SRCSET = re.compile(r'(\s(?:srcset|data-srcset)=)(["\'])(.*?)\2', re.S)
# ghilimelele din atributul style apar codificate ca entități (&#34; / &#39; / &quot;)
CSSURL = re.compile(r"url\(\s*(&#34;|&#39;|&quot;|['\"]?)(.+?)\1\s*\)")


def rewrite(text, base, me):
    def one(u):
        u = u.replace("&amp;", "&")
        n, frag = norm(u, base)
        if not n:
            return u
        tgt = resolve(n)
        return rel(me, offline_target(tgt)) + frag if tgt else u

    text = ATTR.sub(lambda m: f"{m.group(1)}{m.group(2)}{one(m.group(3))}{m.group(2)}", text)
    text = SRCSET.sub(lambda m: m.group(1) + m.group(2) + ", ".join(
        " ".join([one(p.strip().split(" ")[0])] + p.strip().split(" ")[1:]) for p in m.group(3).split(",") if p.strip()
    ) + m.group(2), text)
    text = CSSURL.sub(lambda m: f"url({m.group(1)}{one(m.group(2))}{m.group(1)})", text)
    return text


count = 0
for r in rows:
    if r.get("status") != "salvat":
        continue
    ct = r.get("content_type") or ""
    if ct not in ("text/html", "text/css"):
        continue
    me = offline_target(r["path"])
    text = (root / r["path"]).read_bytes().decode("utf-8", "replace")
    out = rewrite(text, r["url"], me)
    if ct == "text/html":
        banner = ('<div style="position:sticky;top:0;z-index:99999;background:#111;color:#ffc40e;'
                  'font:13px/1.4 sans-serif;padding:6px 12px">Copie de arhivă offline — captură publică '
                  f'2026-12-08 a {r["url"]}</div>')
        out = re.sub(r"(<body[^>]*>)", r"\1" + banner, out, count=1)
    dest = root / me
    dest.parent.mkdir(parents=True, exist_ok=True)
    dest.write_text(out)
    count += 1

(root / "offline" / "index.html").write_text(
    '<!doctype html><meta charset="utf-8"><title>Arhivă argento-group.com</title>'
    '<meta http-equiv="refresh" content="0; url=www.argento-group.com/index.html">'
    '<a href="www.argento-group.com/index.html">Deschide copia offline</a>')
print(f"{count} fișiere HTML/CSS rescrise în offline/")
