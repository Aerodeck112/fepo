<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmCompany;
use App\Services\Crm\Normalize;
use Illuminate\Http\Request;

class CompaniesController extends CrmController
{
    public function index(Request $request)
    {
        $q = CrmCompany::query()->with('owner')->withCount(['contacts', 'opportunities'])->orderBy('name');
        if ($term = trim((string) $request->query('q'))) {
            $like = $this->like($term);
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('vat', 'like', $like)->orWhere('domain', 'like', $like)->orWhere('city', 'like', $like));
        }
        if ($c = Normalize::country($request->query('country'))) {
            $q->where('country', $c);
        }

        return view('admin.crm.companies.index', ['items' => $q->paginate(30)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.crm.companies.form', ['company' => new CrmCompany, 'users' => $this->staff()]);
    }

    public function store(Request $request)
    {
        $company = CrmCompany::create($this->data($request));
        AuditLog::record('crm.companie.creata', $company, ['denumire' => $company->name]);

        return redirect()->route('admin.crm.companies.show', $company)->with('status', 'Compania a fost adăugată.');
    }

    public function show(Request $request, CrmCompany $company)
    {
        $u = $request->user();

        return view('admin.crm.companies.show', [
            'company' => $company->load(['owner', 'contacts', 'projects', 'activities.user', 'tasks.assignee', 'attachments.uploader']),
            'leads' => $company->leads()->visibleTo($u)->with('contact')->limit(50)->get(),
            'opportunities' => $company->opportunities()->visibleTo($u)->with('assignee')->limit(50)->get(),
            'users' => $this->staff(),
        ]);
    }

    public function edit(CrmCompany $company)
    {
        return view('admin.crm.companies.form', ['company' => $company, 'users' => $this->staff()]);
    }

    public function update(Request $request, CrmCompany $company)
    {
        $company->update($this->data($request));
        AuditLog::record('crm.companie.modificata', $company, ['campuri' => array_keys($company->getChanges())]);

        return redirect()->route('admin.crm.companies.show', $company)->with('status', 'Compania a fost actualizată.');
    }

    public function destroy(CrmCompany $company)
    {
        foreach ($company->attachments as $a) {
            @unlink($a->absolutePath());
            $a->delete();
        }
        $company->activities()->delete();
        $company->tasks()->delete();
        AuditLog::record('crm.companie.stearsa', $company, ['denumire' => $company->name]);
        $company->delete();

        return redirect()->route('admin.crm.companies.index')->with('status', 'Compania a fost ștearsă. Contactele și oportunitățile ei au rămas, fără companie.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:255',
            'vat' => 'nullable|string|max:30',
            'country' => 'nullable|alpha|size:2',
            'city' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:190',
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'notes' => 'nullable|string|max:10000',
            'owner_id' => $this->staffRule(),
        ], ['phone.regex' => 'Numărul de telefon poate conține doar cifre, spații și + ( ) - . /']);
        $d['normalized_name'] = Normalize::name($d['name']);
        $d['vat'] = Normalize::vat($d['vat'] ?? null);
        $d['country'] = Normalize::country($d['country'] ?? null);
        $d['domain'] = Normalize::domain($d['website'] ?? null);

        return $d;
    }
}
