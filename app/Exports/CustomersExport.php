<?php

namespace App\Exports;

use App\Models\Customer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomersExport implements FromCollection, WithHeadings
{
    protected Collection $customers;

    public function __construct($customers = null)
    {
        $this->customers = $customers ?? collect();
    }

    public function collection()
    {
        return $this->customers->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'identity_no' => $customer->identity_no,
                'city' => $customer->city,
                'booking_count' => $customer->bookings->count(),
                'created_at' => $customer->created_at->format('Y-m-d H:i:s'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Email',
            'Telepon',
            'KTP/ID',
            'Kota',
            'Total Booking',
            'Terdaftar Sejak',
        ];
    }
}