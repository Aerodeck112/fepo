<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CRM B2B nativ: companii, contacte, lead-uri, oportunități (pipeline), proiecte,
 * activități (note, comunicare, istoric), sarcini, atașamente private și notificări.
 * Valorile comerciale sunt completate exclusiv de personal – nimic nu este calculat automat.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('normalized_name')->index();
            $table->string('vat', 20)->nullable()->index();          // CUI / cod TVA, normalizat (fără spații)
            $table->char('country', 2)->nullable();
            $table->string('city')->nullable();
            $table->string('website', 190)->nullable();
            $table->string('domain', 190)->nullable()->index();
            $table->string('phone', 40)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('crm_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('crm_companies')->nullOnDelete();
            $table->string('name');
            $table->string('position', 120)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('normalized_email', 190)->nullable()->index();
            $table->string('phone', 40)->nullable();
            $table->string('normalized_phone', 20)->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('crm_leads', function (Blueprint $table) {
            $table->id();
            $table->string('source', 80)->default('direct');
            $table->string('source_detail', 120)->nullable();
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 190)->nullable();
            $table->string('utm_term', 190)->nullable();
            $table->string('utm_content', 190)->nullable();
            $table->string('landing_page', 255)->nullable();
            $table->string('referrer_host', 190)->nullable();
            $table->string('form_kind', 20)->default('manual');     // rfq | contact | assistant | manual
            $table->string('status', 20)->default('nou');           // nou | calificat | descalificat | convertit
            $table->foreignId('company_id')->nullable()->constrained('crm_companies')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('crm_contacts')->nullOnDelete();
            $table->foreignId('quote_request_id')->nullable()->unique()->constrained('quote_requests')->nullOnDelete();
            $table->string('locale', 5)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['source', 'created_at']);
        });

        Schema::create('crm_opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('company_id')->nullable()->constrained('crm_companies')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('crm_contacts')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('crm_leads')->nullOnDelete();
            $table->foreignId('quote_request_id')->nullable()->constrained('quote_requests')->nullOnDelete();
            $table->string('stage', 40)->default('cerere_noua');
            $table->string('priority', 20)->default('normala');     // scazuta | normala | ridicata | urgenta
            $table->decimal('estimated_value', 14, 2)->nullable();  // completate doar de personal
            $table->decimal('offered_value', 14, 2)->nullable();
            $table->decimal('accepted_value', 14, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->string('service_key', 60)->nullable();
            $table->char('country', 2)->nullable();
            $table->string('lost_reason', 255)->nullable();
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('stage_changed_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->integer('sort')->default(0);                    // ordinea pe coloana kanban
            $table->timestamps();
            $table->index(['stage', 'sort']);
            $table->index('due_date');
        });

        Schema::create('crm_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->nullable()->constrained('crm_opportunities')->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('crm_companies')->nullOnDelete();
            $table->string('title');
            $table->string('status', 20)->default('activ');         // planificat | activ | suspendat | finalizat | anulat
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('crm_activities', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 20);
            $table->unsignedBigInteger('subject_id');
            $table->string('type', 20)->default('nota');            // nota | apel | email | intalnire | schimbare_etapa | sistem
            $table->text('body')->nullable();
            $table->json('meta')->nullable();                       // ex. etapa veche / nouă
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('happened_at')->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id', 'happened_at']);
        });

        Schema::create('crm_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 20)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('due_at')->nullable();
            $table->string('priority', 20)->default('normala');
            $table->timestamp('done_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
            $table->index(['assignee_id', 'done_at', 'due_at']);
        });

        Schema::create('crm_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 20);
            $table->unsignedBigInteger('subject_id');
            $table->string('path');                                 // relativ la storage/app/private
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->string('sha256', 64);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('crm_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('title');
            $table->string('url', 255)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        foreach (['crm_notifications', 'crm_attachments', 'crm_tasks', 'crm_activities', 'crm_projects', 'crm_opportunities', 'crm_leads', 'crm_contacts', 'crm_companies'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
