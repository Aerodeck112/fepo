<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Services\Crm\Duplicates;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DuplicatesController extends CrmController
{
    public function index(Duplicates $duplicates)
    {
        return view('admin.crm.duplicates', ['companies' => $duplicates->companies(), 'contacts' => $duplicates->contacts()]);
    }

    /** Unificarea este ireversibilă: cere bifa de confirmare și este trecută în jurnalul de audit. */
    public function merge(Request $request, Duplicates $duplicates)
    {
        $d = $request->validate([
            'type' => ['required', Rule::in(['company', 'contact'])],
            'keep_id' => 'required|integer',
            'drop_id' => 'required|integer|different:keep_id',
            'confirm' => 'accepted',
        ], ['confirm.accepted' => 'Bifați confirmarea: unificarea nu poate fi anulată.', 'drop_id.different' => 'Alegeți două înregistrări diferite.']);
        if ($d['type'] === 'company') {
            $keep = $duplicates->mergeCompanies(CrmCompany::findOrFail($d['keep_id']), CrmCompany::findOrFail($d['drop_id']), $request->user());

            return redirect()->route('admin.crm.companies.show', $keep)->with('status', 'Companiile au fost unificate.');
        }
        $keep = $duplicates->mergeContacts(CrmContact::findOrFail($d['keep_id']), CrmContact::findOrFail($d['drop_id']), $request->user());

        return redirect()->route('admin.crm.contacts.show', $keep)->with('status', 'Contactele au fost unificate.');
    }
}
