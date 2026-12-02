<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The server seeds on every start, so a database that already has users is left alone.
        if (User::exists()) {
            return;
        }
        $this->call([HospitalSeeder::class, ContentSeeder::class]);
        $password = config('app.seed_password');
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@biomedmarket.test', 'phone' => '03001234567', 'password' => $password]);
        $admin->forceFill(['is_admin' => true])->save();
        $seller = User::create(['name' => 'Ahmed Khan', 'email' => 'seller@biomedmarket.test', 'phone' => '03111234567', 'password' => $password]);
        User::create(['name' => 'Sara Ali', 'email' => 'buyer@biomedmarket.test', 'phone' => '03211234567', 'password' => $password]);

        $names = ['Radiology & Imaging', 'Cardiology', 'Laboratory', 'Surgical', 'ICU & Emergency', 'Dental', 'Orthopedic', 'Ophthalmology', 'Physiotherapy', 'Hospital Furniture', 'Consumables', 'Other'];
        $departments = [];
        foreach ($names as $i => $name) {
            $departments[$name] = Department::create(['name' => $name, 'sort_order' => $i + 1])->id;
        }

        $picture = fn (string $text, string $color) => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600"><rect width="800" height="600" fill="'.$color.'"/><path d="M360 170h80v70h70v80h-70v70h-80v-70h-70v-80h70z" fill="#fff" opacity=".9"/><text x="400" y="480" font-family="Arial" font-size="34" font-weight="bold" fill="#fff" text-anchor="middle">'.e($text).'</text></svg>';
        Storage::disk('local')->put('id-cards/seed-front.svg', $picture('ID card front (sample)', '#64748b'));
        Storage::disk('local')->put('id-cards/seed-back.svg', $picture('ID card back (sample)', '#64748b'));

        $store = $seller->store()->create([
            'name' => 'MediTech Supplies',
            'owner_name' => 'Ahmed Khan',
            'description' => 'Importer and supplier of new and refurbished hospital equipment since 2012.',
            'city' => 'Lahore',
            'address' => '12-B Hospital Road, Gulberg III',
            'whatsapp' => '03111234567',
            'email' => 'sales@meditech.test',
            'id_card_front' => 'id-cards/seed-front.svg',
            'id_card_back' => 'id-cards/seed-back.svg',
            'status' => 'approved',
            'is_verified' => true,
            'is_banner' => true,
        ]);

        $ads = [
            ['Digital X-Ray Machine 500mA', 'Radiology & Imaging', 'Siemens', 'Multix Fusion', 'refurbished', 1, 2850000, '#0f766e', 'published'],
            ['12-Channel ECG Machine', 'Cardiology', 'GE Healthcare', 'MAC 2000', 'new', 4, 385000, '#0369a1', 'published'],
            ['Portable Ultrasound Scanner', 'Radiology & Imaging', 'Mindray', 'DP-50', 'used', 2, 720000, '#7c3aed', 'published'],
            ['5-Part Hematology Analyzer', 'Laboratory', 'Sysmex', 'XS-1000i', 'refurbished', 1, 1150000, '#b45309', 'published'],
            ['ICU Ventilator', 'ICU & Emergency', 'Drager', 'Savina 300', 'used', 3, 1650000, '#be123c', 'published'],
            ['Dental Chair Unit', 'Dental', 'Sirona', 'Intego', 'new', 2, 890000, '#0e7490', 'published'],
            ['Electric Hospital Bed (3 function)', 'Hospital Furniture', 'Paramount', 'A5', 'new', 10, 145000, '#4d7c0f', 'published'],
            ['Surgical Operating Light LED', 'Surgical', 'Mindray', 'HyLED 9700', 'new', 2, 560000, '#a21caf', 'review'],
        ];
        foreach ($ads as $i => [$title, $department, $make, $model, $condition, $quantity, $price, $color, $status]) {
            $ad = Ad::create([
                'user_id' => $seller->id,
                'store_id' => $store->id,
                'department_id' => $departments[$department],
                'title' => $title,
                'description' => "$make $model in excellent working condition.\nInstallation and staff training available. Warranty included.",
                'make' => $make,
                'model' => $model,
                'manufactured_on' => now()->subYears($i % 4 + 1)->startOfYear(),
                'condition' => $condition,
                'quantity' => $quantity,
                'price' => $price,
                'status' => $status,
                'published_at' => $status === 'published' ? now()->subHours($i * 5) : null,
            ]);
            Storage::disk('public')->put("ads/seed-$ad->id.svg", $picture($title, $color));
            $ad->images()->create(['path' => "ads/seed-$ad->id.svg", 'sort_order' => 1]);
            $ad->properties()->createMany([['label' => 'Warranty', 'value' => '1 year'], ['label' => 'Power', 'value' => '220V / 50Hz']]);
            $ad->sections()->create(['title' => 'Key Features', 'body' => "Tested and calibrated\nOriginal accessories included\nAfter-sales service available"]);
        }
    }
}
