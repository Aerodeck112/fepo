<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Oferta tehnico-financiară (brief §7): tarife versionate și aprobate, revizii de ofertă
 * cu ipotezele inginerului, aprobare tehnică și comercială, PDF și trimitere o singură dată.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('version')->unique();
            $table->string('name', 120);
            $table->char('currency', 3)->default('EUR');           // moneda de bază a tarifelor
            $table->json('rates');                                  // vezi App\Services\Offers\RateCardSchema
            $table->string('status', 20)->default('ciorna');       // ciorna | aprobat | retras
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('revision');
            $table->string('status', 20)->default('ciorna');       // ciorna | aprobata | trimisa | inlocuita | anulata
            $table->foreignId('issuer_company_id')->nullable();     // firma ofertantă
            $table->foreignId('rate_card_id')->nullable();
            $table->char('currency', 3)->default('EUR');
            $table->string('locale', 5)->default('ro');
            $table->json('inputs')->nullable();                     // ipotezele validate de inginer
            $table->json('result')->nullable();                     // calculul, păstrat exact cum a fost aprobat
            $table->string('inputs_hash', 64)->nullable();          // aprobările sunt legate de aceste ipoteze
            $table->unsignedSmallInteger('validity_days')->default(30);
            $table->string('lead_time', 190)->nullable();
            $table->string('payment_terms', 190)->nullable();
            $table->string('incoterm', 60)->nullable();
            $table->text('client_notes')->nullable();               // text pentru client, în limba ofertei
            $table->text('internal_notes')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('engineer_approved_by')->nullable();
            $table->timestamp('engineer_approved_at')->nullable();
            $table->foreignId('sales_approved_by')->nullable();
            $table->timestamp('sales_approved_at')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('pdf_sha256', 64)->nullable();
            $table->string('sent_to')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('sent_by')->nullable();
            $table->timestamps();
            $table->unique(['quote_request_id', 'revision']);
            $table->index(['status', 'sent_at']);
        });

        Schema::table('mail_outbox', function (Blueprint $table) {
            // Cheie unică pentru emailurile care nu au voie să plece de două ori (de ex. oferta trimisă).
            $table->string('dedupe_key', 120)->nullable()->unique()->after('related_id');
        });
    }

    public function down(): void
    {
        Schema::table('mail_outbox', fn (Blueprint $table) => $table->dropColumn('dedupe_key'));
        Schema::dropIfExists('offers');
        Schema::dropIfExists('rate_cards');
    }
};
