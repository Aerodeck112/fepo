#!/usr/bin/env python3
"""Harta de migrare: fiecare URL vechi (pagină, imagine, document) → destinația din noul hub.

Destinațiile sunt PROPUSE: stare „propus” până la aprobarea editorială.
Utilizare: python3 -I harta_migrare.py <director_captura> <fisier_csv_iesire>
"""
import csv
import json
import re
import sys
import urllib.parse as up
from pathlib import Path

root = Path(sys.argv[1])
rows = json.load(open(root / "manifest.json"))

# cheie RO veche → (destinație RO, slug EN, slug HU, notă)
PAGINI = {
    "/": ("/", "", "", "pagina principală nouă: piesa urmărită de la desen la produs"),
    "/despre-noi": ("/grup", "group", "csoport", "echipa și istoricul se mută în pagina Grup"),
    "/grupsimex": ("/grup", "group", "csoport", "conține rolul Grup Simex: strunjire, frezare, electroeroziune; vezi și /companii/grup-simex"),
    "/definitii-argento-group": ("/tehnologii", "technologies", "technologiak", "pagină SEO de definiții; conținutul intră în Tehnologii și glosar"),
    "/stante-proiectare-productie": ("/tehnologii/proiectare-executie-stante-matrite", "technologies/progressive-die-design-manufacturing", "technologiak/sajtoloszerszam-tervezes-gyartas", ""),
    "/proiectare-stante": ("/tehnologii/proiectare-executie-stante-matrite", "technologies/progressive-die-design-manufacturing", "technologiak/sajtoloszerszam-tervezes-gyartas", "alias vechi Odoo (301)"),
    "/matrite-personalizate": ("/tehnologii/proiectare-executie-stante-matrite", "technologies/progressive-die-design-manufacturing", "technologiak/sajtoloszerszam-tervezes-gyartas", "„matrițe” = scule de deformare la rece, nu matrițe de injecție"),
    "/stantare-argento-group": ("/tehnologii/stantare-progresiva", "technologies/progressive-stamping", "technologiak/progressziv-sajtolas", ""),
    "/stampare-metal": ("/tehnologii/stantare-progresiva", "technologies/progressive-stamping", "technologiak/progressziv-sajtolas", "termen „stampare” = variantă de căutare pentru ștanțare"),
    "/ambutisare-metal": ("/tehnologii/ambutisare", "technologies/deep-drawing", "technologiak/melyhuzas", "disponibilitate și companie executantă de validat"),
    "/productie-piese-metalice-cnc": ("/tehnologii/productie-piese-metalice", "technologies/metal-parts-production", "technologiak/fem-alkatresz-gyartas", ""),
    "/productie": ("/tehnologii/productie-piese-metalice", "technologies/metal-parts-production", "technologiak/fem-alkatresz-gyartas", "alias vechi Odoo (301)"),
    "/prelucrari-mecanice-prin-aschiere": ("/tehnologii/prelucrari-mecanice-cnc", "technologies/cnc-machining", "technologiak/cnc-forgacsolas", "executant: Grup Simex (după pagina /grupsimex)"),
    "/prelucrari-metal-prin-eroziune-electrica": ("/tehnologii/electroeroziune", "technologies/edm", "technologiak/szikraforgacsolas", "executant: Grup Simex (după pagina /grupsimex)"),
    "/zincare-electrolitica": ("/tehnologii/zincare-electrolitica", "technologies/electrolytic-zinc-plating", "technologiak/galvanikus-horganyzas", "executant: ELGAROM; gabarit 1950×1000 vs 1900×1200 mm de reconciliat"),
    "/produse-stantate": ("/piese-si-aplicatii", "parts-applications", "alkatreszek-alkalmazasok", "formularul vechi de pe pagină → RFQ contextual"),
    "/coltar-metalic": ("/piese-si-aplicatii/coltar-metalic", "parts-applications/metal-corner-bracket", "alkatreszek-alkalmazasok/fem-sarokelem", ""),
    "/papuc-de-reazem-sarcini-grele": ("/piese-si-aplicatii/papuc-de-reazem-sarcini-grele", "parts-applications/heavy-duty-support-foot", "alkatreszek-alkalmazasok/nehez-terhelesu-tamaszlab", "are fișă tehnică PDF"),
    "/papuc-de-reazem-sarcini-usoare": ("/piese-si-aplicatii/papuc-de-reazem-sarcini-usoare", "parts-applications/light-duty-support-foot", "alkatreszek-alkalmazasok/konnyu-terhelesu-tamaszlab", ""),
    "/furnizor-de-piese-ambutisate-in-domeniul-auto": ("/industrii/auto", "industries/automotive", "iparagak/autoipar", "sector vizat vs experiență demonstrată: de distins"),
    "/narcis-pop": ("/grup", "group", "csoport", "pagină personală cu vCard: decizie beneficiar (date personale)"),
    "/dorin-botog": ("/grup", "group", "csoport", "pagină personală cu vCard: decizie beneficiar (date personale)"),
    "/blog": ("/resurse-tehnice", "technical-resources", "muszaki-forrasok", "blog gol pe site-ul vechi"),
    "/contactus": ("/contact", "contact", "kapcsolat", ""),
    "/contactus-thank-you": ("/contact", "contact", "kapcsolat", "pagină de confirmare formular"),
    "/your-ticket-has-been-submitted": ("/contact", "contact", "kapcsolat", "confirmare Helpdesk Odoo: există un formular de tichete de identificat în admin"),
    "/politica-de-confidentialitate": ("/politica-de-confidentialitate", "privacy-policy", "adatvedelmi-szabalyzat", "revizie juridică (operator, DPO, noile prelucrări RFQ/AI)"),
    "/politica-de-cookies": ("/politica-de-cookies", "cookie-policy", "cookie-szabalyzat", "linkul /cookie-policy din bannerul vechi dă 404"),
    "/cookie-policy": ("/politica-de-cookies", "cookie-policy", "cookie-szabalyzat", "404 pe site-ul vechi, redirect util"),
    "/termeni-si-conditii": ("/termeni-si-conditii", "terms-and-conditions", "altalanos-szerzodesi-feltetelek", ""),
    "/terms": ("/termeni-si-conditii", "terms-and-conditions", "altalanos-szerzodesi-feltetelek", "șablon Odoo de condiții de vânzare cu GRUP SIMEX: decizie juridică"),
    "/website/info": (None, None, None, "pagină de sistem Odoo: 410"),
}


