<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prospectare europeană și campanii (brief §7): căutări, firme găsite cu dovezile lor,
 * contacte publicate cu sursa exactă, lista de excludere, regulile de contact pe țară,
 * campanii cu mesaje aprobate individual și jurnalul fiecărei trimiteri sau simulări.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospect_searches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->json('countries');                       // ["DE","AT"]
            $table->json('industries')->nullable();          // chei din config argento.prospecting.industries
            $table->json('processes')->nullable();           // procese ARGENTO GROUP vizate
            $table->text('profile')->nullable();             // profilul clientului căutat, în cuvinte
            $table->string('provider', 30);                  // brave | urls
            $table->text('seed_urls')->nullable();           // pentru provider „urls”: site-uri oficiale / directoare permise
            $table->unsignedSmallInteger('max_results')->default(20);
            $table->string('status', 20)->default('in_asteptare'); // in_asteptare | ruleaza | gata | eroare | oprita
            $table->json('queue')->nullable();               // URL-urile rămase de analizat (reluare după întrerupere)
            $table->unsignedInteger('processed')->default(0);
            $table->unsignedInteger('found')->default(0);
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->text('last_error')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 190);
            $table->string('domain', 190)->unique();          // deduplicare pe domeniu
            $table->string('website', 255);
            $table->char('country', 2)->nullable();
            $table->string('language', 5)->nullable();
            $table->string('industry', 60)->nullable();
            $table->string('status', 20)->default('nou');     // nou | calificat | contactat | exclus | client
            $table->unsignedSmallInteger('score')->default(0);
            $table->json('score_reasons')->nullable();
            $table->string('weak_reason', 255)->nullable();
            $table->foreignId('owner_id')->nullable();
            $table->string('next_action', 255)->nullable();
            $table->date('next_action_at')->nullable();
            $table->foreignId('search_id')->nullable();
            $table->timestamps();
            $table->index(['status', 'score']);
        });

        Schema::create('prospect_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospect_id')->constrained()->cascadeOnDelete();
            $table->string('url', 500);
            $table->string('title', 255)->nullable();
            $table->text('excerpt');                          // fragmentul observat, citat din pagină
            $table->string('process', 40)->nullable();        // procesul ARGENTO GROUP potențial relevant
            $table->string('kind', 20)->default('ipoteza');   // ipoteza | cerere_activa (doar cu anunț explicit, datat)
            $table->date('published_at')->nullable();         // data anunțului, pentru cerere_activa
            $table->timestamp('observed_at');
            $table->timestamps();
        });

        Schema::create('prospect_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospect_id')->constrained()->cascadeOnDelete();
            $table->string('channel', 20);                    // email | formular | portal
            $table->string('email', 190)->nullable()->unique(); // deduplicare pe adresă
            $table->string('url', 500)->nullable();           // formularul sau portalul, când nu există email
            $table->string('contact_type', 20);               // departament | general | persoana
            $table->string('department', 40)->nullable();     // achizitii | vanzari | tehnic | ...
            $table->string('language', 5)->nullable();
            $table->char('country', 2)->nullable();
            $table->string('source_url', 500);                // pagina exactă de pe care a fost colectat
            $table->timestamp('collected_at');
            $table->string('verification', 20)->default('neverificat'); // neverificat | sintaxa | mx | bounce
            $table->timestamps();
        });

        Schema::create('suppressions', function (Blueprint $table) {
            $table->id();
            $table->string('email', 190)->nullable()->unique();
            $table->string('domain', 190)->nullable()->unique();
            $table->string('reason', 20);                     // opozitie | dezabonare | bounce | manual
            $table->string('note', 255)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_rules', function (Blueprint $table) {
            $table->id();
            $table->char('country', 2);
            $table->string('recipient_type', 20);             // departament | general | persoana
            $table->boolean('allowed')->default(false);
            $table->text('basis');                            // temeiul documentat (lege, practică, aviz juridic)
            $table->unsignedSmallInteger('min_days_between')->default(90); // plafon de frecvență pe domeniu
            $table->boolean('is_active')->default(false);
            $table->foreignId('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['country', 'recipient_type']);
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->char('country', 2);                       // stabilită de operator, nu de locația vizitatorilor
            $table->string('language', 5);
            $table->string('process', 40)->nullable();
            $table->string('sender_name', 120);
            $table->string('sender_email', 190);
            $table->string('status', 20)->default('ciorna');  // ciorna | aprobata | oprita | incheiata
            $table->unsignedSmallInteger('daily_cap')->default(20);
            $table->foreignId('created_by')->nullable();
            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('campaign_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prospect_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('prospect_contacts')->cascadeOnDelete();
            $table->foreignId('evidence_id')->nullable();
            $table->string('subject', 190);
            $table->text('body');
            $table->string('language', 5);
            $table->string('drafted_by', 20)->default('sablon'); // sablon | ai
            $table->string('status', 20)->default('ciorna');  // ciorna | aprobat | programat | trimis | simulat | exclus | eroare
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->string('result', 255)->nullable();        // motivul excluderii sau rezultatul simulării
            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'contact_id']);
            $table->index(['status', 'scheduled_at']);
        });

        Schema::create('prospect_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospect_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable();
            $table->string('type', 30);
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['prospect_events', 'campaign_messages', 'campaigns', 'contact_rules', 'suppressions', 'prospect_contacts', 'prospect_evidence', 'prospects', 'prospect_searches'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
