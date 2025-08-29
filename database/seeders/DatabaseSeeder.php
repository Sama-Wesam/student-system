<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدمين افتراضيين
        User::firstOrCreate(['email' => 'admin@school.com'], [
            'name'     => 'مدير النظام',
            'password' => Hash::make('password'),
            'role'     => 'admin'
        ]);

        User::firstOrCreate(['email' => 'supervisor@school.com'], [
            'name'     => 'مشرف النظام',
            'password' => Hash::make('password'),
            'role'     => 'supervisor'
        ]);

        //  استيراد الأسماء من students.json داخل storage/app
        if (!Storage::exists('students.json')) {
            $this->command->warn('⚠️ ملف students.json غير موجود في storage/app');
            return;
        }

        $rows = json_decode(Storage::get('students.json'), true);

        if (!$rows || !is_array($rows)) {
            $this->command->error(' ملف students.json غير صالح');
            return;
        }

        foreach ($rows as $r) {
            Student::updateOrCreate(
                [
                    'name'     => $r['name'],
                    'grade'    => (int) $r['grade'],
                    'division' => (int) $r['division'],
                ],
                [
                    'stage'    => $r['stage'] ?? 'ابتدائي',
                    'phone'    => $r['phone'] ?? null,
                    'whatsapp' => $r['whatsapp'] ?? null,
                    'active'   => true,
                ]
            );
        }

        $this->command->info(' تم استيراد الطلاب من students.json بنجاح');
    }
}
