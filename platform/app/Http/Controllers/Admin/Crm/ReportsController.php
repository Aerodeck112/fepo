<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Services\Crm\Reports;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportsController extends CrmController
{
    private function period(Request $request): array
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from'], ['to.after_or_equal' => 'Sfârșitul perioadei nu poate fi înaintea începutului.']);
        $to = $request->query('to') ? Carbon::parse($request->query('to')) : today();
        $from = $request->query('from') ? Carbon::parse($request->query('from')) : $to->copy()->subMonthsNoOverflow(11)->startOfMonth();

        return [$from, $to];
    }

    public function index(Request $request, Reports $reports)
    {
        [$from, $to] = $this->period($request);

        return view('admin.crm.reports', ['r' => $reports->build($from, $to, $request->user())]);
    }

    public function export(Request $request, Reports $reports)
    {
        [$from, $to] = $this->period($request);
        $rows = $reports->rows($reports->build($from, $to, $request->user()));
        AuditLog::record('crm.raport.export', null, ['de_la' => $from->toDateString(), 'pana_la' => $to->toDateString()]);
        $esc = function ($v) {
            $v = (string) $v;
            // Neutralizează formulele din foi de calcul (CSV injection).
            if ($v !== '' && in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                $v = "'".$v;
            }

            return '"'.str_replace('"', '""', $v).'"';
        };

        return response()->streamDownload(function () use ($rows, $esc) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF".implode(';', array_map($esc, ['Secțiune', 'Indicator', 'Valoare']))."\n");
            foreach ($rows as $row) {
                fwrite($out, implode(';', array_map($esc, $row))."\n");
            }
            fclose($out);
        }, 'raport-crm-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
