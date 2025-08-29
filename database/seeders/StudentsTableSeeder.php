<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = [
            // الأول الابتدائي (شعبة1)
            [
                'name' => 'الياس سامي صالح الحامد',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'باسل نايف فاطم المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'بدر صالح مقعد المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'تميم حمد عريفج المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'جراح فهد عرفوج المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'جهاد سعود شاهر العتيبي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'حمد عبد الرحمن حمود العتيبي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'راكان غزاي عريفج المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'سلطان فهد محمد المصري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'سلمان خالد ابراهيم الرويسان',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'شاهر طلال عباد المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'صالح محمد صالح السعود',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'عامر هندي سعد المصيرني',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الاله سعود حمود المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'عبد الرحمن عبدالله محمد الصحيك',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'عبد العزيز سعود مصلح المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'عبد العزيز مشعل عداد الزيرج',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'عبدالله احمد رجا الصلال',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'عبدالله محمد عبد الله الحرابي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 19
            ],
            [
                'name' => 'عبد الله مساعد محمد العتيبي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة1',
                'student_number' => 20
            ],

            // الأول الابتدائي(شعبة٢)
            [
                'name' => 'ابراهيم عبد الله ابراهيم الصريخ',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'ابراهيم محمد ناصر المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'اصیل خالد عبد الله العميري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'الياس سعد خالد العتيبي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'باسم محمد جزاع الحربي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'تميم محمد سليمان الديواني',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'شیخ محمد صالح الخشيبان',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'جراح طلال مصلح المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'حمد سليمان صالح الدهام',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'حمد محمد ابراهيم الخليفي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'خالد عبد العزيز محمد ناهض',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'خالد محمد حمد السويداني',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'خالد هاجد عتيق العتيبي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'ريان أحمد ناصر المطيري',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'زياد عبد العزيز ابراهيم الضويحي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'طارق حمد صالح الخليфи',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'عبد العزيز محمد عبد العزيز السويداني',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'عبد الله عدنان عبدالله الثلاب',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'عمر سليمان فهد المبارك',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'عيسى عامر عيسى البرمكي',
                'class' => 'الأول الابتدائي',
                'section' => 'شعبة2',
                'student_number' => 20
            ],

            // الصف الثاني(شعبة1)
            [
                'name' => 'أحمد هاجد عتيق العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'بندر جزاء سعود المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'ترکي بندر مسعد المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'حازم خالد عبد الله الحبيب',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'حسام سعد حمود المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'حسام مهزع خالد البشري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'راكان محمد عبد الرحمن الحصين',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'راكان نشمي عماش العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'سلطان حبيب فرحان العميري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'شاهر محمد رحيم المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'طلال أحمد عياد المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'عبد العزيز طلال هلال العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'عبد العزيز علي عبد الله عوفان',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الله ماجد إبراهيم الزنيدي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'علي أحمد علي الزيداني',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'علي فيصل علي المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'فيصل فهد إبراهيم الحويل',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'ماجد ناصر شريد المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'متعب يوسف صالح المغيولي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة1',
                'student_number' => 19
            ],

            // الصف الثاني(شعبة2)
            [
                'name' => 'ابراهيم حجازي حسين مهدi',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'أصيل هاني إبراهيم النفيسة',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'تركي عبد الله تركي العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'حسام عبد العزيز مضحي العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'راكان سلمان مصلط المطيرi',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'زياد عبد الرحمن ناصر المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'زياد مشعل زياد العزيزي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'سليمان قاعد سليمان المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'عبد الاله متعب فلاح العنزي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'عبد الرحمن غايب ظاري العتيبي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'عبد الرحمن مؤيد عبد الله النعيم',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'عبد الكريم محمد عبد الكريم العبيد',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'عبد الله سليمان ماطر المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الله عبيد عبد الله المطيري',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'عبد الله متعب عبيد الحربي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'عز صалиح سليمان الطويرب',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'عمر ترکي محمد التركي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'غيث سالم صقير الحربي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'فارس فهد سليمان السبيعي',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'فراس رشيد عبدالله الموسى',
                'class' => 'الصف الثاني',
                'section' => 'شعبة2',
                'student_number' => 20
            ],

            // الصف الثالث(شعبة1)
            [
                'name' => 'إبراهيم خالد إبراهيم الرويسان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'تركي عبد العزيز على الخشيبان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'تركي محمد مبشر المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'ثامر بندر ضيف الله المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'ثامr مسعد دخيل الله المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'حسین حجازي حسین مهدي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'رائد عدنان راشد المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'راكان تركي عبد العزيز المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'رواد محمد عبد الله الشوشان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'زايد عبد العزيز سليمان الصخيبر',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'صالح سليمان صالح الدهام',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'صالح عادل صالح الونيان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'عامر فهد مقعد المطيرi',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الاله عوض عواض العتيبي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'عبد الرحمن حصين صالح الموسى',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'عبد الرحمن عبد العزيز عبد الرحمن الدوسري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'عبد العزيز متعب محمد المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'عبد العزيز ناصر سرور المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'عزام سعود ثويمر المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 19
            ],
            [
                'name' => 'على أبكر على عثمان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة1',
                'student_number' => 20
            ],

            // الصف الثالث(شعبة2)
            [
                'name' => 'أنس خالد عماش العتيبي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'خالد مشعل عبد الله التركي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'سعد سليمان فهد المبارك',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'سعود محمد خليف المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'طلال جراح بركة العتيبي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'طلال عادل خلف المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'عادل سعد فاطم المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'عبد الرحمن فهد عبد الكريم المسلم',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'عبد الرحمن متعب عجيان المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'عبد الكريم فهد عبد الكريم المسلم',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'عبد الكريم متعب عجيان المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'عبد الله صالح عبد الرحمن المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'عبد الله عبد الكريم محمد المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الله لافي خصيوي المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'عبد الله لافي زاحم الشريف',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'عبد الله نايف ذائب العتيبي',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'عمر صالح علي الغطيمل',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'غانم عبد العزيز غانm الخشان',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'غيث هادي هندي المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'فهد عبدالله خلف المطيري',
                'class' => 'الصف الثالث',
                'section' => 'شعبة2',
                'student_number' => 20
            ],

            // الصف الرابع(شعبة1)
            [
                'name' => 'إبراهيم عبد الرحمن إبراهيم م البسام',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'أحمد محمود المصطفى',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'أديب عبد الله محمد العود',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'تركي حمد المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'تميم زياد المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'تميم سامي النهابي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'حاتم فيصل المطيرi',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'سعود يحي الوهيد',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'سلطان هايف المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'سلمان عبد الرحمن احمد القضاع',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'صالح عبد الرحمن المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'عبد الرحمن مطلق العتيبي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'عبد العزيز نشمي العتيبي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الله ماجد الشبل',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'عبد المحسن علي المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'عزام محمد المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'عمر عساف العتيبي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'فارس صالح على الغطيمل',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'فارس محمد مسلم المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 19
            ],
            [
                'name' => 'فهد مطر المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة1',
                'student_number' => 20
            ],

            // الصف الرابع(شعبة2)
            [
                'name' => 'أحمد حجازي احمد',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'أحمد عبد الله العتيبي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'أسامة سالم العبودي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'أسامة خالد المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'المثنى حسن شراحيلي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'الوليد ممدوح المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'الیاس محمد سعيد الشهري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'أنس محمد أمین',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'اياس محمد الشهري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'بليهان عبد الله الضحيك',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'تميم سعد فاطم المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'راشد عقوب المحنا المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'ريان خالد العتيبي',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'سعد عادل المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'ضاوي عقوب المحنا المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'عبد الرحمن عامr عبد الله المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'عبد العزيز محمد الديواني',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'عبد الله الحميدي المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'عبدالله محمد صالح الحشيان',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'عبد الملك سطام المطيري',
                'class' => 'الصف الرابع',
                'section' => 'شعبة2',
                'student_number' => 20
            ],

            // الصف الخامس(شعبة1)
            [
                'name' => 'الوليد حامد ضيف الله المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'الوليد طلال مصلط المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'حمد علي الصقهان',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'رواف فهد ابراهيم الحويل',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'عبد الله سعود عطا الله المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'عبد المجيد مشعل العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'عبد الملك سعد منير العتيbi',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'عمار محمد فاطم المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'عمر خطاب عمر العمر',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'عمر عوض العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'فارس حبيب فاطم المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'فراس متعب وديد العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'فهد عبد المجيد عليثة المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'فيصل سلمان سليمان المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'محمد مساعد fهد المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'مسعد جزاء المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'مشاري أحمد بدر المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'مشاري سعد مساعد الطيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'مشعل سامي صالح الحامد',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 19
            ],
            [
                'name' => 'مشعل ناصر عجيان المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة1',
                'student_number' => 20
            ],

            // الصف الخامس(شعبة2)
            [
                'name' => 'باسل عبد العزيز عبدالله النوفل',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'باني محمد سليمان الباني',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'بدر عبد الله ذياب المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'تميم سليمان فهد المبارك',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'خالد عبد العزيز زوع',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'خليفة أحمد الملاح',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'ريان سعود سعد المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'زامل ياسر قاعد العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'زيد مصطفى محمد كحيل',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'سعود محمد العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'سلمان عبد الله سليمان المطيري',
                'class' => 'الصف الخامs',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'عبدالاله بندر سالم المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'عبد الرحمن سلطان عبد الرحمن بن قنور',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'عبد الرحمن نايف عبد الرحمن بن قنor',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'عبد العزيز محمد عبد العزيز السدراني',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'عبد الله ابراهيم مصطفى شنب',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'عبد الله عبد العزيز غانم الخشان',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'عبيد ممدوح المطيري',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'علي زياد عبد الله السمنان',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'عمار هلال هادي العتيبي',
                'class' => 'الصف الخامس',
                'section' => 'شعبة2',
                'student_number' => 20
            ],

            // الصف السادس(شعبة1)
            [
                'name' => 'ابراهيم نايف سعد الشهراني',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 1
            ],
            [
                'name' => 'احمد عبد الرحمن حمود العتيبي',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 2
            ],
            [
                'name' => 'آدم عامر البرمكي',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 3
            ],
            [
                'name' => 'ادیب سعود عطا الله المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 4
            ],
            [
                'name' => 'المثنى رشيد عبد الله الموسى',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 5
            ],
            [
                'name' => 'اورنس سلمان المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 6
            ],
            [
                'name' => 'اياد سليمان القاسم',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 7
            ],
            [
                'name' => 'بدر ناصر الزومان',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 8
            ],
            [
                'name' => 'بسام سلمان مسلط العتيبي',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 9
            ],
            [
                'name' => 'بسام نايف ذائب العتيبي',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 10
            ],
            [
                'name' => 'جراح ممدوح عبيد المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 11
            ],
            [
                'name' => 'حاتم فواز صياح المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 12
            ],
            [
                'name' => 'حسام ايوب بشير أحمد',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 13
            ],
            [
                'name' => 'خالد بندر المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 14
            ],
            [
                'name' => 'ذياب yاسر ذياب المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 15
            ],
            [
                'name' => 'زياد ممدوح عبيد المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 16
            ],
            [
                'name' => 'سريع عبد الرحمن العسيلان',
                'class' => 'الصف السادs',
                'section' => 'شعبة1',
                'student_number' => 17
            ],
            [
                'name' => 'سعود مشعل ردن المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 18
            ],
            [
                'name' => 'صالح فهد صالح الشدوخي',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 19
            ],
            [
                'name' => 'عبد الله عواض غريب المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة1',
                'student_number' => 20
            ],

            // الصف السادس(شعبة2)
            [
                'name' => 'أحمد صالح عبد الله العبد العالي',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 1
            ],
            [
                'name' => 'أحمد عبيد عبد الكريم المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 2
            ],
            [
                'name' => 'بدر سلطان خليل المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 3
            ],
            [
                'name' => 'بسام أحمد سعيد بن فرج',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 4
            ],
            [
                'name' => 'تركي ابراهيم فهد المسلم',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 5
            ],
            [
                'name' => 'تميم خالد عبيد المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 6
            ],
            [
                'name' => 'جراح ماجد صنيتان المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 7
            ],
            [
                'name' => 'حمد سليمان حمد الجناحي',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 8
            ],
            [
                'name' => 'راكان خالد مطلق العتيبي',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 9
            ],
            [
                'name' => 'سعود جبل سعود المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 10
            ],
            [
                'name' => 'عبد الرحيم يوسف المرشد',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 11
            ],
            [
                'name' => 'عبد العزيز محمد علي المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 12
            ],
            [
                'name' => 'عبد الله فايز حزام المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 13
            ],
            [
                'name' => 'عمر سلمان عيد المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 14
            ],
            [
                'name' => 'عمر متعب بن محمد المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 15
            ],
            [
                'name' => 'غازي مصطفى محمد كحيل',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 16
            ],
            [
                'name' => 'فهد صالح مناور الحربي',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 17
            ],
            [
                'name' => 'فواز fهد شبيب المطيري',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 18
            ],
            [
                'name' => 'فيصل سالم عبد الله الحبيب',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 19
            ],
            [
                'name' => 'محمد خالد حمد السبيعي',
                'class' => 'الصف السادس',
                'section' => 'شعبة2',
                'student_number' => 20
            ],
        ];

        foreach ($students as $student) {
            DB::table('students')->insert([
                'name' => $student['name'],
                'class' => $student['class'],
                'section' => $student['section'],
                'student_number' => $student['student_number'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}