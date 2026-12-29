<?php

namespace Database\Seeders;

use App\Models\UnitOfMeasure;
use Illuminate\Database\Seeder;

class UnitOfMeasureSeeder extends Seeder
{
    public function run(): void
    {
        $units = [

            // Count-based units
            [
                'name' => 'Tablet',
                'abbreviation' => 'tab',
                'unit_type' => 'count',
            ],
            [
                'name' => 'Capsule',
                'abbreviation' => 'cap',
                'unit_type' => 'count',
            ],
            [
                'name' => 'Piece',
                'abbreviation' => 'pc',
                'unit_type' => 'count',
            ],
            [
                'name' => 'Dose',
                'abbreviation' => 'dose',
                'unit_type' => 'count',
            ],

            // Packaging units
            [
                'name' => 'Sachet',
                'abbreviation' => 'sachet',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Strip',
                'abbreviation' => 'strip',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Box',
                'abbreviation' => 'box',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Pack',
                'abbreviation' => 'pack',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Bottle',
                'abbreviation' => 'btl',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Vial',
                'abbreviation' => 'vial',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Ampoule',
                'abbreviation' => 'amp',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Tube',
                'abbreviation' => 'tube',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Roll',
                'abbreviation' => 'roll',
                'unit_type' => 'packaging',
            ],
            [
                'name' => 'Pair',
                'abbreviation' => 'pair',
                'unit_type' => 'packaging',
            ],

            // Volume units
            [
                'name' => 'Millilitre',
                'abbreviation' => 'ml',
                'unit_type' => 'volume',
            ],
            [
                'name' => 'Litre',
                'abbreviation' => 'L',
                'unit_type' => 'volume',
            ],

            // Mass units
            [
                'name' => 'Milligram',
                'abbreviation' => 'mg',
                'unit_type' => 'mass',
            ],
            [
                'name' => 'Gram',
                'abbreviation' => 'g',
                'unit_type' => 'mass',
            ],
            [
                'name' => 'Kilogram',
                'abbreviation' => 'kg',
                'unit_type' => 'mass',
            ],
        ];

        foreach ($units as $unit) {

            UnitOfMeasure::firstOrCreate(
                ['abbreviation' => $unit['abbreviation']],
                array_merge($unit, [
                    'is_active' => true,
                ])
            );

        }
    }
}