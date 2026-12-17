<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\RateCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Tarifele versionate. Vânzările pregătesc o versiune; administratorul o aprobă.
 * O versiune aprobată nu se mai editează: corecturile înseamnă o versiune nouă.
 */
class RateCardsController extends Controller
{
    public const HOURLY = [
        'presa' => 'Presă (ștanțare)', 'cnc' => 'Prelucrare CNC', 'edm' => 'Electroeroziune',
        'proiectare' => 'Proiectare ștanță', 'sculerie' => 'Execuție ștanță (matrițerie)', 'control' => 'Control calitate',
    ];

    public function index()
    {
        return view('admin.rates.index', ['items' => RateCard::with('approver')->orderByDesc('version')->get()]);
    }

    public function store(Request $request)
    {
        $card = DB::transaction(function () use ($request) {
            $base = RateCard::orderByDesc('version')->lockForUpdate()->first();
            $card = RateCard::create([
                'version' => ($base->version ?? 0) + 1,
                'name' => 'Tarife '.now()->format('Y-m-d'),
                'currency' => $base->currency ?? 'EUR',
                'rates' => $base->rates ?? RateCard::blankRates(),
                'status' => 'ciorna',
                'created_by' => $request->user()->id,
            ]);
            AuditLog::record('tarife.creata', $card, ['versiune' => $card->version, 'din' => $base?->version]);

            return $card;
        });

        return redirect()->route('admin.rates.edit', $card)->with('status', 'Versiunea '.$card->version.' a fost creată'.($card->version > 1 ? ' din versiunea anterioară' : '').'.');
    }

    public function edit(RateCard $card)
    {
        return view('admin.rates.edit', ['c' => $card, 'hourly' => self::HOURLY]);
    }

    public function update(Request $request, RateCard $card)
    {
        abort_unless($card->isEditable(), 403, 'Versiunea aprobată nu se mai modifică.');
        $num = ['required', 'numeric', 'min:0', 'max:1000000'];
        $d = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'hourly' => ['required', 'array'], 'hourly.*' => $num,
            'zinc_per_kg' => $num, 'zinc_min_lot' => $num,
            'margin_percent' => ['required', 'numeric', 'min:0', 'max:300'],
            'tool_margin_percent' => ['required', 'numeric', 'min:0', 'max:300'],
            'materials' => ['required', 'string', 'max:6000'],
            'transport' => ['required', 'string', 'max:3000'],
            'fx' => ['nullable', 'string', 'max:1000'],
        ]);
        $rates = [
            'materials' => $this->materials($d['materials']),
            'hourly' => array_map('floatval', array_intersect_key($d['hourly'], self::HOURLY)),
            'zinc' => ['per_kg' => (float) $d['zinc_per_kg'], 'min_lot' => (float) $d['zinc_min_lot']],
            'transport_per_kg' => $this->pairs($d['transport'], 'transport', '/^(default|[A-Z]{2})$/'),
            'margin_percent' => (float) $d['margin_percent'],
            'tool_margin_percent' => (float) $d['tool_margin_percent'],
            'fx' => $this->pairs((string) ($d['fx'] ?? ''), 'fx', '/^[A-Z]{3}$/'),
        ];
        $card->update(['name' => $d['name'], 'notes' => $d['notes'] ?? null, 'rates' => $rates]);
        AuditLog::record('tarife.modificata', $card, ['versiune' => $card->version]);

        return back()->with('status', 'Versiunea '.$card->version.' a fost salvată (ciornă).');
    }

    /** „cheie | etichetă | densitate kg/dm³ | preț EUR/kg” pe fiecare rând. */
    private function materials(string $text): array
    {
        $out = [];
        foreach (preg_split('/\R/', trim($text)) as $i => $line) {
            if (trim($line) === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            if (count($p) !== 4 || ! preg_match('/^[a-z0-9_]{2,40}$/', $p[0]) || ! is_numeric(str_replace(',', '.', $p[2])) || ! is_numeric(str_replace(',', '.', $p[3]))) {
                throw ValidationException::withMessages(['materials' => 'Rândul '.($i + 1).' din materiale nu are forma „cheie | etichetă | densitate | preț/kg”.']);
            }
            $out[$p[0]] = ['label' => mb_substr($p[1], 0, 120), 'density' => (float) str_replace(',', '.', $p[2]), 'price_kg' => (float) str_replace(',', '.', $p[3])];
        }
        if (! $out) {
            throw ValidationException::withMessages(['materials' => 'Adăugați cel puțin un material.']);
        }

        return $out;
    }

    /** „COD = valoare” pe fiecare rând. */
    private function pairs(string $text, string $field, string $keyPattern): array
    {
        $out = [];
        foreach (preg_split('/\R/', trim($text)) as $i => $line) {
            if (trim($line) === '') {
                continue;
            }
            [$k, $v] = array_map('trim', explode('=', $line, 2) + [1 => '']);
            $k = $k === 'default' ? $k : strtoupper($k);
            $v = str_replace(',', '.', $v);
            if (! preg_match($keyPattern, $k) || ! is_numeric($v) || (float) $v < 0) {
                throw ValidationException::withMessages([$field => 'Rândul '.($i + 1).' nu are forma „COD = valoare”.']);
            }
            $out[$k] = (float) $v;
        }

        return $out;
    }

    public function approve(Request $request, RateCard $card)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Tarifele le aprobă administratorul.');
        abort_unless($card->isEditable(), 422);
        $zero = collect($card->rates['materials'] ?? [])->filter(fn ($m) => ($m['price_kg'] ?? 0) <= 0)->keys();
        if ($zero->isNotEmpty() || collect($card->rates['hourly'] ?? [])->contains(fn ($v) => $v <= 0)) {
            return back()->withErrors(['card' => 'Toate prețurile materialelor și tarifele orare trebuie să fie mai mari decât zero înainte de aprobare'.($zero->isNotEmpty() ? ' (fără preț: '.$zero->implode(', ').')' : '').'.']);
        }
        $card->update(['status' => 'aprobat', 'approved_by' => $request->user()->id, 'approved_at' => now()]);
        AuditLog::record('tarife.aprobata', $card, ['versiune' => $card->version]);

        return back()->with('status', 'Versiunea '.$card->version.' este aprobată și se folosește pentru ofertele noi.');
    }

    public function retire(Request $request, RateCard $card)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $card->update(['status' => 'retras']);
        AuditLog::record('tarife.retrasa', $card, ['versiune' => $card->version]);

        return back()->with('status', 'Versiunea '.$card->version.' a fost retrasă; ofertele deja trimise rămân neschimbate.');
    }
}
