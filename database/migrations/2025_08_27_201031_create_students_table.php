<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('identity_number')->unique();
            $table->string('grade');
            $table->string('class');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->enum('status', ['active', 'transferred', 'graduated'])->default('active');
            $table->softDeletes();
            $table->timestamps();

            // إضافة indexes للبحث السريع
            $table->index('name');
            $table->index('identity_number');
            $table->index(['grade', 'class']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};