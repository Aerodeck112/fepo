<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Configuratorul RFQ în 5 pași: tipul proiectului, specificațiile ștanței / matriței,
 * datele companiei și rezultatul verificării fișierelor încărcate.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->string('project_type', 40)->nullable()->after('entry')->index();
            $table->string('part_name', 190)->nullable()->after('part_type');
            $table->json('operations')->nullable()->after('process');
            $table->string('die_type', 30)->nullable()->after('operations');
            $table->text('press_specs')->nullable()->after('die_type');
            $table->text('special_requirements')->nullable()->after('description');
            $table->text('message')->nullable()->after('special_requirements');
            $table->boolean('needs_consulting')->nullable()->default(false)->after('needs_recommendation');
            $table->string('vat', 40)->nullable()->after('company');
            $table->string('position', 120)->nullable()->after('name');
            $table->string('website', 190)->nullable()->after('phone');
        });

        Schema::table('quote_files', function (Blueprint $table) {
            // not_scanned | clean | flagged | infected | error
            $table->string('scan_status', 20)->nullable()->after('sha256');
            $table->string('scan_note', 500)->nullable()->after('scan_status');
        });
    }

    public function down(): void
    {
        Schema::table('quote_files', fn (Blueprint $table) => $table->dropColumn(['scan_status', 'scan_note']));
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropIndex(['project_type']);
            $table->dropColumn(['project_type', 'part_name', 'operations', 'die_type', 'press_specs', 'special_requirements', 'message',
                'needs_consulting', 'vat', 'position', 'website']);
        });
    }
};
