<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('delays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->text('reason')->nullable();
            $table->timestamps();

            // إضافة indexes
            $table->index('student_id');
            $table->index('date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('delays');
    }
};