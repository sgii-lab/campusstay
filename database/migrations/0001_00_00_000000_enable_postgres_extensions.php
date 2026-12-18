<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * PostGIS powers map search. btree_gist lets the database reject
     * overlapping bookings. Only a superuser can install PostGIS, so on most
     * machines database/setup.sh has already done it and this does nothing.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');
        DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
    }

    public function down(): void
    {
        // Extensions are shared, so they are left in place.
    }
};
