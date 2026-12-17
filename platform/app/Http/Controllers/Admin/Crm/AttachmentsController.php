<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmAttachment;
use App\Services\UploadInspector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Atașamente private: stocate în storage/app/private/crm, descărcate numai prin acest controler. */
class AttachmentsController extends CrmController
{
    public function store(Request $request, UploadInspector $inspector)
    {
        $subject = $this->subject($request);
        $maxKb = (int) config('fepo.uploads.quote_max_kb');
        $request->validate(['file' => ['required', 'file', 'max:'.$maxKb]], [
            'file.required' => 'Alegeți un fișier.', 'file.max' => 'Fișierul poate avea cel mult '.round($maxKb / 1024).' MB.',
        ]);
        $file = $request->file('file');
        if ($problem = $inspector->problem($file, config('fepo.uploads.quote_extensions'))) {
            return back()->withErrors(['file' => $problem]);
        }
        $dir = 'crm/'.$subject->crmKey().'/'.$subject->getKey();
        $abs = storage_path('app/private/'.$dir);
        if (! is_dir($abs) && ! mkdir($abs, 0700, true) && ! is_dir($abs)) {
            return back()->withErrors(['file' => 'Directorul pentru fișiere nu poate fi creat.']);
        }
        $name = Str::random(40).'.'.strtolower($file->getClientOriginalExtension());
        $mime = $inspector->detectedMime($file->getRealPath());
        $orig = $inspector->name($file);
        $file->move($abs, $name);
        $a = CrmAttachment::create([
            'subject_type' => $subject->getMorphClass(), 'subject_id' => $subject->getKey(), 'path' => $dir.'/'.$name, 'original_name' => $orig,
            'mime' => $mime, 'size' => filesize($abs.'/'.$name), 'sha256' => hash_file('sha256', $abs.'/'.$name), 'uploaded_by' => $request->user()->id,
        ]);
        AuditLog::record('crm.atasament.incarcat', $a, ['fisier' => $orig, 'subiect' => $subject->crmKey().'#'.$subject->getKey()]);

        return back()->with('status', 'Fișierul a fost atașat.');
    }

    public function download(Request $request, CrmAttachment $attachment)
    {
        if ($attachment->subject) {
            $this->authorizeRecord($request, $attachment->subject);
        }
        $path = $attachment->absolutePath();
        abort_unless(is_file($path), 404);
        AuditLog::record('crm.atasament.descarcat', $attachment, ['fisier' => $attachment->original_name]);
        $inline = $request->boolean('view') && in_array($attachment->mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true);

        return response()->file($path, [
            'Content-Type' => $inline ? $attachment->mime : 'application/octet-stream',
            'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.addcslashes($attachment->original_name, '"\\').'"',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox",
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(Request $request, CrmAttachment $attachment)
    {
        if ($attachment->subject) {
            $this->authorizeRecord($request, $attachment->subject);
        }
        @unlink($attachment->absolutePath());
        AuditLog::record('crm.atasament.sters', $attachment, ['fisier' => $attachment->original_name]);
        $attachment->delete();

        return back()->with('status', 'Fișierul a fost șters.');
    }
}
