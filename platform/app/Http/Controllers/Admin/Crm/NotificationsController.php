<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\Crm\CrmNotification;
use Illuminate\Http\Request;

class NotificationsController extends CrmController
{
    public function index(Request $request)
    {
        return view('admin.crm.notifications', ['items' => CrmNotification::where('user_id', $request->user()->id)->latest()->paginate(40)]);
    }

    /** Marchează notificarea ca citită și deschide înregistrarea la care se referă. */
    public function read(Request $request, CrmNotification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 404);
        $notification->update(['read_at' => $notification->read_at ?? now()]);
        $url = (string) $notification->url;

        return $url !== '' && str_starts_with($url, '/') && ! str_starts_with($url, '//') ? redirect($url) : back();
    }

    public function readAll(Request $request)
    {
        CrmNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('status', 'Toate notificările au fost marcate ca citite.');
    }
}
