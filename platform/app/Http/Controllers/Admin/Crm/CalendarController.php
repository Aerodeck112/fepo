<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmTask;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends CrmController
{
    public const MONTHS = [1 => 'ianuarie', 'februarie', 'martie', 'aprilie', 'mai', 'iunie', 'iulie', 'august', 'septembrie', 'octombrie', 'noiembrie', 'decembrie'];

    public function index(Request $request)
    {
        $m = (string) $request->query('luna');
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m) ? Carbon::createFromFormat('Y-m-d', $m.'-01')->startOfDay() : today()->startOfMonth();
        $start = $month->copy()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        $scope = $request->query('scope', 'mine') === 'all' ? 'all' : 'mine';
        $u = $request->user();

        $events = [];
        $tasks = CrmTask::query()->whereBetween('due_at', [$start, $end])->when($scope === 'mine', fn ($q) => $q->where('assignee_id', $u->id))->with('subject')->orderBy('due_at')->get();
        foreach ($tasks as $t) {
            $events[$t->due_at->format('Y-m-d')][] = ['kind' => 'task', 'title' => $t->title, 'time' => $t->due_at->format('H:i') === '00:00' ? null : $t->due_at->format('H:i'),
                'url' => $t->subject?->crmUrl() ?? route('admin.crm.tasks.index', ['scope' => 'all', 'state' => 'all']), 'done' => $t->done_at !== null, 'late' => $t->isOverdue()];
        }
        $opps = CrmOpportunity::query()->visibleTo($u)->open()->whereBetween('due_date', [$start->toDateString(), $end->toDateString()])
            ->when($scope === 'mine', fn ($q) => $q->where('assignee_id', $u->id))->orderBy('due_date')->get();
        foreach ($opps as $o) {
            $events[$o->due_date->format('Y-m-d')][] = ['kind' => 'opp', 'title' => $o->title, 'time' => null, 'url' => $o->crmUrl(), 'done' => false, 'late' => $o->isOverdue()];
        }
        $weeks = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $weeks[intdiv((int) $start->diffInDays($d), 7)][] = $d->copy();
        }

        return view('admin.crm.calendar', [
            'month' => $month, 'weeks' => $weeks, 'events' => $events, 'scope' => $scope,
            'title' => self::MONTHS[$month->month].' '.$month->year,
            'prev' => $month->copy()->subMonth()->format('Y-m'), 'next' => $month->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
