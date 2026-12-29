<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable()->after('name');
            $table->string('department')->nullable()->after('student_id');
            $table->string('username')->nullable()->unique()->after('email');
            $table->string('role')->default('student')->after('password'); // admin or student
            $table->string('status')->default('pending')->after('role');   // pending, approved, rejected
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['student_id', 'department', 'username', 'role', 'status']);
        });
    }
};
