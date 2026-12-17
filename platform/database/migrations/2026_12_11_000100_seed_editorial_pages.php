<?php

use Database\Seeders\EditorialSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Paginile editoriale pentru instalările existente, la actualizare. O instalare nouă le primește din DatabaseSeeder;
 * pe o bază fără conținut (instalare în curs, teste) migrarea nu face nimic. Seeder-ul creează doar ce lipsește.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('pages')->where('slug', '/')->exists()) {
            (new EditorialSeeder)->run();
        }
    }

    public function down(): void
    {
        // Paginile rămân: pot fi editate sau retrase din admin.
    }
};
