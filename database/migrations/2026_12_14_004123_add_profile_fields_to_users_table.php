<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'full_name');
            $table->string('login', 30)->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('login');
            $table->enum('role', ['client', 'master', 'admin'])->default('client')->after('full_name');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'is_active']);
            $table->dropUnique(['login']);
            $table->dropColumn('login');
            $table->renameColumn('full_name', 'name');
        });
    }
};