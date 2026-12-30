<?php

namespace Database\Seeders;

use App\Models\StockItem;
use App\Models\Store;
use Illuminate\Database\Seeder;

/** Made-up data for trying the site. Never overwrites a store that already exists. */
class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        if (Store::exists()) {
            $this->command->warn('A store already exists; nothing added.');

            return;
        }

        $store = Store::create([
            'name' => 'Demo Medical Store', 'type' => 'retail', 'owner_name' => 'Demo Proprietor',
            'address' => 'Shop 1, Demo Market', 'district' => 'Lucknow', 'pincode' => '226001',
            'phone' => '0000000000', 'email' => 'demo@example.com', 'hours' => '9 AM to 10 PM, all days',
            'pharmacist_name' => 'Demo Pharmacist', 'pharmacist_reg_no' => 'DEMO-REG-000',
            'stock_updated_at' => now(),
        ]);
        $store->licences()->createMany([
            ['form' => '20', 'number' => 'DEMO-20-0000', 'valid_until' => '2030-12-31'],
            ['form' => '21', 'number' => 'DEMO-21-0000', 'valid_until' => '2030-12-31'],
        ]);

        $medicines = [
            'Paracetamol 500 mg tablet', 'Paracetamol 650 mg tablet', 'Ibuprofen 400 mg tablet',
            'Cetirizine 10 mg tablet', 'Pantoprazole 40 mg tablet', 'Amoxicillin 500 mg capsule',
            'Azithromycin 500 mg tablet', 'Metformin 500 mg tablet', 'Amlodipine 5 mg tablet',
            'Atorvastatin 10 mg tablet', 'ORS powder sachet', 'Zinc 20 mg tablet',
            'Salbutamol inhaler 100 mcg', 'Vitamin D3 60000 IU capsule', 'Povidone iodine ointment 5%',
        ];
        StockItem::insert(array_map(fn ($name, $i) => [
            'name' => $name,
            'manufacturer' => 'Demo Pharma',
            'batch' => sprintf('DEMO%03d', $i + 1),
            'expiry' => now()->addMonthsNoOverflow(8 + $i)->endOfMonth()->toDateString(),
            'quantity' => 20 + $i * 7,
            'ptr' => 10 + $i * 4,
            'ptc' => 12 + $i * 5,
        ], $medicines, array_keys($medicines)));
    }
}
