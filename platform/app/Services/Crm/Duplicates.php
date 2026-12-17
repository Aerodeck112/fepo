<?php

namespace App\Services\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\CrmAttachment;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use App\Models\Crm\CrmTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** Duplicate probabile (doar semnalate – unificarea o decide un om) și unificarea a două înregistrări. */
class Duplicates
{
    private const COMPANY_KEYS = ['vat' => 'Același CUI / cod TVA', 'domain' => 'Același domeniu web', 'normalized_name' => 'Aceeași denumire'];

    private const CONTACT_KEYS = ['normalized_email' => 'Același email', 'normalized_phone' => 'Același telefon'];

    /** @return array<int, array{reason: string, value: string, items: \Illuminate\Support\Collection}> */
    public function companies(): array
    {
        return $this->groups(CrmCompany::class, self::COMPANY_KEYS, fn ($q) => $q->withCount(['contacts', 'opportunities']));
    }

    public function contacts(): array
    {
        return $this->groups(CrmContact::class, self::CONTACT_KEYS, fn ($q) => $q->with('company'));
    }

    private function groups(string $model, array $keys, \Closure $with): array
    {
        $out = [];
        $seen = [];
        foreach ($keys as $col => $reason) {
            $values = $model::query()->whereNotNull($col)->where($col, '!=', '')->groupBy($col)->havingRaw('count(*) > 1')->limit(200)->pluck($col);
            foreach ($values as $value) {
                $items = $with($model::query()->where($col, $value))->orderBy('id')->get();
                // Două companii cu CUI-uri diferite nu sunt duplicate doar pentru că au același domeniu sau nume.
                if ($model === CrmCompany::class && $col !== 'vat' && $items->pluck('vat')->filter()->unique()->count() === $items->count()) {
                    continue;
                }
                $sig = $items->pluck('id')->implode('-');
                if (isset($seen[$sig])) {
                    continue;
                }
                $seen[$sig] = true;
                $out[] = ['reason' => $reason, 'value' => (string) $value, 'items' => $items];
            }
        }

        return $out;
    }

    public function mergeCompanies(CrmCompany $keep, CrmCompany $drop, ?User $by = null): CrmCompany
    {
        abort_if($keep->id === $drop->id, 422);
        $moved = DB::transaction(function () use ($keep, $drop, $by) {
            $moved = [
                'contacte' => CrmContact::where('company_id', $drop->id)->update(['company_id' => $keep->id]),
                'lead-uri' => CrmLead::where('company_id', $drop->id)->update(['company_id' => $keep->id]),
                'oportunitati' => CrmOpportunity::where('company_id', $drop->id)->update(['company_id' => $keep->id]),
                'proiecte' => CrmProject::where('company_id', $drop->id)->update(['company_id' => $keep->id]),
            ] + $this->moveSubject('company', $drop->id, $keep->id);
            $this->fillBlanks($keep, $drop, ['vat', 'country', 'city', 'website', 'domain', 'phone', 'owner_id']);
            $keep->log('sistem', 'Unificată cu „'.$drop->name.'” (#'.$drop->id.').', ['merged_id' => $drop->id, 'moved' => $moved], $by?->id);
            $drop->delete();

            return $moved;
        });
        AuditLog::record('crm.companie.unificata', $keep, ['pastrata' => $keep->id, 'eliminata' => $drop->id, 'denumire_eliminata' => $drop->name, 'mutate' => $moved], $by?->id);

        return $keep;
    }

    public function mergeContacts(CrmContact $keep, CrmContact $drop, ?User $by = null): CrmContact
    {
        abort_if($keep->id === $drop->id, 422);
        $moved = DB::transaction(function () use ($keep, $drop, $by) {
            $moved = [
                'lead-uri' => CrmLead::where('contact_id', $drop->id)->update(['contact_id' => $keep->id]),
                'oportunitati' => CrmOpportunity::where('contact_id', $drop->id)->update(['contact_id' => $keep->id]),
            ] + $this->moveSubject('contact', $drop->id, $keep->id);
            $this->fillBlanks($keep, $drop, ['company_id', 'position', 'email', 'normalized_email', 'phone', 'normalized_phone']);
            $keep->log('sistem', 'Unificat cu „'.$drop->name.'” (#'.$drop->id.').', ['merged_id' => $drop->id, 'moved' => $moved], $by?->id);
            $drop->delete();

            return $moved;
        });
        AuditLog::record('crm.contact.unificat', $keep, ['pastrat' => $keep->id, 'eliminat' => $drop->id, 'mutate' => $moved], $by?->id);

        return $keep;
    }

    private function moveSubject(string $type, int $from, int $to): array
    {
        $out = [];
        foreach (['activitati' => CrmActivity::class, 'sarcini' => CrmTask::class, 'atasamente' => CrmAttachment::class] as $label => $class) {
            $out[$label] = $class::where('subject_type', $type)->where('subject_id', $from)->update(['subject_id' => $to]);
        }

        return $out;
    }

    /** Câmpurile goale ale înregistrării păstrate sunt completate din cea eliminată; notele se alătură. */
    private function fillBlanks(Model $keep, Model $drop, array $fields): void
    {
        foreach ($fields as $f) {
            if (blank($keep->{$f}) && filled($drop->{$f})) {
                $keep->{$f} = $drop->{$f};
            }
        }
        if (filled($drop->notes)) {
            $keep->notes = trim($keep->notes."\n\n".$drop->notes);
        }
        $keep->save();
    }
}
