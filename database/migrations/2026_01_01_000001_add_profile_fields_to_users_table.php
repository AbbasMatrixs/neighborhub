<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Adds role + profile columns to Laravel's default users table. */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password'); // 'user' | 'admin'
            $table->string('phone')->nullable();
            $table->string('area')->nullable();   // e.g. Gulshan-e-Iqbal, DHA, Johar
            $table->string('avatar')->nullable(); // path on the public disk
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'area', 'avatar']);
        });
    }
};
