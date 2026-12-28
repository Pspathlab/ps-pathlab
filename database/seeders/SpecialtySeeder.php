<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpecialtyCategory;
use App\Models\Specialty;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'General & Internal Medicine' => [
                'General Physician', 'Internal Medicine', 'Family Medicine', 'Geriatrics (Elderly Care)'
            ],
            'Brain & Nervous System' => [
                'Neurologist', 'Neurosurgeon', 'Psychiatrist', 'Psychologist'
            ],
            'Heart & Blood Vessels' => [
                'Cardiologist', 'Cardiothoracic Surgeon', 'Vascular Surgeon'
            ],
            'Eye' => [
                'Ophthalmologist', 'Optometrist'
            ],
            'Teeth & Mouth' => [
                'Dentist', 'Orthodontist', 'Periodontist', 'Oral & Maxillofacial Surgeon'
            ],
            'Ear, Nose, Throat' => [
                'ENT Specialist (Otolaryngologist)', 'Audiologist'
            ],
            'Children' => [
                'Pediatrician', 'Pediatric Surgeon', 'Neonatologist (Newborn Specialist)'
            ],
            'Women’s Health' => [
                'Gynaecologist', 'Obstetrician (Pregnancy Specialist)', 'Fertility Specialist (IVF)'
            ],
            'Men’s Health' => [
                'Andrologist', 'Urologist'
            ],
            'Bones & Joints' => [
                'Orthopaedic Surgeon', 'Rheumatologist', 'Physiotherapist'
            ],
            'Skin & Hair' => [
                'Dermatologist', 'Cosmetologist', 'Trichologist (Hair Specialist)'
            ],
            'Stomach & Digestion' => [
                'Gastroenterologist', 'Hepatologist (Liver Specialist)', 'Proctologist (Rectum & Colon)'
            ],
            'Surgery' => [
                'General Surgeon', 'Laparoscopic Surgeon', 'Plastic Surgeon', 'Oncosurgeon (Cancer Surgery)'
            ],
            'Cancer' => [
                'Oncologist (Medical)', 'Hemato-Oncologist', 'Radiation Oncologist'
            ],
            'Lab & Diagnosis' => [
                'Pathologist', 'Microbiologist', 'Radiologist', 'Nuclear Medicine Specialist'
            ],
            'Allergy & Immunity' => [
                'Immunologist', 'Allergist'
            ],
            'Diabetes & Hormones' => [
                'Endocrinologist', 'Diabetologist'
            ],
            'Lungs & Chest' => [
                'Pulmonologist', 'Chest Physician'
            ],
            'Blood & Kidney' => [
                'Hematologist', 'Nephrologist', 'Dialysis Specialist'
            ],
            'Emergency & ICU' => [
                'Critical Care Specialist', 'Emergency Medicine'
            ],
            'Alternative Medicine' => [
                'Ayurveda Specialist', 'Homeopathy Doctor', 'Unani Practitioner', 'Naturopathy'
            ],
        ];

        foreach ($data as $categoryName => $specialties) {
            $category = SpecialtyCategory::updateOrCreate(
                ['name' => $categoryName],
                ['icon' => null, 'order' => 0]
            );

            foreach ($specialties as $specialtyName) {
                Specialty::updateOrCreate(
                    [
                        'name' => $specialtyName,
                        'specialty_category_id' => $category->id,
                    ]
                );
            }
        }
    }
}
