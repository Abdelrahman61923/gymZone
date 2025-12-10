<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class trainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trainers')->insert([[
            'name' => 'محسن عبد المنعم',
            'specialty' => 'مدرب قوة وبناء عضلات',
            'experience' => 'خبرة أكثر من 10 سنوات في تدريب القوة وبناء العضلات. حاصل على شهادات معتمدة من الاتحاد الدولي لللياقة البدنية.',
            'certificate_1' => 'شهادة مدرب معتمد',
            'certificate_2' => 'بطل سابق في رفع الأثقال',
            'certificate_3' => 'أكثر من 500 عميل راضٍ',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'ندى هشام',
            'specialty' => 'مدربة كارديو وإنقاص وزن',
            'experience' => 'متخصصة في برامج الكارديو وإنقاص الوزن. تساعد عملاءها على تحقيق أهدافهم من خلال خطط تدريبية مخصصة.',
            'certificate_1' => 'شهادة مدرب معتمد',
            'certificate_2' => 'متخصصة في اللياقة القلبية',
            'certificate_3' => 'أكثر من 300 عميل راضٍ',
            'created_at' => now(),
            'updated_at' => now(),

        ],
        [
            'name' => 'خالد وليد',
            'specialty' => 'مدرب يوجا ومرونة',
            'experience' => 'خبير في اليوجا وتمارين المرونة. يساعد على تحسين المرونة والتوازن والاسترخاء من خلال جلسات مخصصة.',
            'certificate_1' => 'شهادة مدرب يوجا معتمد',
            'certificate_2' => 'خبرة 8 سنوات',
            'certificate_3' => 'أكثر من 200 عميل راضٍ',
            'created_at' => now(),
            'updated_at' => now(),
        ]
        ]
    );
    }
}
