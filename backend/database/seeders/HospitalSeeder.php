<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/**
 * Real hospitals from database/data/hospitals.json (5 per city). Safe to run again:
 * rows are matched by name and city, and hospitals an admin added are left alone.
 */
class HospitalSeeder extends Seeder
{
    /** Placeholder rows from the first version of the app. */
    private const PLACEHOLDERS = ['Green Crescent Hospital', 'Ravi General Hospital', 'Indus View Medical Center', 'Margalla Heart Institute', 'Khyber Children Hospital'];

    public function run(): void
    {
        Hospital::whereIn('name', self::PLACEHOLDERS)->where('email', 'like', '%.test')->delete();

        $rows = json_decode(file_get_contents(database_path('data/hospitals.json')), true, flags: JSON_THROW_ON_ERROR);
        foreach ($rows as $row) {
            Hospital::updateOrCreate(
                Arr::only($row, ['name', 'city']),
                Arr::only($row, ['speciality', 'address', 'phone', 'email', 'website']),
            );
        }
    }
}
