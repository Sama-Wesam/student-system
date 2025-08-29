<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * تشغيل Seeder
     */
    public function run(): void
    {
        if (!Storage::exists('students.json')) {
            $this->command->error(' ملف students.json غير موجود في storage/app');
            return;
        }

        $json = Storage::get('students.json');
        $students = json_decode($json, true);

        if (!$students || !is_array($students)) {
            $this->command->error(' ملف students.json غير صالح');
            return;
        }

        foreach ($students as $s) {
            Student::updateOrCreate(
                [
                    'name' => $s['name'],
                    'grade' => $s['grade'],
                    'division' => $s['division'],
                ],
                [
                    'stage' => $s['stage'] ?? 'ابتدائي',
                    'national_id' => $s['national_id'] ?? null,
                    'phone' => $s['phone'] ?? null,
                    'whatsapp' => $s['whatsapp'] ?? null,
                    'active' => true,
                ]
            );
        }

        $this->command->info(' تم استيراد الطلاب بنجاح من students.json');
    }
}
