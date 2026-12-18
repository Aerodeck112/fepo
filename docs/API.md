# API FEPO

Platforma FEPO expune un singur punct de acces programatic. Este un **ciot pentru o viitoare integrare la nivel de grup**: numai citire, numai cifre agregate, **dezactivat implicit**.

Platforma nu trimite niciodată date din proprie inițiativă către alte companii din grup sau către terți. Nu există webhook-uri și nu există sincronizare automată.

## `GET /api/crm/v1/summary`

Întoarce numărul de oportunități din fiecare etapă a pipeline-ului CRM.

### Ce NU conține

Nume de companii sau de persoane, adrese de email, telefoane, titluri de oportunități, valori, note, fișiere, identificatori interni. Răspunsul are doar cheile etapelor, etichetele lor și câte o numărătoare.

### Activare

1. Un **administrator** deschide în panou *CRM → Integrare grup (API)* (`/admin/crm/integrare`). Niciun alt rol nu are acces la această pagină (permisiunea `crm.api`).
2. Apasă *Generează cheia*. Cheia este afișată **o singură dată**; în baza de date se păstrează doar amprenta ei SHA-256 (setarea `crm.api_token_hash`).
3. Apasă *Activează API-ul* (setarea `crm.api_enabled`).

Ambele acțiuni cer reconfirmarea parolei și sunt trecute în jurnalul de audit (`crm.api.activat`, `crm.api.dezactivat`, `crm.api.cheie_generata`). Generarea unei chei noi o invalidează imediat pe cea veche. Există o singură cheie activă.

### Autentificare

Antetul `Authorization: Bearer <cheie>`. Cheia nu este acceptată în adresă (query string) și nici în cookie-uri. Ruta nu folosește sesiune și nu setează cookie-uri.

### Limită de cereri

30 de cereri pe minut pentru fiecare adresă IP. Antetele `X-RateLimit-Limit` și `X-RateLimit-Remaining` arată starea; peste limită răspunsul este `429`.

### Răspunsuri

| Cod | Când | Corp |
| --- | --- | --- |
| `200` | API activ și cheie corectă | vezi mai jos |
| `401` | API activ, dar cheia lipsește, este greșită sau nu a fost generată | `{"error":"unauthorized"}` |
| `404` | API dezactivat (starea implicită), indiferent de cheie | `{"error":"not_found"}` |
| `405` | Altă metodă decât `GET` / `HEAD` | — |
| `429` | Limita de cereri a fost depășită | — |

Cât timp API-ul este dezactivat, răspunsul este `404` chiar și cu o cheie validă, astfel încât existența lui nu poate fi verificată din exterior.

### Exemplu

```bash
curl -H "Authorization: Bearer fepo_…" https://fepo.ro/api/crm/v1/summary
```

```json
{
  "version": 1,
  "generated_at": "2026-12-17T10:15:00+02:00",
  "stages": [
    { "key": "cerere_noua", "label": "Cerere nouă", "count": 4 },
    { "key": "in_analiza", "label": "În analiză", "count": 2 },
    { "key": "documentatie_incompleta", "label": "Documentație incompletă", "count": 1 },
    { "key": "evaluare_tehnica", "label": "Evaluare tehnică", "count": 0 },
    { "key": "in_pregatire_oferta", "label": "În pregătire ofertă", "count": 3 },
    { "key": "oferta_transmisa", "label": "Ofertă transmisă", "count": 5 },
    { "key": "negociere", "label": "Negociere", "count": 1 },
    { "key": "aprobat", "label": "Aprobat", "count": 2 },
    { "key": "in_executie", "label": "În execuție", "count": 2 },
    { "key": "finalizat", "label": "Finalizat", "count": 11 },
    { "key": "pierdut", "label": "Pierdut", "count": 6 }
  ]
}
```

Cifrele din exemplu sunt ilustrative. Etapele apar întotdeauna toate, în ordinea pipeline-ului, inclusiv cele cu zero oportunități. `generated_at` este în format ISO 8601. Răspunsul are `Cache-Control: no-store`.

### Stabilitate

Câmpul `version` este `1`. Cheile etapelor (`key`) sunt stabile; etichetele (`label`) sunt text în limba română și se pot schimba. Orice extindere viitoare (alte resurse, scriere) va fi un punct de acces nou, documentat aici, tot dezactivat implicit.

### În cod

- rută: `platform/routes/crm-api.php`
- controler: `platform/app/Http/Controllers/Api/CrmSummaryController.php`
- administrare: `platform/app/Http/Controllers/Admin/Crm/IntegrationController.php`
- teste: `platform/tests/Feature/CrmTest.php` (`test_api_stub_is_off_by_default_and_requires_the_token`)
