<?php

namespace App\Exports;

use App\Models\Doctor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DoctorsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Doctor::with(['creator', 'specialty'])->get()->map(function ($d) {
            return [
                'Dr. Name' => $d->name,
                'Email ID' => $d->email,
                'Phone No.' => $d->phone,
                'Area Code' => $d->area_code,
                'Address' => $d->address,
                'Gender' => $d->gender,
                'Date of Birth' => $d->dob,
                'Qualification' => $d->qualification,
                'Specialization' => $d->specialty?->name,
                'Years of Experience' => $d->years_of_experience,
                'Medical Registration Number' => $d->medical_registration_no,
                'Registered Medical Council' => $d->registered_medical_council,
                'Languages Known' => $d->languages_known,
                'About Doctor' => $d->about,
                'Awards & Recognitions' => $d->awards,
                'Memberships' => $d->memberships,
                'Previous Hospitals/Clinics' => $d->previous_hospitals,
                'Created By' => $d->creator?->name,
                'Status' => $d->status ? 'Active' : 'Inactive',
                'Created At' => $d->created_at->toDateTimeString(),
                'Updated At' => $d->updated_at->toDateTimeString(),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Dr. Name',
            'Email ID',
            'Phone No.',
            'Area Code',
            'Address',
            'Gender',
            'Date of Birth',
            'Qualification',
            'Specialization',
            'Years of Experience',
            'Medical Registration Number',
            'Registered Medical Council',
            'Languages Known',
            'About Doctor',
            'Awards & Recognitions',
            'Memberships',
            'Previous Hospitals/Clinics',
            'Created By',
            'Status',
            'Created At',
            'Updated At',
        ];
    }
}
