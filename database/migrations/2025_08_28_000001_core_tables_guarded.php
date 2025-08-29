<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('grades')) {
            Schema::create('grades', fn(Blueprint $t)=>[$t->id(),$t->string('name'),$t->timestamps()]);
        }
        if (!Schema::hasTable('sections')) {
            Schema::create('sections', function(Blueprint $t){
                $t->id(); $t->foreignId('grade_id')->constrained('grades')->cascadeOnDelete();
                $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('students')) {
            Schema::create('students', function(Blueprint $t){
                $t->id();
                $t->string('name')->nullable();
                $t->string('full_name')->nullable();
                $t->string('identity_number')->nullable();
                $t->string('national_id')->nullable();
                $t->string('grade')->nullable();   // نصيًا لسهولة الاستعلام
                $t->string('class')->nullable();   // "شعبة 1/2"
                $t->string('phone')->nullable();
                $t->string('whatsapp')->nullable();
                $t->enum('status',['active','transferred','graduated'])->default('active');
                $t->timestamp('archived_at')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('attendance_events')) {
            Schema::create('attendance_events', function(Blueprint $t){
                $t->id(); $t->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $t->enum('type',['tardy','absence']); // تأخير/غياب
                $t->timestamp('date'); $t->string('notes',500)->nullable(); $t->timestamps();
            });
        }
        if (!Schema::hasTable('behavior_incidents')) {
            Schema::create('behavior_incidents', function(Blueprint $t){
                $t->id(); $t->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $t->timestamp('date'); $t->string('category',100);
                $t->enum('severity',['low','medium','high'])->default('low');
                $t->string('notes',500)->nullable(); $t->timestamps();
            });
        }
    }
    public function down(): void {
        if (Schema::hasTable('behavior_incidents')) Schema::drop('behavior_incidents');
        if (Schema::hasTable('attendance_events')) Schema::drop('attendance_events');
    }
};
