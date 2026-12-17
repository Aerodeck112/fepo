<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ARGENTO GROUP: companiile grupului, tehnologiile, utilajele, locațiile, rutele RFQ
 * și registrul afirmațiilor tehnice (sursă, responsabil, aprobare, dată de revizie).
 *
 * Textele traductibile stau în coloane JSON `i18n` ({"ro": {...}, "en": {...}}), ca o entitate
 * să aibă o singură înregistrare indiferent de limbă.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->string('subject_type', 40)->nullable();   // company | technology | machine | location | page
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('statement');                        // afirmația, în română, cum ar apărea public
            $table->string('value', 120)->nullable();
            $table->string('unit', 30)->nullable();
            $table->string('source_label');                   // de unde provine (document, pagină, persoană)
            $table->string('source_url', 500)->nullable();
            $table->string('owner_name', 120)->nullable();    // responsabilul de validare
            $table->foreignId('owner_user_id')->nullable();
            $table->string('status', 20)->default('nevalidat'); // nevalidat | aprobat | respins
            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->date('review_due_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
            $table->index('status');
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();              // elgarom | fepo | grup-simex
            $table->string('name', 120);
            $table->string('legal_name', 160)->nullable();
            $table->string('cui', 20)->nullable();
            $table->string('website', 190)->nullable();
            $table->string('rfq_email', 190)->nullable();     // adresa de departament pentru cereri
            $table->string('phone', 40)->nullable();
            $table->json('i18n')->nullable();                 // {locale: {role, summary}}
            $table->string('accent', 7)->nullable();          // culoarea de brand a companiei (opțional)
            $table->boolean('is_published')->default(false);
            $table->boolean('in_hub')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('street', 190)->nullable();
            $table->string('city', 120);
            $table->string('county', 80)->nullable();
            $table->char('country', 2)->default('RO');
            $table->decimal('lat', 9, 6)->nullable();
            $table->decimal('lng', 9, 6)->nullable();
            $table->boolean('is_production')->default(true);
            $table->foreignId('claim_id')->nullable();
            $table->timestamps();
        });

        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();              // stantare-progresiva, zincare-electrolitica …
            $table->string('process', 40)->unique();          // codul folosit în RFQ și rutare
            $table->json('i18n')->nullable();                 // {locale: {slug, title, nav, lead, meta_title, meta_description, answers{...}}}
            $table->boolean('has_demo')->default(false);
            $table->boolean('is_finish')->default(false);     // finisaj (poate fi cerut separat, ex. zincare)
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('company_technology', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('executant'); // executant | colaborare
            $table->foreignId('claim_id')->nullable();        // dovada: cine a spus că firma face asta
            $table->timestamps();
            $table->unique(['company_id', 'technology_id']);
        });

        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 160);
            $table->string('maker', 80)->nullable();
            $table->string('model', 80)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('capacity', 80)->nullable();       // ex. „250”
            $table->string('capacity_unit', 20)->nullable();  // ex. „tf”
            $table->json('i18n')->nullable();
            $table->foreignId('claim_id')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Cine primește o cerere: cea mai specifică rută activă câștigă (tehnologie + țară > tehnologie > implicit).
        Schema::create('rfq_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('technology_id')->nullable()->constrained()->cascadeOnDelete();
            $table->char('delivery_country', 2)->nullable();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // inginerul / responsabilul
            $table->string('notify_email', 190)->nullable();
            $table->unsignedSmallInteger('priority')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->json('company_scope')->nullable()->after('role'); // null = toate companiile
            $table->string('locale', 5)->default('ro')->after('company_scope');
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->string('entry', 20)->nullable()->after('kind');          // desen | proiectare
            $table->foreignId('technology_id')->nullable()->after('process');
            $table->foreignId('company_id')->nullable()->after('technology_id'); // compania responsabilă
            $table->char('delivery_country', 2)->nullable()->after('city');
            $table->string('thickness', 60)->nullable()->after('material');
            $table->string('annual_volume', 60)->nullable()->after('quantity');
            $table->string('lot_size', 60)->nullable()->after('annual_volume');
            $table->string('tolerances', 500)->nullable()->after('dimensions');
            $table->string('finish', 60)->nullable()->after('tolerances');
            $table->string('application', 190)->nullable()->after('part_type');
            $table->boolean('needs_recommendation')->default(false)->after('finish');
            $table->boolean('drawing_after_nda')->default(false)->after('needs_recommendation');
            $table->string('idempotency_key', 64)->nullable()->unique()->after('reference');
            $table->timestamp('assigned_at')->nullable()->after('assignee_id');
        });

        Schema::create('quote_request_company', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('implicat'); // principal | implicat
            $table->timestamps();
            $table->unique(['quote_request_id', 'company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_request_company');
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn(['entry', 'technology_id', 'company_id', 'delivery_country', 'thickness', 'annual_volume', 'lot_size',
                'tolerances', 'finish', 'application', 'needs_recommendation', 'drawing_after_nda', 'idempotency_key', 'assigned_at']);
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['company_scope', 'locale']));
        foreach (['rfq_routes', 'machines', 'company_technology', 'technologies', 'locations', 'companies', 'claims'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
