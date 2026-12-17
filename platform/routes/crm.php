<?php

use App\Http\Controllers\Admin\Crm;
use Illuminate\Support\Facades\Route;

/*
 * CRM B2B. Fișierul este inclus din routes/admin.php, în grupul autentificat (auth + admin.auth, cu 2FA),
 * deci toate adresele sunt sub /admin/crm și au numele admin.crm.*.
 * Citirea cere crm.view; orice modificare cere crm.manage; rapoartele crm.reports; unificarea crm.merge.
 */
Route::prefix('crm')->name('crm.')->middleware('admin.can:crm.view')->group(function () {
    Route::get('/', [Crm\DashboardController::class, 'index'])->name('dashboard');

    // Notificări (proprii fiecărui utilizator)
    Route::get('notificari', [Crm\NotificationsController::class, 'index'])->name('notifications.index');
    Route::post('notificari/citite', [Crm\NotificationsController::class, 'readAll'])->name('notifications.read-all');
    Route::post('notificari/{notification}', [Crm\NotificationsController::class, 'read'])->name('notifications.read');

    // Citire
    Route::get('lead-uri', [Crm\LeadsController::class, 'index'])->name('leads.index');
    Route::get('companii', [Crm\CompaniesController::class, 'index'])->name('companies.index');
    Route::get('contacte', [Crm\ContactsController::class, 'index'])->name('contacts.index');
    Route::get('pipeline', [Crm\OpportunitiesController::class, 'board'])->name('opportunities.board');
    Route::get('oportunitati', [Crm\OpportunitiesController::class, 'index'])->name('opportunities.index');
    Route::get('proiecte', [Crm\ProjectsController::class, 'index'])->name('projects.index');
    Route::get('sarcini', [Crm\TasksController::class, 'index'])->name('tasks.index');
    Route::get('calendar', [Crm\CalendarController::class, 'index'])->name('calendar');

    // Modificări
    Route::middleware('admin.can:crm.manage')->group(function () {
        Route::get('lead-uri/nou', [Crm\LeadsController::class, 'create'])->name('leads.create');
        Route::post('lead-uri', [Crm\LeadsController::class, 'store'])->name('leads.store');
        Route::post('lead-uri/{lead}/stare', [Crm\LeadsController::class, 'status'])->name('leads.status');
        Route::post('lead-uri/{lead}/converteste', [Crm\LeadsController::class, 'convert'])->name('leads.convert');
        Route::delete('lead-uri/{lead}', [Crm\LeadsController::class, 'destroy'])->name('leads.destroy');

        Route::get('companii/noua', [Crm\CompaniesController::class, 'create'])->name('companies.create');
        Route::post('companii', [Crm\CompaniesController::class, 'store'])->name('companies.store');
        Route::get('companii/{company}/editare', [Crm\CompaniesController::class, 'edit'])->name('companies.edit');
        Route::put('companii/{company}', [Crm\CompaniesController::class, 'update'])->name('companies.update');
        Route::delete('companii/{company}', [Crm\CompaniesController::class, 'destroy'])->name('companies.destroy');

        Route::get('contacte/nou', [Crm\ContactsController::class, 'create'])->name('contacts.create');
        Route::post('contacte', [Crm\ContactsController::class, 'store'])->name('contacts.store');
        Route::get('contacte/{contact}/editare', [Crm\ContactsController::class, 'edit'])->name('contacts.edit');
        Route::put('contacte/{contact}', [Crm\ContactsController::class, 'update'])->name('contacts.update');
        Route::delete('contacte/{contact}', [Crm\ContactsController::class, 'destroy'])->name('contacts.destroy');

        Route::get('oportunitati/noua', [Crm\OpportunitiesController::class, 'create'])->name('opportunities.create');
        Route::post('oportunitati', [Crm\OpportunitiesController::class, 'store'])->name('opportunities.store');
        Route::put('oportunitati/{opportunity}', [Crm\OpportunitiesController::class, 'update'])->name('opportunities.update');
        Route::post('oportunitati/{opportunity}/etapa', [Crm\OpportunitiesController::class, 'stage'])->name('opportunities.stage');
        Route::delete('oportunitati/{opportunity}', [Crm\OpportunitiesController::class, 'destroy'])->name('opportunities.destroy');

        Route::post('proiecte', [Crm\ProjectsController::class, 'store'])->name('projects.store');
        Route::put('proiecte/{project}', [Crm\ProjectsController::class, 'update'])->name('projects.update');

        Route::post('sarcini', [Crm\TasksController::class, 'store'])->name('tasks.store');
        Route::post('sarcini/{task}/finalizeaza', [Crm\TasksController::class, 'complete'])->name('tasks.complete');
        Route::delete('sarcini/{task}', [Crm\TasksController::class, 'destroy'])->name('tasks.destroy');

        Route::post('activitati', [Crm\ActivitiesController::class, 'store'])->name('activities.store');

        // Atașamentele pot conține documentație confidențială: și descărcarea cere crm.manage.
        Route::post('atasamente', [Crm\AttachmentsController::class, 'store'])->name('attachments.store');
        Route::get('atasamente/{attachment}', [Crm\AttachmentsController::class, 'download'])->name('attachments.download');
        Route::delete('atasamente/{attachment}', [Crm\AttachmentsController::class, 'destroy'])->name('attachments.destroy');
    });

    // Detalii (după rutele „…/nou”, ca acestea să nu fie luate drept identificatori)
    Route::get('lead-uri/{lead}', [Crm\LeadsController::class, 'show'])->whereNumber('lead')->name('leads.show');
    Route::get('companii/{company}', [Crm\CompaniesController::class, 'show'])->whereNumber('company')->name('companies.show');
    Route::get('contacte/{contact}', [Crm\ContactsController::class, 'show'])->whereNumber('contact')->name('contacts.show');
    Route::get('oportunitati/{opportunity}', [Crm\OpportunitiesController::class, 'show'])->whereNumber('opportunity')->name('opportunities.show');
    Route::get('proiecte/{project}', [Crm\ProjectsController::class, 'show'])->whereNumber('project')->name('projects.show');

    Route::middleware('admin.can:crm.reports')->group(function () {
        Route::get('rapoarte', [Crm\ReportsController::class, 'index'])->name('reports.index');
        Route::get('rapoarte/export', [Crm\ReportsController::class, 'export'])->name('reports.export');
    });

    Route::middleware('admin.can:crm.merge')->group(function () {
        Route::get('duplicate', [Crm\DuplicatesController::class, 'index'])->name('duplicates.index');
        Route::post('duplicate/unifica', [Crm\DuplicatesController::class, 'merge'])->name('duplicates.merge');
    });

    // Integrarea cu grupul: doar administratorul (permisiunea crm.api nu este dată niciunui alt rol).
    Route::middleware('admin.can:crm.api')->group(function () {
        Route::get('integrare', [Crm\IntegrationController::class, 'index'])->name('integration.index');
        Route::post('integrare', [Crm\IntegrationController::class, 'update'])->middleware('admin.recent')->name('integration.update');
    });
});
