<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DoctorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        Doctor::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $firstNames = ['Ahmed', 'Sara', 'Mostafa', 'Mona', 'Menna', 'Maha', 'Hassan', 'Nour', 'Khaled', 'Laila'];
        $lastNames = ['Ali', 'Mohamed', 'Hassan', 'Adel', 'Ibrahim', 'Mahmoud'];
        $cities = ['Cairo', 'Giza', 'Alex', 'Mansoura', 'Tanta'];

        for ($i = 1; $i <= 30; $i++) {
            // توزيع التخصصات: كل 6 دكاترة يتبعون تخصصاً واحداً (ليكون الإجمالي 5 تخصصات)
            // يمكنك تغيير الرقم 6 حسب عدد التخصصات المتوفرة لديك
            $major_id = ceil($i / 6);

            // اختيار اسم عشوائي
            $name = "Dr " . $firstNames[array_rand($firstNames)] . " " . $lastNames[array_rand($lastNames)];

            Doctor::create([
                'name'     => $name , // أضفنا $i لضمان عدم تكرار الاسم أيضاً إذا أردت
                'email'    => "doctor" . $i . "_" . Str::random(3) . "@test.com", // إيميل فريد 100%
                'phone'    => "010" . str_pad($i, 8, "0", STR_PAD_LEFT),
                'address'  => $cities[array_rand($cities)],
                'image'    => null,
                'major_id' => $major_id
            ]);
        }

        $this->command->info('Doctors seeded successfully!');
    }
}
