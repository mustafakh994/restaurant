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
        Schema::table('admins', function (Blueprint $table) {
            // Make phone unique and required
            $table->string('phone', 20)->nullable(false)->unique()->change();
            
            // Make email nullable
            $table->string('email', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // Revert phone to nullable and remove unique
            $table->string('phone', 20)->nullable()->change();
            
            // Make email required and unique again
            $table->string('email', 100)->nullable(false)->unique()->change();
        });
    }
};
