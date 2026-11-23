<?php

namespace Database\Seeders;

use App\Models\FieldSlug;
use App\Models\Make;
use App\Models\Package;
use App\Models\Section;
use App\Models\Stock;
use App\Models\User;
use App\Models\VModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class CreateStockSeeder extends Seeder
{
    private const SEED = 20261121;

    /**
     * One row per listing.
     *
     * [make, model, package, chassis frame, reg. year, reg. month, mileage km,
     *  FOB price USD, colour, engine cc, seats, body, drive, transmission,
     *  fuel, steering (R|L), stock action]
     */
    private array $stock = [
        ['Toyota', 'Aqua', 'S', 'DAA-NHP10', 2018, 4, 42100, 8900, 'Pearl White', 1500, 5, 'Hatchback', '2WD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Toyota', 'Aqua', 'G', 'DAA-NHP10', 2020, 9, 18400, 11400, 'Silver', 1500, 5, 'Hatchback', '2WD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Toyota', 'Land Cruiser Prado', 'TZ-G', 'CBA-TRJ150', 2015, 6, 78300, 34500, 'Pearl Ivory', 2700, 7, 'SUV', '4WD', 'Automatic', 'Petrol', 'R', 'Reserved'],
        ['Toyota', 'Land Cruiser Prado', 'VX 4.0', 'CBA-GRJ150', 2016, 3, 66500, 39800, 'Black', 4000, 7, 'SUV', '4WD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Toyota', 'Vitz', '1.3 F', 'DBA-NSP130', 2017, 11, 51200, 6700, 'Red', 1300, 5, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Toyota', 'Corolla Axio', 'Hybrid G "A Selection"', 'DAA-NKE165', 2019, 2, 34600, 13900, 'White', 1500, 5, 'Sedan', '2WD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Toyota', 'Prius Alpha', 'S', 'DAA-ZWR30', 2016, 7, 88400, 16200, 'Grey', 1800, 5, 'Station Wagon', '2WD', 'CVT', 'Hybrid', 'R', 'Sold'],
        ['Toyota', 'Hiace', 'GL Cabin Van', 'CBA-LDH202', 2018, 5, 120600, 21500, 'White', 2000, 6, 'Van', '2WD', 'Automatic', 'Diesel', 'R', 'In Transit'],
        ['Toyota', 'Hilux', 'Revo G "Double Cab"', 'CDF-GUN125', 2017, 8, 96200, 24800, 'Silver', 2500, 5, 'Pickup', '4WD', 'Automatic', 'Diesel', 'R', 'Available'],
        ['Toyota', 'Alphard', '2.5 SC "Executive Lounge"', 'DBA-AGH30', 2018, 12, 45300, 42000, 'Black', 2500, 7, 'Minivan', '2WD', 'Automatic', 'Petrol', 'R', 'Reserved'],
        ['Toyota', 'Sienta', 'Hybrid G', 'DAA-NHP170', 2019, 6, 29400, 14700, 'Two Tone', 1500, 6, 'Minivan', '2WD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Toyota', 'Raize', 'Z "Turbo"', '6AA-A201A', 2020, 10, 22100, 13200, 'Bordeaux Red', 1000, 5, 'Crossover', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Toyota', 'Noah', 'Si WxB', 'DBA-ZRR85W', 2017, 4, 63400, 19800, 'Pearl White', 2000, 7, 'Minivan', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Toyota', 'Voxy', 'Hybrid ZR', 'DAA-ZWR80G', 2019, 8, 31200, 26400, 'Dark Grey', 1800, 7, 'Minivan', '2WD', 'CVT', 'Hybrid', 'R', 'Arrived'],
        ['Toyota', 'Fortuner', '2.7 GR-S', 'GDG-AN160', 2019, 5, 57300, 33000, 'Pearl White', 2700, 7, 'SUV', '4WD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Toyota', 'Harrier', 'Premiere "Elegance"', 'DBA-ASU60', 2017, 9, 49600, 25900, 'Navy Blue', 2000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Sold'],
        ['Nissan', 'Note', 'MEDALIST', 'DBA-NE12', 2018, 3, 39200, 9800, 'Pearl Ivory', 1200, 5, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Nissan', 'Note', 'e-POWER A', 'DAA-HE12', 2019, 7, 27400, 12300, 'Grey', 1200, 5, 'Hatchback', '2WD', 'Automatic', 'Hybrid', 'R', 'Available'],
        ['Nissan', 'Serena', 'Highway Star', 'DBA-C26', 2017, 2, 71300, 15600, 'White', 2000, 7, 'Minivan', '2WD', 'CVT', 'Petrol', 'R', 'In Auction'],
        ['Nissan', 'Leaf', 'X', 'DAA-AZE1', 2019, 6, 33100, 14100, 'Pearl White', 0, 5, 'Hatchback', '2WD', 'Automatic', 'Electric', 'R', 'Available'],
        ['Nissan', 'X-Trail', '20X', 'DBA-T32', 2018, 10, 55400, 18700, 'Black', 2000, 5, 'SUV', 'AWD', 'CVT', 'Petrol', 'R', 'Reserved'],
        ['Nissan', 'March', '13S "Justima"', 'DBA-K13', 2017, 5, 47200, 6300, 'Blue', 1300, 5, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Nissan', 'Elgrand', 'Rider "Highway Star"', 'CBA-PE52', 2016, 1, 82600, 28500, 'Pearl White', 2500, 7, 'Minivan', '2WD', 'CVT', 'Petrol', 'R', 'Sold'],
        ['Nissan', 'Kicks', 'e-POWER A', '6AA-DJF16', 2020, 8, 24300, 15900, 'Two Tone', 1200, 5, 'Crossover', '2WD', 'Automatic', 'Hybrid', 'R', 'Available'],
        ['Nissan', 'NP300 Navara', 'PRO-4X Warrior', 'ABA-D23', 2019, 11, 61200, 24300, 'Dark Grey', 2500, 5, 'Pickup', '4WD', 'Automatic', 'Diesel', 'R', 'In Transit'],
        ['Honda', 'Vezel', 'Hybrid X', 'DAA-RU1', 2018, 6, 36400, 14900, 'Pearl White', 1500, 5, 'Crossover', '2WD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Honda', 'Vezel', 'RS', 'DAA-RU2', 2019, 9, 28100, 17400, 'Red', 1500, 5, 'Crossover', 'AWD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Honda', 'Fit', '13G "Honda Sensing"', 'DBA-GK5', 2018, 4, 41300, 10200, 'Silver', 1300, 5, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Honda', 'Freed', 'SPADA', 'DAA-GT3', 2017, 12, 58200, 15300, 'Pearl Ivory', 1500, 7, 'Minivan', '2WD', 'CVT', 'Petrol', 'R', 'Reserved'],
        ['Honda', 'Step WGN', 'Air "Spada"', 'DBA-RP6', 2018, 8, 44600, 18900, 'Black', 1500, 7, 'Minivan', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Honda', 'Civic', '1.5 Turbo Touring', '6AA-FC1', 2019, 3, 31400, 22600, 'Pearl White', 1500, 5, 'Sedan', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Honda', 'HR-V', 'EX-L', '7HA-RV4', 2019, 7, 38900, 19400, 'Navy Blue', 2000, 5, 'SUV', 'AWD', 'CVT', 'Petrol', 'L', 'Arrived'],
        ['Honda', 'N-BOX', 'Custom L "Turbo"', '6AA-JF4', 2019, 5, 26700, 9600, 'Beige', 660, 4, 'Van', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Honda', 'Accord', 'EX-L "Touring"', '1HGCV1F3', 2018, 10, 47300, 21800, 'Grey', 1500, 5, 'Sedan', '2WD', 'CVT', 'Petrol', 'L', 'Available'],
        ['Mazda', 'Demio', '13S "Touring"', 'DBA-DJ3FS', 2017, 6, 45100, 8400, 'Blue', 1300, 5, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Mazda', 'CX-3', '20S "L Package"', 'DBA-KE2FS', 2018, 9, 39400, 14600, 'Bordeaux Red', 2000, 5, 'Crossover', '2WD', 'CVT', 'Petrol', 'R', 'Reserved'],
        ['Mazda', 'CX-5', '25S "L Package"', 'LDA-KF5W', 2019, 4, 34200, 23800, 'Pearl White', 2500, 5, 'SUV', 'AWD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Mazda', 'RX-8', 'Type S "Spirit R"', 'CBA-SE3P', 2011, 8, 92400, 18500, 'Blue', 1300, 4, 'Coupe', 'RWD', 'Manual', 'Petrol', 'R', 'Available'],
        ['Mazda', 'Flair Crossover', 'XS "Turbo"', 'DBA-HS33S', 2018, 2, 33600, 8900, 'Two Tone', 660, 4, 'Crossover', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Mazda', 'Axela', '20S "Touring"', 'DBA-BM2F', 2017, 11, 47800, 12700, 'Grey', 2000, 5, 'Sedan', '2WD', 'CVT', 'Petrol', 'R', 'Sold'],
        ['Subaru', 'Forester', '2.0i-L', 'DBA-SK9', 2018, 5, 52300, 17900, 'Green', 2000, 5, 'SUV', 'AWD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Subaru', 'Crosstrek', 'e-BOXER "G41 Said"', 'DAA-GT2', 2019, 8, 36100, 16400, 'Navy Blue', 1600, 5, 'Crossover', 'AWD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Subaru', 'Levorg', '1.6 GT-HS "DIT"', 'DBA-VMG', 2017, 3, 44700, 19700, 'Pearl White', 1600, 5, 'Station Wagon', 'AWD', 'CVT', 'Petrol', 'R', 'Reserved'],
        ['Subaru', 'Impreza', '1.6i-L "Sport"', 'DBA-GK2', 2018, 12, 41200, 13800, 'Silver', 1600, 5, 'Hatchback', 'AWD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Subaru', 'Chiffon', 'C "EX"', 'DBA-JX1', 2017, 7, 29600, 6900, 'Pearl Ivory', 660, 4, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['BMW', '320i', 'M Sport', 'DBA-8C20', 2018, 6, 42300, 29800, 'Black', 2000, 5, 'Sedan', 'RWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['BMW', 'X3', 'xDrive20i "M Sport"', '3BA-TX20', 2019, 9, 33400, 41500, 'Pearl White', 2000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Reserved'],
        ['BMW', 'X5', 'xDrive40i "M Sport"', '3BT-CR40', 2020, 4, 26100, 62000, 'Dark Grey', 3000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Arrived'],
        ['BMW', 'i4', 'eDrive40', '7TA-I440', 2022, 7, 19400, 45000, 'Blue', 0, 5, 'Sedan', 'RWD', 'Automatic', 'Electric', 'R', 'Available'],
        ['BMW', '740Li', 'Pure Excellence', '4BA-CW30', 2019, 2, 31600, 72000, 'Black', 3000, 5, 'Sedan', 'RWD', 'Automatic', 'Petrol', 'L', 'Sold'],
        ['Lexus', 'RX 300', '"Version L"', 'DBA-AGL10', 2018, 5, 44200, 39500, 'Pearl White', 2000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Lexus', 'LX 570', 'Super Luxury', 'CBA-URJ201', 2016, 8, 68300, 74500, 'Black', 5700, 7, 'SUV', '4WD', 'Automatic', 'Petrol', 'R', 'Reserved'],
        ['Lexus', 'NX 300', '"F SPORT"', 'DBA-AZ10', 2019, 11, 32400, 36800, 'Red', 2000, 5, 'Crossover', 'AWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Lexus', 'ES 300h', '"Exclusive Line"', 'AAAH72', 2019, 6, 37100, 34900, 'Silver', 2500, 5, 'Sedan', 'FWD', 'CVT', 'Hybrid', 'R', 'Available'],
        ['Lexus', 'LM 300h', '7-Seater "Executive"', 'AAW30W', 2020, 9, 21300, 88000, 'Pearl Ivory', 2500, 7, 'Minivan', 'AWD', 'CVT', 'Hybrid', 'R', 'Sold'],
        ['Mitsubishi', 'Outlander', '2.4 G "Premium"', 'DBA-GF7', 2018, 3, 51400, 16900, 'Grey', 2400, 7, 'SUV', 'AWD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Mitsubishi', 'Delica D:5', 'M "Black Package"', 'CDA-CV1W', 2017, 10, 62700, 22400, 'Brown', 2300, 8, 'Van', 'AWD', 'CVT', 'Diesel', 'R', 'Available'],
        ['Mitsubishi', 'Xpander', 'Ultimate', 'DBA-A72', 2019, 7, 34600, 14800, 'Pearl White', 1500, 7, 'Minivan', 'FWD', 'Automatic', 'Petrol', 'R', 'Arrived'],
        ['Mitsubishi', 'eK Wagon', '"Custom M"', 'DBA-B35A', 2018, 1, 31200, 6400, 'Beige', 660, 4, 'Hatchback', '2WD', 'CVT', 'Petrol', 'R', 'Available'],
        ['Mitsubishi', 'L200', 'KG "Power Plus"', '3DA-KL8T', 2018, 8, 57300, 18600, 'White', 2300, 5, 'Pickup', '4WD', 'Automatic', 'Diesel', 'R', 'In Transit'],
        ['Tesla', 'Model 3', 'Long Range', '5YJ3E7', 2021, 5, 28400, 32500, 'Pearl White', 0, 5, 'Sedan', 'AWD', 'Automatic', 'Electric', 'L', 'Available'],
        ['Tesla', 'Model 3', 'Standard Range Plus', '5YJ3E7', 2020, 3, 39100, 26800, 'Black', 0, 5, 'Sedan', 'RWD', 'Automatic', 'Electric', 'L', 'Available'],
        ['Tesla', 'Model Y', 'Performance', '7YTG17', 2022, 6, 17200, 44900, 'Blue', 0, 5, 'SUV', 'AWD', 'Automatic', 'Electric', 'L', 'Reserved'],
        ['Tesla', 'Model S', 'Plaid', '5YJSA1', 2022, 10, 12600, 79500, 'Silver', 0, 5, 'Sedan', 'AWD', 'Automatic', 'Electric', 'L', 'In Auction'],
        ['Ford', 'Ranger', 'XLT "Wildtrak"', 'MFAD22', 2019, 4, 55300, 27400, 'Blue', 2000, 5, 'Pickup', '4WD', 'Automatic', 'Diesel', 'L', 'Available'],
        ['Ford', 'F-150', 'Lariat "SuperCrew"', '1FTFW1', 2018, 9, 62400, 38500, 'White', 3500, 5, 'Pickup', '4WD', 'Automatic', 'Petrol', 'L', 'Arrived'],
        ['Ford', 'Mustang', 'GT "Premium"', '1FA6P8', 2018, 6, 33700, 37900, 'Red', 5000, 4, 'Coupe', 'RWD', 'Automatic', 'Petrol', 'L', 'Reserved'],
        ['Ford', 'EcoSport', 'Titanium', 'MDHCE9', 2019, 2, 44600, 13500, 'Grey', 1500, 5, 'Crossover', 'FWD', 'Dual Clutch', 'Petrol', 'L', 'Available'],
        ['Volvo', 'XC60', 'T5 "Inscription"', 'LYC420T', 2019, 5, 36200, 38700, 'Pearl White', 2000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Volvo', 'XC90', 'T6 "Inscription"', 'UBC420T', 2018, 8, 47300, 52000, 'Dark Grey', 2000, 7, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Sold'],
        ['Volvo', 'XC40', 'T4 AWD "R-Design"', 'EZC204T', 2020, 3, 25400, 29500, 'Blue', 2000, 5, 'Crossover', 'AWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Volvo', 'V40', 'D2 "Kinetic"', 'MZC320D', 2017, 11, 58200, 17200, 'Black', 2000, 5, 'Hatchback', 'FWD', 'Dual Clutch', 'Diesel', 'R', 'Available'],
        ['Jeep', 'Wrangler', 'Sahara "Unlimited"', '1C4BJW', 2018, 7, 41600, 42800, 'Green', 3600, 5, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Available'],
        ['Jeep', 'Grand Cherokee', '"Summit Reserve"', '1C4RJF', 2017, 4, 59300, 33500, 'Brown', 3600, 5, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Reserved'],
        ['Jeep', 'Compass', '"Trailhawk"', '1C4NJW', 2019, 10, 38200, 24900, 'Black', 2400, 5, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Available'],
        ['Jeep', 'Gladiator', 'Overland', '1C6JJT', 2021, 8, 26400, 54000, 'Silver', 3600, 5, 'Pickup', '4WD', 'Automatic', 'Petrol', 'L', 'In Transit'],
        ['Hummer', 'H2', '6.2 AWD "Luxury"', '5GRGN2', 2007, 6, 118400, 26500, 'Beige', 6200, 7, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Available'],
        ['Hummer', 'H3', '"Alpha" 5.3', '5GTET2', 2008, 9, 129600, 19800, 'Gold', 5300, 5, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Sold'],
        ['Land Rover', 'Range Rover Sport', '"HSE Dynamic"', 'SALWR2', 2018, 5, 39400, 58000, 'Navy Blue', 3000, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'R', 'Available'],
        ['Land Rover', 'Discovery 4', '"HSE Luxury"', 'SALAB2', 2015, 7, 74600, 34900, 'Grey', 3000, 7, 'SUV', '4WD', 'Automatic', 'Diesel', 'R', 'Reserved'],
        ['Land Rover', 'Evoque', '"Dynamic"', 'SALVA2', 2017, 3, 52400, 23700, 'Pearl White', 2000, 5, 'Crossover', 'AWD', 'Dual Clutch', 'Petrol', 'R', 'Available'],
        ['Land Rover', 'Defender', '110 "SE"', 'SALGG2', 2021, 6, 18300, 71500, 'Green', 2000, 5, 'SUV', '4WD', 'Automatic', 'Petrol', 'L', 'Arrived'],
        ['Land Rover', 'Freelander 2', '"SE"', 'SALFA2', 2014, 4, 86200, 16400, 'Black', 2200, 5, 'SUV', 'AWD', 'Dual Clutch', 'Petrol', 'R', 'Available'],
        ['Cadillac', 'Escalade', '"Platinum"', '1GYS4B', 2019, 8, 31700, 69000, 'Pearl White', 6200, 7, 'SUV', 'AWD', 'Automatic', 'Petrol', 'L', 'Reserved'],
        ['Cadillac', 'XT5', '"Platinum"', '1GYKND', 2019, 5, 37400, 34500, 'Bordeaux Red', 3600, 5, 'SUV', 'AWD', 'Automatic', 'Petrol', 'L', 'Available'],
        ['Cadillac', 'CT5', '"Premium Luxury"', '1GYS3B', 2021, 9, 22600, 39900, 'Black', 2000, 5, 'Sedan', 'RWD', 'Automatic', 'Petrol', 'L', 'Available'],
    ];

    private array $fieldIds = [];
    private array $makeIds = [];
    private array $modelIds = [];
    private array $packageIds = [];
    private ?string $adminId = null;

    public function run(): void
    {
        if (Stock::count() > 0) {
            $this->command?->warn('Stocks already present, skipping CreateStockSeeder.');

            return;
        }

        mt_srand(self::SEED);

        $this->adminId = User::where('email', 'admin@gmail.com')->value('id');
        $this->loadLookups();

        $covers = $this->covers();
        $groups = $this->galleryGroups();

        if (!$covers || !$groups) {
            throw new RuntimeException('No images found under public/uploads/stock/images - cannot seed stock.');
        }

        $months = config('global.months');
        $created = [];

        foreach ($this->stock as $i => $row) {
            [$make, $model, $package, $frame, $regYear, $regMonth, $mileage, $price, $color,
             $cc, $seats, $body, $drive, $transmission, $fuel, $steering, $action] = $row;

            $cover = $covers[$i % count($covers)];
            $images = $this->takeGallery($groups, $i);
            $publishedAt = now()->subDays(($i * 3) + mt_rand(0, 2))->subHours(mt_rand(0, 23));

            $stock = Stock::create([
                'country' => $this->field('country', $this->location($i, $steering, $action)),
                'category' => '',
                'make_id' => $this->makeIds[$make],
                'model_id' => $this->modelIds[$make . '|' . $model],
                'package_id' => $this->packageIds[$make . '|' . $model . '|' . $package],
                'color' => $this->field('color', $color),
                'fuel' => $this->field('fuel', $fuel),
                'registration_month' => $months[$regMonth - 1],
                'registration_year' => (string) $regYear,
                'manufacture_month' => $months[max(1, $regMonth - mt_rand(1, 4)) - 1],
                'manufacture_year' => (string) ($regYear - (mt_rand(0, 1) ? 1 : 0)),
                'steering' => $this->field('steering', $steering === 'R' ? 'Right Hand Drive' : 'Left Hand Drive'),
                'transmission' => $this->field('transmission', $transmission),
                'drive' => $this->field('drive', $drive),
                'chassis_number' => $frame . '-' . str_pad((string) mt_rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'price' => $price,
                'mileage' => $mileage,
                'engine_stock' => $cc ?: null,
                'weight' => $this->weight($body, $cc),
                'seats' => $seats,
                'doors' => $this->doors($body),
                'stock_action' => $this->field('stock_action', $action),
                'body' => $this->field('body', $body),
                'title_image' => $cover,
                'standard_features' => json_encode($this->features($price, $steering, $action)),
                'images' => json_encode($images),
                'status' => 1,
                'created_by' => $this->adminId,
                'created_at' => $publishedAt,
                'updated_at' => $publishedAt->copy()->addDays(mt_rand(0, 5)),
            ]);

            $created[] = ['id' => $stock->id, 'price' => $price, 'mileage' => $mileage, 'action' => $action];
        }

        $this->assignSections($created);
    }

    /**
     * Cover uploads keep a `title_` prefix; the remainder are auction sheet photos.
     */
    private function covers(): array
    {
        $files = File::files(public_path('uploads/stock/images'));

        $covers = array_values(array_filter(array_map(
            fn ($file) => $file->getFilename(),
            $files
        ), fn ($name) => str_starts_with($name, 'title_')));

        sort($covers);

        return $covers;
    }

    /**
     * Group the auction photos so every listing gets shots of a single car: the
     * file names are base64 of an encrypted lot id whose first characters are the lot.
     */
    private function galleryGroups(): array
    {
        $groups = [];

        foreach (File::files(public_path('uploads/stock/images')) as $file) {
            $name = $file->getFilename();

            if (str_starts_with($name, 'title_')) {
                continue;
            }

            $key = $this->lotKey($name);
            $groups[$key][] = $name;
        }

        usort($groups, fn ($a, $b) => count($b) <=> count($a));

        return array_values(array_filter($groups, fn ($group) => count($group) >= 6));
    }

    private function lotKey(string $filename): string
    {
        $stem = pathinfo($filename, PATHINFO_FILENAME);

        $decoded = base64_decode(str_pad(strtr($stem, '-_', '+/'), (int) ceil(strlen($stem) / 4) * 4, '=', STR_PAD_LEFT));

        if ($decoded !== false && strlen($decoded) > 12) {
            return substr($decoded, 0, 12);
        }

        // Fallback for the older `<unix timestamp>_6_<original name>` uploads.
        return preg_match('/^(\d{10})_6_/', $filename, $m) ? 'batch-' . $m[1] : 'batch-other-' . substr($stem, 0, 8);
    }

    private function takeGallery(array $groups, int $index): array
    {
        $photos = $groups[$index % count($groups)];
        $offset = (int) floor($index / count($groups)) * 8;
        $take = min(count($photos), mt_rand(6, 9));

        return array_slice($photos, $offset % max(1, count($photos)), $take);
    }

    private function loadLookups(): void
    {
        foreach (FieldSlug::all(['id', 'field', 'value']) as $slug) {
            $this->fieldIds[$slug->field . '|' . $slug->value] = $slug->id;
        }

        $this->makeIds = Make::pluck('id', 'name')->all();

        foreach (VModel::with('make:id,name')->get() as $model) {
            $this->modelIds[$model->make->name . '|' . $model->name] = $model->id;

            foreach (Package::where('model_id', $model->id)->get(['id', 'name']) as $package) {
                $this->packageIds[$model->make->name . '|' . $model->name . '|' . $package->name] = $package->id;
            }
        }
    }

    private function field(string $field, string $value): string
    {
        if (!isset($this->fieldIds[$field . '|' . $value])) {
            throw new RuntimeException("Missing field slug: {$field} => {$value}");
        }

        return $this->fieldIds[$field . '|' . $value];
    }

    private function location(int $index, string $steering, string $action): string
    {
        $ports = $steering === 'R'
            ? ['Japan - Osaka', 'Japan - Tokyo', 'Japan - Nagoya', 'Japan - Kobe', 'Japan - Yokohama']
            : ['UAE - Dubai', 'USA - Texas', 'UK - Portsmouth', 'Canada - Vancouver', 'Germany - Hamburg'];

        if (in_array($action, ['Available', 'Arrived', 'Sold'], true)) {
            return $index % 3 === 0 ? 'Pakistan - Karachi' : $ports[$index % count($ports)];
        }

        return $ports[$index % count($ports)];
    }

    private function weight(string $body, int $cc): float
    {
        $bands = [
            'Hatchback' => [900, 1250],
            'Sedan' => [1250, 1750],
            'Crossover' => [1350, 1800],
            'SUV' => [1700, 2600],
            'Minivan' => [1500, 2200],
            'Station Wagon' => [1300, 1750],
            'Coupe' => [1350, 1900],
            'Pickup' => [1850, 2550],
            'Van' => [1400, 2200],
            'Truck' => [2000, 3000],
            'Convertible' => [1400, 1900],
        ];

        [$min, $max] = $bands[$body] ?? [1100, 1800];

        if ($cc === 660) {
            [$min, $max] = [700, 900];
        }

        return round($min + (mt_rand() / mt_getrandmax()) * ($max - $min), 2);
    }

    private function doors(string $body): int
    {
        return [
            'Hatchback' => 5, 'Sedan' => 4, 'Crossover' => 5, 'SUV' => 5, 'Minivan' => 5,
            'Station Wagon' => 5, 'Coupe' => 2, 'Pickup' => 4, 'Van' => 5, 'Truck' => 4,
            'Convertible' => 2,
        ][$body] ?? 5;
    }

    private function features(int $price, string $steering, string $action): array
    {
        $base = ['air_conditioning', 'abs', 'airbag', 'power_window', 'power_steering', 'central_locking', 'radio', 'power_mirror'];

        $premium = ['leather_seat', 'navigation', 'sunroof', 'push_start', 'keyless_entry', 'back_camera', 'alloy_wheels', 'side_airbag', 'fog_lights', 'dvd', 'body_kit', 'turbo', 'cd_player'];

        $economy = ['spare_tire', 'jack', 'wheel_spanner', 'rear_spoiler', 'cd_player'];

        $pool = $price >= 20000 ? $premium : $economy;
        shuffle($pool);

        $extra = array_slice($pool, 0, (int) max(4, min(11, round($price / 6000))));

        if ($steering === 'R') {
            $extra[] = 'one_owner';
            $extra[] = 'non_smoker';
        }

        $features = array_values(array_unique(array_intersect(
            array_merge($base, $extra),
            array_keys(config('global.features'))
        )));

        return $features;
    }

    /**
     * Homepage strips are sections holding a comma separated stock id list, and the
     * stock itself records the same sections in its `category` column.
     */
    private function assignSections(array $created): void
    {
        $byPrice = $created;
        usort($byPrice, fn ($a, $b) => $b['price'] <=> $a['price']);

        $byMileage = $created;
        usort($byMileage, fn ($a, $b) => $a['mileage'] <=> $b['mileage']);

        $available = array_values(array_filter($created, fn ($row) => $row['action'] === 'Available'));

        $members = [
            'new_arrivals' => array_column(array_slice($created, -10), 'id'),
            'best_deals' => array_column(array_slice($byPrice, 0, 10), 'id'),
            'new_deals' => array_column(array_slice($byMileage, 0, 8), 'id'),
            'discounts' => array_column(array_slice(array_reverse($available), 0, 8), 'id'),
        ];

        $sectionIds = Section::pluck('id', 'slug')->all();
        $stockSections = [];

        foreach ($members as $slug => $ids) {
            if (!isset($sectionIds[$slug])) {
                continue;
            }

            Section::where('id', $sectionIds[$slug])->update([
                'stocks' => implode(',', $ids),
                'updated_at' => now(),
            ]);

            foreach ($ids as $id) {
                $stockSections[$id][] = $sectionIds[$slug];
            }
        }

        foreach ($stockSections as $stockId => $sections) {
            Stock::withTrashed()->where('id', $stockId)->update(['category' => implode(',', $sections)]);
        }
    }
}
