<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->date('event_date')->nullable()->change();
            $table->string('google_drive_url', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->date('event_date')->nullable(false)->change();
            $table->string('google_drive_url', 500)->nullable(false)->change();
        });
    }
};
