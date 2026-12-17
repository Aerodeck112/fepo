<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\Crm\CrmActivity;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use App\Models\Crm\CrmTask;
use Illuminate\Http\Request;

class DashboardController extends CrmController
{
    public function index(Request $request)
    {
        $u = $request->user();
        $counts = CrmOpportunity::query()->visibleTo($u)->selectRaw('stage, count(*) as n')->groupBy('stage')->pluck('n', 'stage');
        $activity = CrmActivity::with(['user', 'subject'])->orderByDesc('happened_at')->orderByDesc('id');
        if ($u->companyIds() !== null) {
            $activity->where('user_id', $u->id); // utilizator limitat la anumite companii: doar activitatea proprie
        }

        return view('admin.crm.dashboard', [
            'counts' => $counts,
            'openTotal' => CrmOpportunity::query()->visibleTo($u)->open()->count(),
            'newLeads' => CrmLead::query()->visibleTo($u)->where('status', 'nou')->with(['company', 'contact'])->latest()->limit(8)->get(),
            'newLeadsCount' => CrmLead::query()->visibleTo($u)->where('status', 'nou')->count(),
            'leadsWeek' => CrmLead::query()->visibleTo($u)->where('created_at', '>=', now()->subDays(7))->count(),
            'myTasks' => CrmTask::open()->where('assignee_id', $u->id)->where(fn ($q) => $q->whereNull('due_at')->orWhere('due_at', '<=', now()->addDays(7)->endOfDay()))
                ->with('subject')->orderByRaw('due_at is null')->orderBy('due_at')->limit(12)->get(),
            'overdueTasks' => CrmTask::open()->where('due_at', '<', now())->with(['assignee', 'subject'])->orderBy('due_at')->limit(10)->get(),
            'overdueOpps' => CrmOpportunity::query()->visibleTo($u)->open()->whereDate('due_date', '<', today())->with(['company', 'assignee'])->orderBy('due_date')->limit(10)->get(),
            'unassigned' => CrmOpportunity::query()->visibleTo($u)->open()->whereNull('assignee_id')->count(),
            'activeProjects' => CrmProject::whereIn('status', CrmProject::ACTIVE)->count(),
            'activity' => $activity->limit(15)->get(),
        ]);
    }
}
