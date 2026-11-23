<?php

namespace Database\Seeders;

use App\Models\FieldSlug;
use App\Models\Section;
use Illuminate\Database\Seeder;

class CreateLookupDataSeeder extends Seeder
{
    /**
     * Dropdown values consumed by the stock form. The `field` keys must stay in
     * sync with config('global.category').
     */
    private array $fields = [
        'country' => [
            'Japan - Tokyo', 'Japan - Osaka', 'Japan - Nagoya', 'Japan - Yokohama', 'Japan - Kobe',
            'UAE - Dubai', 'USA - Texas', 'Canada - Vancouver', 'UK - Portsmouth',
            'South Korea - Busan', 'Germany - Hamburg', 'Australia - Melbourne',
            'Pakistan - Karachi', 'Pakistan - Lahore',
        ],
        'category' => [
            'Hatchback', 'Sedan', 'SUV', 'Crossover', 'MPV / Van', 'Pickup Truck',
            'Coupe', 'Wagon', 'Convertible', 'Commercial',
        ],
        'color' => [
            'Pearl White', 'White', 'Black', 'Silver', 'Grey', 'Dark Grey', 'Blue',
            'Navy Blue', 'Red', 'Bordeaux Red', 'Brown', 'Beige', 'Gold', 'Green',
            'Pearl Ivory', 'Two Tone',
        ],
        'fuel' => [
            'Petrol', 'Diesel', 'Hybrid', 'Plug-in Hybrid', 'Electric', 'LPG', 'CNG', 'Petrol + CNG',
        ],
        'steering' => [
            'Right Hand Drive', 'Left Hand Drive',
        ],
        'transmission' => [
            'Automatic', 'CVT', 'Manual', 'Dual Clutch',
        ],
        'drive' => [
            '2WD', '4WD', 'AWD', 'FWD', 'RWD',
        ],
        'body' => [
            'Hatchback', 'Sedan', 'SUV', 'Crossover', 'Minivan', 'Station Wagon',
            'Pickup', 'Coupe', 'Convertible', 'Van', 'Truck',
        ],
        'stock_action' => [
            'Available', 'Reserved', 'Sold', 'In Auction', 'In Transit', 'Arrived',
        ],
    ];

    private array $sections = [
        ['name' => 'New Deals', 'slug' => 'new_deals'],
        ['name' => 'Best Deals', 'slug' => 'best_deals'],
        ['name' => 'Discounts', 'slug' => 'discounts'],
        ['name' => 'New Arrivals', 'slug' => 'new_arrivals'],
    ];

    public function run(): void
    {
        foreach ($this->fields as $field => $values) {
            foreach ($values as $value) {
                FieldSlug::firstOrCreate(
                    ['field' => $field, 'value' => $value],
                    ['status' => 1]
                );
            }
        }

        foreach ($this->sections as $section) {
            Section::firstOrCreate(
                ['slug' => $section['slug']],
                $section + ['stocks' => '', 'status' => 1]
            );
        }
    }
}
