<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['admin','supervisor','staff','viewer'])->default('supervisor');
                $table->rememberToken();
                $table->timestamps();
            });
        } else {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users','email_verified_at')) $table->timestamp('email_verified_at')->nullable();
                if (!Schema::hasColumn('users','role')) $table->enum('role',['admin','supervisor','staff','viewer'])->default('supervisor')->after('password');
                if (!Schema::hasColumn('users','remember_token')) $table->rememberToken();
            });
        }
    }
    public function down(): void {
        if (Schema::hasTable('users') && Schema::hasColumn('users','role')) {
            Schema::table('users', fn($t)=>$t->dropColumn('role'));
        }
    }
};
