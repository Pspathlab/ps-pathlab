<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\HealthConcern;

class HealthConcernSeeder extends Seeder
{
    public function run()
    {
        $concerns = [
            'Infertility',
            'Allergy',
            'Liver',
            'Heart',
            'Lungs',
            'Kidney',
            'Thyroid',
            'Diabetes'
        ];
        
        foreach ($concerns as $concern) {
            HealthConcern::firstOrCreate(['name' => $concern, 'status' => 1]);
        }
    }
}
