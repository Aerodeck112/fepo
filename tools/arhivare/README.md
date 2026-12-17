# Unelte de arhivare (site-ul vechi argento-group.com)

```bash
python3 -I tools/arhivare/crawl.py arhiva/AAAA-LL-ZZ-captura-publica                      # captură publică + manifest SHA-256
python3 -I tools/arhivare/offline.py arhiva/AAAA-LL-ZZ-captura-publica                    # copie navigabilă offline
node tools/arhivare/capturi.js arhiva/.../capturi <url...>                                # capturi desktop + mobil
node tools/arhivare/verifica-offline.js arhiva/AAAA-LL-ZZ-captura-publica                 # verificare cu originea blocată
python3 -I tools/arhivare/harta_migrare.py arhiva/AAAA-LL-ZZ-captura-publica docs/migrare/harta-migrare.csv
```

Crawler-ul respectă robots.txt, face o pauză de 0,35 s între cereri, nu se autentifică și nu trimite formulare.
Fiecare cerere pleacă fără sesiune, cu cookie-ul `frontend_lang` al limbii din URL (altfel Odoo redirecționează 303).
