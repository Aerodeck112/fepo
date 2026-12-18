<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Support\LabContent;
use App\Support\Locales;
use Illuminate\Http\Request;

/**
 * Administrare FEPO Engineering Lab: pornit/oprit, animația 3D din prima pagină și textele laboratorului
 * pentru limba implicită. Textele se păstrează ca diferențe față de database/content/lab.php.
 */
class LabController extends Controller
{
    public function edit()
    {
        $loc = Locales::default();

        return view('admin.lab.edit', [
            'lab' => LabContent::for($loc),
            'defaults' => LabContent::defaults($loc),
            'hasOverride' => LabContent::override($loc) !== [],
            'limits' => LabContent::LIMITS,
            'enabled' => (bool) setting('lab.enabled', true),
            'heroAnimation' => (bool) setting('hero.animation_enabled', true),
        ]);
    }

    public function update(Request $request)
    {
        $l = LabContent::LIMITS;
        // Limitele se verifică pe textul trimis; etichetele HTML sunt eliminate la salvare.
        $data = $request->validate([
            'title' => 'nullable|string|max:'.$l['title'],
            'lead' => 'nullable|string|max:'.$l['lead'],
            'notice' => 'nullable|string|max:'.$l['notice'],
            'components' => 'nullable|array|max:40',
            'components.*' => 'array',
            'components.*.title' => 'nullable|string|max:'.$l['component.title'],
            'components.*.summary' => 'nullable|string|max:'.$l['component.summary'],
            'components.*.body' => 'nullable|string|max:'.$l['component.body'],
            'phases' => 'nullable|array|max:20',
            'phases.*' => 'array',
            'phases.*.title' => 'nullable|string|max:'.$l['phase.title'],
            'phases.*.text' => 'nullable|string|max:'.$l['phase.text'],
            'glossary' => 'nullable|array|max:'.$l['glossary.max'],
            'glossary.*' => 'array',
            'glossary.*.term' => 'nullable|string|max:'.$l['glossary.term'],
            'glossary.*.text' => 'nullable|string|max:'.$l['glossary.text'],
        ], [], [
            'title' => 'titlul paginii', 'lead' => 'introducerea', 'notice' => 'avizul „model demonstrativ”',
            'components.*.title' => 'denumirea componentei', 'components.*.summary' => 'rezumatul componentei', 'components.*.body' => 'descrierea componentei',
            'phases.*.title' => 'titlul fazei', 'phases.*.text' => 'textul fazei',
            'glossary' => 'glosarul', 'glossary.*.term' => 'termenul', 'glossary.*.text' => 'definiția',
        ]);

        $loc = Locales::default();
        $changed = [];
        foreach (['lab.enabled' => 'enabled', 'hero.animation_enabled' => 'hero_animation'] as $key => $input) {
            $value = $request->boolean($input);
            if ((bool) setting($key, true) !== $value) {
                Setting::put($key, $value);
                $changed[] = $key;
            }
        }
        $override = LabContent::diff($loc, $data);
        if ($override !== LabContent::override($loc)) {
            $override === [] ? Setting::forget(LabContent::settingKey($loc)) : Setting::put(LabContent::settingKey($loc), $override);
            $changed[] = LabContent::settingKey($loc);
        }
        if ($changed) {
            AuditLog::record('lab.actualizare', null, ['chei' => $changed, 'sectiuni_modificate' => array_keys($override)]);
        }

        return redirect()->route('admin.lab.edit')->with('status', $changed ? 'Modificările au fost salvate.' : 'Nicio modificare.');
    }

    public function reset()
    {
        $key = LabContent::settingKey(Locales::default());
        $had = LabContent::override(Locales::default()) !== [];
        Setting::forget($key);
        if ($had) {
            AuditLog::record('lab.resetare', null, ['chei' => [$key]]);
        }

        return redirect()->route('admin.lab.edit')->with('status', $had ? 'Textele inițiale au fost restabilite.' : 'Textele erau deja cele inițiale.');
    }
}
