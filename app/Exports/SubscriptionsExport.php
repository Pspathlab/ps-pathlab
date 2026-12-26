<?php

namespace App\Exports;

use App\Models\Subscription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubscriptionsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
         return Subscription::select('email', 'is_active', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['Email', 'Is Active', 'Created At'];
    }
}
