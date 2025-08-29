<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['behavioral', 'educational']);
            $table->text('description');
            $table->date('date');
            $table->timestamps();

            // إضافة indexes
            $table->index('student_id');
            $table->index('type');
            $table->index('date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('violations');
    }
};