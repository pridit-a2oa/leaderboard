<?php

namespace Database\Seeders;

use App\Models\MuteReason;
use Illuminate\Database\Seeder;

class MuteReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MuteReason::insert([
            [
                'name' => 'advertising',
                'description' => 'Self promotion or otherwise annoying solicitation',
            ],

            [
                'name' => 'disruptive',
                'description' => 'Offensive or argumentative (mild but persistent)',
            ],

            [
                'name' => 'spam',
                'description' => 'Nonsense verbage or ping abuse',
            ],

            [
                'name' => 'toxic',
                'description' => 'Racist or bigoted (heinous)',
            ],
        ]);
    }
}
