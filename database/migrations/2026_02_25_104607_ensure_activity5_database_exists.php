<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // create the database if it doesn't already exist
        $db = env('DB_DATABASE');
        if ($db) {
            \DB::statement("CREATE DATABASE IF NOT EXISTS `$db`");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // optionally drop the database on rollback
        $db = env('DB_DATABASE');
        if ($db) {
            \DB::statement("DROP DATABASE IF EXISTS `$db`");
        }
    }
};
