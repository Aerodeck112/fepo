<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Services\Crm\Normalize;
use Illuminate\Http\Request;

class ContactsController extends CrmController
{
    public function index(Request $request)
    {
        $q = CrmContact::query()->with('company')->orderBy('name');
        if ($term = trim((string) $request->query('q'))) {
            $like = $this->like($term);
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like)
                ->orWhereHas('company', fn ($c) => $c->where('name', 'like', $like)));
        }

        return view('admin.crm.contacts.index', ['items' => $q->paginate(30)->withQueryString()]);
    }

    public function create(Request $request)
    {
        return view('admin.crm.contacts.form', ['contact' => new CrmContact(['company_id' => $request->integer('company') ?: null]), 'companies' => CrmCompany::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request)
    {
        $contact = CrmContact::create($this->data($request));
        AuditLog::record('crm.contact.creat', $contact);

        return redirect()->route('admin.crm.contacts.show', $contact)->with('status', 'Contactul a fost adăugat.');
    }

    public function show(Request $request, CrmContact $contact)
    {
        $u = $request->user();

        return view('admin.crm.contacts.show', [
            'contact' => $contact->load(['company', 'activities.user', 'tasks.assignee', 'attachments.uploader']),
            'leads' => $contact->leads()->visibleTo($u)->limit(50)->get(),
            'opportunities' => $contact->opportunities()->visibleTo($u)->with('assignee')->limit(50)->get(),
            'users' => $this->staff(),
        ]);
    }

    public function edit(CrmContact $contact)
    {
        return view('admin.crm.contacts.form', ['contact' => $contact, 'companies' => CrmCompany::orderBy('name')->get(['id', 'name'])]);
    }

    public function update(Request $request, CrmContact $contact)
    {
        $contact->update($this->data($request));
        AuditLog::record('crm.contact.modificat', $contact, ['campuri' => array_keys($contact->getChanges())]);

        return redirect()->route('admin.crm.contacts.show', $contact)->with('status', 'Contactul a fost actualizat.');
    }

    public function destroy(CrmContact $contact)
    {
        foreach ($contact->attachments as $a) {
            @unlink($a->absolutePath());
            $a->delete();
        }
        $contact->activities()->delete();
        $contact->tasks()->delete();
        AuditLog::record('crm.contact.sters', $contact);
        $contact->delete();

        return redirect()->route('admin.crm.contacts.index')->with('status', 'Contactul a fost șters.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'company_id' => 'nullable|integer|exists:crm_companies,id',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:120',
            'email' => 'nullable|email:rfc|max:190',
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'notes' => 'nullable|string|max:10000',
        ], ['phone.regex' => 'Numărul de telefon poate conține doar cifre, spații și + ( ) - . /']);
        $d['normalized_email'] = Normalize::email($d['email'] ?? null);
        $d['normalized_phone'] = Normalize::phone($d['phone'] ?? null);

        return $d;
    }
}
