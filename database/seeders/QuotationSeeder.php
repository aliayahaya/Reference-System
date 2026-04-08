<?php

namespace Database\Seeders;

use App\Models\Quotation;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class QuotationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Quotation::create([
            'quote_no' => 'Q-0001',
            'quote_title' => 'Penyelenggaraan Tahunan',
            'quote_type' => 'sistem',
            'quote_date' => now(),
            'quote_agencies' => 'SUKKT',
            'quote_pic' => 'Amin',
            'quote_status' => 'Baharu',
        ]);
    }
}
