<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Change role from enum to string to support spaces and enums
            $table->string('role')->default('user')->change();
            $table->string('department')->nullable()->after('role')->change();
        });

        // Normalize existing data
        DB::table('users')->where('role', 'super_admin')->update(['role' => 'super admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin', 'user'])->default('user')->change();
        });
    }
};
