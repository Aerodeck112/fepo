<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CampaignMessage;
use App\Models\ProspectEvent;
use App\Models\Suppression;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class OptOutController extends Controller
{
    public function show(Request $request, CampaignMessage $message)
    {
        app()->setLocale($message->language);

        return response()->view('optout', [
            'email' => $message->contact->email,
            'action' => URL::signedRoute('outreach.optout.store', ['message' => $message->id]),
            'done' => (bool) Suppression::where('email', strtolower((string) $message->contact->email))->exists(),
        ])->header('X-Robots-Tag', 'noindex');
    }

    public function store(Request $request, CampaignMessage $message)
    {
        app()->setLocale($message->language);
        $email = strtolower((string) $message->contact->email);
        if ($email !== '' && ! Suppression::where('email', $email)->exists()) {
            Suppression::create(['email' => $email, 'reason' => 'dezabonare', 'note' => 'Link din mesajul #'.$message->id]);
            // Orice mesaj programat către această adresă iese din coadă imediat.
            CampaignMessage::whereIn('status', ['ciorna', 'aprobat', 'programat'])->whereHas('contact', fn ($q) => $q->where('email', $email))
                ->update(['status' => 'exclus', 'processed_at' => now(), 'result' => 'destinatarul s-a dezabonat']);
            ProspectEvent::create(['prospect_id' => $message->prospect_id, 'type' => 'dezabonare', 'body' => 'Adresa '.$email.' s-a dezabonat.']);
            AuditLog::record('campanie.dezabonare', $message, ['email' => $email]);
        }

        return response()->view('optout', ['email' => $email, 'action' => null, 'done' => true])->header('X-Robots-Tag', 'noindex');
    }
}
