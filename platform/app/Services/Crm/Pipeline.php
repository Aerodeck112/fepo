<?php

namespace App\Services\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Regulile pipeline-ului: schimbarea etapei, istoricul, primul răspuns, proiectul la „În execuție”, alocarea. */
class Pipeline
{
    /**
     * Mută oportunitatea în altă etapă. Întoarce false dacă etapa nu s-a schimbat.
     * Nu modifică nicio valoare comercială: acestea sunt completate doar de personal.
     */
    public function move(CrmOpportunity $o, string $stage, ?User $by = null, ?string $lostReason = null): bool
    {
        abort_unless(isset(CrmOpportunity::STAGES[$stage]), 422);
        if ($o->stage === $stage) {
            return false;
        }
        $from = $o->stage;
        DB::transaction(function () use ($o, $stage, $from, $by, $lostReason) {
            $o->stage = $stage;
            $o->stage_changed_at = now();
            // Primul răspuns: prima ieșire din „Cerere nouă” (dacă nu a fost deja consemnat un apel / email / întâlnire).
            if ($from === CrmOpportunity::FIRST_STAGE && $o->first_response_at === null) {
                $o->first_response_at = now();
            }
            $o->closed_at = in_array($stage, CrmOpportunity::CLOSED, true) ? now() : null;
            $o->lost_reason = $stage === 'pierdut' ? (trim((string) $lostReason) !== '' ? mb_substr(trim($lostReason), 0, 255) : $o->lost_reason) : null;
            $o->sort = (int) CrmOpportunity::where('stage', $stage)->max('sort') + 1;
            $o->save();
            $o->log('schimbare_etapa', CrmOpportunity::STAGES[$from].' → '.CrmOpportunity::STAGES[$stage].($stage === 'pierdut' && $o->lost_reason ? ' (motiv: '.$o->lost_reason.')' : ''),
                ['from' => $from, 'to' => $stage], $by?->id);
            if ($stage === 'in_executie') {
                $this->ensureProject($o, $by);
            }
        });
        AuditLog::record('crm.oportunitate.etapa', $o, ['din' => $from, 'in' => $stage], $by?->id);
        if ($o->assignee_id && $o->assignee_id !== $by?->id) {
            CrmNotification::notify($o->assignee_id, 'etapa', 'Etapă schimbată: '.$o->title.' – '.CrmOpportunity::STAGES[$stage], $o->crmUrl());
        }

        return true;
    }

    /** La „În execuție” oportunitatea primește un proiect (o singură dată). */
    public function ensureProject(CrmOpportunity $o, ?User $by = null): CrmProject
    {
        if ($p = $o->projects()->first()) {
            return $p;
        }
        $p = CrmProject::create([
            'opportunity_id' => $o->id, 'company_id' => $o->company_id, 'title' => $o->title,
            'status' => 'activ', 'start_date' => today(),
        ]);
        $p->log('sistem', 'Proiect creat din oportunitatea „'.$o->title.'”.', ['opportunity_id' => $o->id], $by?->id);
        $o->log('sistem', 'A fost creat proiectul #'.$p->id.'.', ['project_id' => $p->id], $by?->id);
        AuditLog::record('crm.proiect.creat', $p, ['oportunitate' => $o->id], $by?->id);

        return $p;
    }

    public function assign(CrmOpportunity $o, ?int $userId, ?User $by = null): void
    {
        if ((int) $o->assignee_id === (int) $userId) {
            return;
        }
        $o->update(['assignee_id' => $userId ?: null]);
        $name = $userId ? User::find($userId)?->name : null;
        $o->log('sistem', 'Responsabil: '.($name ?? 'nimeni').'.', [], $by?->id);
        AuditLog::record('crm.oportunitate.alocata', $o, ['responsabil' => $userId], $by?->id);
        if ($userId && $userId !== $by?->id) {
            CrmNotification::notify($userId, 'alocare', 'Vi s-a alocat oportunitatea: '.$o->title, $o->crmUrl());
        }
    }

    /** O activitate de comunicare (apel, email, întâlnire) contează ca prim răspuns. */
    public function touched(CrmOpportunity $o, string $activityType): void
    {
        if ($o->first_response_at === null && in_array($activityType, CrmActivity::CONTACT, true)) {
            $o->update(['first_response_at' => now()]);
        }
    }
}
