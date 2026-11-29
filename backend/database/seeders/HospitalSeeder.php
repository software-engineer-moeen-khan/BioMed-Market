<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        if (Hospital::exists()) {
            return;
        }
        $hospitals = [
            ['Green Crescent Hospital', 'Multi-speciality', 'Lahore', '45 Canal Bank Road, Johar Town', '042-1110001'],
            ['Ravi General Hospital', 'General Medicine, Surgery', 'Lahore', '8 Ravi Road', '042-1110002'],
            ['Indus View Medical Center', 'Cardiology, Orthopedics', 'Karachi', 'Plot 12, Clifton Block 5', '021-1110003'],
            ['Margalla Heart Institute', 'Cardiology', 'Islamabad', 'Street 9, G-8 Markaz', '051-1110004'],
            ['Khyber Children Hospital', 'Pediatrics', 'Peshawar', 'University Road', '091-1110005'],
        ];
        foreach ($hospitals as $i => [$name, $speciality, $city, $address, $phone]) {
            Hospital::create([
                'name' => $name,
                'speciality' => $speciality,
                'city' => $city,
                'address' => $address,
                'phone' => $phone,
                'email' => 'info@hospital'.($i + 1).'.test',
                'website' => $i % 2 ? null : 'https://hospital'.($i + 1).'.test',
            ]);
        }
    }
}
