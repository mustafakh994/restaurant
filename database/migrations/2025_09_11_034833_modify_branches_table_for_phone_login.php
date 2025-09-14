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
        Schema::table('branches', function (Blueprint $table) {
            // Make phone unique and required
            $table->string('phone', 25)->nullable(false)->unique()->change();
            
            // Make email nullable
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            // Revert phone to nullable and remove unique
            $table->string('phone', 25)->nullable()->change();
            
            // Make email required again
            $table->string('email')->nullable(false)->change();
        });
    }
};
