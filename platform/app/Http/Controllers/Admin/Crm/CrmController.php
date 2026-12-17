<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Http\Controllers\Controller;
use App\Models\Crm\Concerns;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmOpportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Ajutoare comune controlerelor CRM. */
abstract class CrmController extends Controller
{
    /** Utilizatorii cărora li se pot aloca oportunități și sarcini. */
    protected function staff()
    {
        return User::where('is_active', true)->whereIn('role', ['admin', 'sales', 'engineer'])->orderBy('name')->get();
    }

    protected function staffRule(): array
    {
        return ['nullable', 'integer', Rule::exists('users', 'id')->where('is_active', true)];
    }

    /** Lead-urile și oportunitățile urmează aceeași vizibilitate între companiile grupului ca cererile de ofertă. */
    protected function authorizeRecord(Request $request, Model $record): void
    {
        if ($record instanceof CrmLead || $record instanceof CrmOpportunity) {
            abort_unless($record->newQuery()->whereKey($record->getKey())->visibleTo($request->user())->exists(), 404);
        }
    }

    /** Subiectul polimorfic trimis de formular (subject_type + subject_id). */
    protected function subject(Request $request, bool $required = true): ?Model
    {
        $d = $request->validate([
            'subject_type' => [$required ? 'required' : 'nullable', Rule::in(array_keys(Concerns::SUBJECTS))],
            'subject_id' => [$required ? 'required' : 'nullable', 'required_with:subject_type', 'integer'],
        ]);
        if (empty($d['subject_type'])) {
            return null;
        }
        $subject = Concerns::find($d['subject_type'], $d['subject_id']);
        abort_unless($subject, 404);
        $this->authorizeRecord($request, $subject);

        return $subject;
    }

    protected function like(string $term): string
    {
        return '%'.addcslashes($term, '%_\\').'%';
    }
}
