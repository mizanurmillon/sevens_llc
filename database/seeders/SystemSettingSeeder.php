<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        SystemSetting::insert([
            [
                'id'             => 1,
                'title'          => 'RKB Is The Best!🪄',
                'email'          => 'support@gmail.com',
                'system_name'    => 'Laravel Stater Kit',
                'copyright_text' => 'Copyright © 2017 - 2024 DESIGN AND DEVELOPED BY RKB❤️',
                'logo'           => 'backend/images/logo-C97caPxR.png',
                'favicon'        => 'backend/images/logo-C97caPxR.png',
                'description'    => 'The Description',
                'created_at'     => Carbon::now(),
            ],
        ]);
    }
}
