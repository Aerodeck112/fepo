#!/bin/bash
# Lighthouse (performanță, accesibilitate, bune practici, SEO) pe șabloanele reprezentative, mobil și desktop.
# Folosire: tools/seo/lighthouse.sh https://argento-group.com [director-ieșire]
# Cere Node și Chrome/Chromium (CHROME_PATH); instalează Lighthouse 13 local, la prima rulare, în directorul de ieșire.
set -u
BASE="${1:-http://127.0.0.1:8090}"; OUT="${2:-lighthouse-$(date +%Y%m%d)}"
mkdir -p "$OUT" && cd "$OUT"
[ -x node_modules/.bin/lighthouse ] || npm i --silent --no-save lighthouse@13 >/dev/null
PAGES="/ /bg /de/technologien/folgeverbundstanzen /tehnologii/zincare-electrolitica /grup /grup/fepo
/piese-si-aplicatii/papuci-de-reazem /capacitati-si-utilaje /resurse-tehnice/costul-stantei-si-seria /resurse-tehnice
/solicita-oferta /en/contact"
i=0
for p in $PAGES; do
  i=$((i+1))
  for mode in mobile desktop; do
    extra=""; [ "$mode" = desktop ] && extra="--preset=desktop"
    for try in 1 2 3; do   # Chromium headless poate pierde uneori trasarea (NO_NAVSTART): se reia
      ./node_modules/.bin/lighthouse "$BASE$p" $extra --quiet --chrome-flags="--headless=new --no-sandbox" \
        --output=json --output=html --output-path="$i-$mode" \
        --only-categories=performance,accessibility,best-practices,seo >/dev/null 2>"$i-$mode.err"
      python3 -c "import json,sys; sys.exit(1 if json.load(open('$i-$mode.report.json')).get('runtimeError') else 0)" && break
    done
    python3 - "$i-$mode.report.json" "$p" "$mode" <<'PY'
import json, sys
d = json.load(open(sys.argv[1])); c = d['categories']; a = d['audits']
s = lambda k: round((c[k]['score'] or 0) * 100)
print(f"{sys.argv[2]:45} {sys.argv[3]:8} perf {s('performance'):3}  a11y {s('accessibility'):3}  bp {s('best-practices'):3}  seo {s('seo'):3}  "
      f"LCP {a['largest-contentful-paint'].get('displayValue','–')}  CLS {a['cumulative-layout-shift'].get('displayValue','–')}  TBT {a['total-blocking-time'].get('displayValue','–')}")
PY
  done
done