def lang_split(path):
    parts = path.strip("/").split("/", 1)
    if parts[0] in ("en", "hu"):
        return parts[0], "/" + (parts[1] if len(parts) > 1 else "")
    return "ro", path or "/"


out = []
for r in rows:
    url = r["url"]
    path = up.urlsplit(url).path
    ct = r.get("content_type") or ""
    st = r.get("status", "")
    lang, base = lang_split(path)
    base = base.rstrip("/") or "/"
    rec = {"sursa_id": "", "limba": lang, "url_vechi": url, "tip": ct or st.split(" ")[0],
           "sha256": r.get("sha256", ""), "dimensiune": r.get("size", ""), "cale_arhiva": r.get("path", ""),
           "destinatie_noua": "", "actiune": "", "stare": "", "nota": ""}
    m = re.match(r"^/web/(?:image|content)/(\d+)", path)
    if m:
        rec["sursa_id"] = f"ir.attachment:{m.group(1)}"
    if "/website/social/" in path:
        rec.update(actiune="—", stare="doar arhivă", nota="redirect social Odoo; profilurile reale se configurează în noul site")
    elif base.startswith(("/html_editor/", "/html_builder/", "/web_editor/", "/base/static/", "/website/static/")):
        rec.update(actiune="—", stare="doar arhivă",
                   nota="resursă de temă/sistem Odoo, nu se migrează" + (" (404 pe sursă)" if st.startswith("HTTP") else ""))
    elif ct == "text/html" or base in PAGINI:
        if base in PAGINI:
            ro, en, hu, nota = PAGINI[base]
            if ro is None:
                rec.update(actiune="410", stare="propus", nota=nota)
            else:
                dest = ro if lang == "ro" else f"/{lang}/" + {"en": en, "hu": hu}[lang]
                dest = dest.rstrip("/") or "/"
                rec.update(destinatie_noua=dest, actiune="200" if dest == path else "301",
                           stare="propus", nota=nota + ("; slug HU de aprobat în glosar" if lang == "hu" else ""))
        else:
            rec.update(stare="nemapat", nota="pagină descoperită fără destinație")
    elif m and ct.startswith(("image/", "application/pdf")):
        name = Path(path).name if not path.rstrip("/").split("/")[-1].isdigit() else ""
        cd = r.get("content_disposition") or ""
        fn = re.search(r'filename="?([^";]+)', cd)
        name = name or (fn.group(1) if fn else m.group(1))
        slug = re.sub(r"[^a-z0-9.]+", "-", up.unquote(name).lower()).strip("-")
        dest = f"/media/arhiva/{m.group(1)}-{slug}"
        rec.update(destinatie_noua=dest, actiune="301", stare="de importat",
                   nota="original atașament" if r.get("kind") == "odoo-original" else "variantă afișată")
    elif "/html_builder/shape/" in path or "/web_editor/shape/" in path or ct.startswith(("text/css", "application/javascript", "font/")) or path.startswith(("/web/static", "/website/static", "/web/assets", "/sign/static", "/web_enterprise")):
        rec.update(actiune="—", stare="doar arhivă", nota="resursă de temă/sistem Odoo, nu se migrează")
    elif path.startswith("/web/image/website"):
        rec.update(actiune="—", stare="doar arhivă", nota="favicon/imagine implicită Odoo; favicon nou din brand")
    else:
        rec.update(stare="de analizat")
    out.append(rec)

with open(sys.argv[2], "w", newline="") as f:
    w = csv.DictWriter(f, fieldnames=list(out[0].keys()))
    w.writeheader()
    w.writerows(sorted(out, key=lambda x: (x["stare"], x["limba"], x["url_vechi"])))

from collections import Counter
print(Counter(r["stare"] for r in out))
