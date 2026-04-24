<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

class MajorsSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        Major::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
        $majors=[
            [
                'name' => 'Cardiology',
                'slug' => 'cardiology',
                'image' => 'https://static.wixstatic.com/media/523368_66f98e0bb4224a3b987f103c2d47a1f1~mv2.jpeg/v1/fill/w_568,h_284,al_c,q_80,usm_0.66_1.00_0.01,enc_avif,quality_auto/523368_66f98e0bb4224a3b987f103c2d47a1f1~mv2.jpeg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Dermatology',
                'slug' => 'dermatology',
                'image' => 'https://images.squarespace-cdn.com/content/v1/66356004fb7eeb30dc27ab6c/8a402a31-d0cb-4a1d-9e61-1074c8bc896f/cosmetic-banner.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Neurology',
                'slug' => 'neurology',
                'image' => 'https://res.cloudinary.com/broadcastmed/image/fetch/ar_16:9,c_fill,g_auto,f_auto,q_auto,w_1300/https%3A%2F%2F55933-bcmed.s3.amazonaws.com%2Fbcp%2Fimages%2FdmImage%2FSourceImage%2Fadobestock_1728137202.jpeg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Pediatrics',
                'slug' => 'pediatrics',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBJ6KMwgM8Zlay2BnCeT1itzEBDiQWksL5lg&s',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Orthopedics',
                'slug' => 'orthopedics',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgqE-f1dW9cXl1UQT4ePINoe6ct0AiqEEmKA&s',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Dentistry',
                'slug' => 'dentistry',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];
        Major::insert($majors);

        $this->command->info('Majors seeded successfully!');
    }
}
