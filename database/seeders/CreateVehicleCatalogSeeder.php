<?php

namespace Database\Seeders;

use App\Models\Make;
use App\Models\Package;
use App\Models\User;
use App\Models\VModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CreateVehicleCatalogSeeder extends Seeder
{
    /**
     * make => [logo keyword found in public/uploads/make/images, models => packages].
     * The logo is matched by fragment because upload filenames carry a timestamp prefix.
     */
    private array $catalog = [
        'Toyota' => ['logo' => 'logo-toyota', 'models' => [
            'Aqua' => ['S', 'G', 'L', 'X-Urban Edition'],
            'Land Cruiser Prado' => ['TX-L', 'TZ-G', 'VX 4.0', 'GR Sport'],
            'Vitz' => ['1.0 F', '1.3 F', '1.5 X "U Package"'],
            'Corolla Axio' => ['X', '1.5 X', 'Hybrid G "A Selection"'],
            'Prius Alpha' => ['A', 'S', 'G "Touring Edition"'],
            'Hiace' => ['DX Crew Van', 'GL Cabin Van', 'Super GL "Dark Prime"'],
            'Hilux' => ['Z Grade', 'LN167 "King Cab"', 'Revo G "Double Cab"'],
            'Alphard' => ['2.5 SC "Executive Lounge"', '2.5 S "C Type"', '3.5 SC Package'],
            'Sienta' => ['X', 'G', 'Hybrid G'],
            'Raize' => ['G "Turbo"', 'Z "Turbo"', 'R'],
            'Noah' => ['Si WxB', "X 'Si WxB Grade'", 'Hybrid Si'],
            'Voxy' => ['Zi G "TSS"', 'Hybrid ZR', 'S-G'],
            'Fortuner' => ['2.7 GR-S', '2.4 GD-6', '2.8 VRZ'],
            'Harrier' => ['Premiere "Elegance"', 'Hybrid Premium', 'S "Leather Package"'],
        ]],
        'Nissan' => ['logo' => 'logo-nissan', 'models' => [
            'Note' => ['S', 'X', 'MEDALIST', 'e-POWER A'],
            'Serena' => ['Highway Star', 'XV "Aero"', 'e-POWER Highway Star V'],
            'Leaf' => ['S', 'X', 'e+ "Grade UP"'],
            'X-Trail' => ['20X', 'HIGHWAY STAR GT', 'DIG-T X "ProPILOT"'],
            'March' => ['13S "Justima"', '12S', 'M "Autech"'],
            'Elgrand' => ['Rider "Highway Star"', '25XG Rider "Premium Chrome"'],
            'Kicks' => ['HR15DD X', 'e-POWER A'],
            'Rogue' => ['S', 'SV', 'SL'],
            'NP300 Navara' => ['DX', 'SL', 'PRO-4X Warrior'],
            'Qashqai' => ['20X "Pure"', 'X "Autech Sport"'],
            'Skyline' => ['GT "40th Anniversary"', '400R'],
        ]],
        'Honda' => ['logo' => 'logo-honda', 'models' => [
            'Vezel' => ['Hybrid X', 'Hybrid Z', 'RS', 'G "Honda Sensing"'],
            'Fit' => ['13G "Honda Sensing"', 'Basic', 'Crosstar "Hybrid"'],
            'Grace' => ['EX', 'Hybrid GX "Honda Sensing"'],
            'Freed' => ['Basis "Air Hybrid"', 'SPADA', 'Modulo X'],
            'Step WGN' => ['Air "Spada"', 'Absolute', 'Sparkless "G"'],
            'Civic' => ['1.5 Turbo Touring', 'LX', 'EX-L'],
            'HR-V' => ['LX', 'EX-L', 'Sport'],
            'N-BOX' => ['Custom L "Turbo"', 'EX', 'Coco "Style+"'],
            'Accord' => ['EX-L "Touring"', 'Hybrid "e:HEV EX"'],
            'Shuttle' => ['Hybrid EX', 'G "Honda Sensing"'],
            'Odyssey' => ['Absolute "Edition Black"', 'Hybrid "Elegance Edition"'],
        ]],
        'Mazda' => ['logo' => 'logo-mazda', 'models' => [
            'Demio' => ['13S "Touring"', '15S "Proactive"', 'XD "Touring L Package"'],
            'Axela' => ['20S "Touring"', '15S "Body Style"', 'XD "L Package"'],
            'CX-3' => ['13S "Touring"', '20S "L Package"', 'XD "Touring"'],
            'CX-5' => ['20S "Package Level 2"', 'XD "Sports L Package"', '25S "L Package"'],
            'RX-8' => ['Type S "Spirit R"', 'Type RS'],
            'Flair Crossover' => ['XS "Turbo"', 'HT', 'XG "Smart Assist"'],
            'Atenza' => ['20S "L Package"', 'XD "L Package"'],
            'BT-50' => ['XE', 'XDR "Hi-Racer"', 'Freestyle Cab "GL"'],
            'Biante' => ['20S "Aerotourer"', 'Hybrid "M"'],
            'Premacy' => ['20C "Touring"', 'XD "Touring"'],
        ]],
        'Subaru' => ['logo' => 'logo-subaru', 'models' => [
            'Forester' => ['2.0i-L', 'SKIT', 'X-BREAK', 'Advanced Tourer'],
            'Impreza' => ['1.6i-L "Sport"', 'G4 1.6i-L', 'WRX STI "S209"'],
            'Crosstrek' => ['1.6i-L', 'e-BOXER "G41 Said"'],
            'Levorg' => ['1.6 GT-HS "DIT"', 'STI Sport "R"'],
            'Legacy' => ['2.5i "Limited"', 'Outback "X-Break"'],
            'Chiffon' => ['C "EX"', 'Custom "HG"'],
            'Pleo Plus' => ['Custom RS "Stile"', 'L'],
            'Outback' => ['2.5i "Limited"', 'XT-D "B9"'],
            'Tribeca' => ['3.6R "Executive"', '2.5 "S Package"'],
        ]],
        'BMW' => ['logo' => 'logo-bmw', 'models' => [
            'X1' => ['sDrive18i "xLine"', 'sDrive20i "M Sport"'],
            'X3' => ['xDrive20i "M Sport"', 'xDrive30i "Luxury Line"'],
            'X5' => ['xDrive40i "M Sport"', 'xDrive30d "Luxury Line"', 'M50i'],
            'X6' => ['xDrive40i "M Sport"', 'M50d'],
            '320i' => ['Advantage', 'Sport Line', 'M Sport'],
            '520i' => ['Luxury Line', 'M Sport'],
            '740Li' => ['Pure Excellence', 'M Sport'],
            '420i' => ['Gran Coupe "Luxury Line"', 'Coupe "Sport"'],
            'i4' => ['eDrive40', 'M50'],
        ]],
        'Lexus' => ['logo' => 'lexus-logo', 'models' => [
            'RX 300' => ['"Version L"', '"F SPORT"', '"Executive Package"'],
            'RX 450h' => ['"Version L"', '"F SPORT"'],
            'LX 570' => ['Super Luxury', '"Version Black"'],
            'IS 250' => ['"F SPORT"', '"Advantage"'],
            'NX 300' => ['"Version Z"', '"F SPORT"', '"Aerial"'],
            'ES 300h' => ['"Exclusive Line"', 'Luxury'],
            'LM 300h' => ['7-Seater "Executive"', '4-Seater "Royal Lounge"'],
            'UX 250h' => ['"F SPORT"', '"Version C"'],
            'CT 200h' => ['"Late Model"', '"F SPORT"'],
        ]],
        'Mitsubishi' => ['logo' => 'Mitsubishi_motors_new_logo', 'models' => [
            'Outlander' => ['2.0 G "Navi Package"', '2.4 G "Premium"', 'PHEV "G Navi"'],
            'eK Wagon' => ['"T"', '"Custom M"', '"Eclipse"'],
            'Delica D:5' => ['M "Black Package"', '"Power Gate Custom"'],
            'Xpander' => ['Ultimate', 'Sport', 'Cross'],
            'L200' => ['KG "Power Plus"', 'Scaborough "GLX"'],
            'Mirage' => ['M', 'G', 'A'],
            'Pajero' => ['V50 Wagon "Mid"', 'V80 "Gear"'],
            'RVR' => ['G', 'Sport Gear', 'Hybrid "M"'],
            'Triton' => ['GLS', 'Athlete', 'Baron'],
        ]],
        'Tesla' => ['logo' => 'Tesla_Motors', 'models' => [
            'Model 3' => ['Standard Range Plus', 'Long Range', 'Performance'],
            'Model Y' => ['Long Range', 'Performance'],
            'Model S' => ['Long Range', 'Plaid'],
            'Model X' => ['Long Range', 'Plaid'],
        ]],
        'Ford' => ['logo' => 'logo-ford', 'models' => [
            'Ranger' => ['XLT "Wildtrak"', 'Limited', 'FX4'],
            'Escape' => ['Titanium', 'SE "Sport"'],
            'Everest' => ['Titanium+', 'Sport', 'Trend'],
            'Mustang' => ['GT "Premium"', 'EcoBoost "50 Years"'],
            'EcoSport' => ['Trend', 'Titanium'],
            'F-150' => ['Lariat "SuperCrew"', 'XLT "SuperCrew"'],
            'Explorer' => ['Limited', 'Sport'],
            'Focus' => ['1.6 Ti-VCT "Sport"', 'Trends Hatch'],
        ]],
        'Volvo' => ['logo' => 'volvo-emblem', 'models' => [
            'XC60' => ['T5 "Inscription"', 'D4 "R-Design"', 'B5 "Plus Dark"'],
            'XC90' => ['T6 "Inscription"', 'D5 AWD "Momentum"'],
            'XC40' => ['T4 AWD "R-Design"', 'Recharge "Plus"'],
            'S60' => ['T5 "R-Design"', 'B4 "Inscription"'],
            'S90' => ['T6 "Inscription"', 'B5 "Ultimate"'],
            'V40' => ['D2 "Kinetic"', 'T4 "Cross Country"'],
        ]],
        'Jeep' => ['logo' => 'Jeep-Logo', 'models' => [
            'Wrangler' => ['Sahara "Unlimited"', 'Rubicon', 'Sport S'],
            'Grand Cherokee' => ['Laredo', 'Limited', '"Summit Reserve"'],
            'Compass' => ['Limited', '"Altitude"', '"Trailhawk"'],
            'Renegade' => ['Longitude', '"Trailhawk"'],
            'Cherokee' => ['Limited', '"Trailhawk"'],
            'Gladiator' => ['Overland', 'Rubicon'],
        ]],
        'Hummer' => ['logo' => 'Hummer_Logo', 'models' => [
            'H2' => ['6.2 AWD "Luxury"', '6.2 AWD "Saturn Edition"'],
            'H3' => ['3.7 AWD', '"Alpha" 5.3'],
        ]],
        'Land Rover' => ['logo' => 'land_rover_PNG39', 'models' => [
            'Range Rover Sport' => ['"HSE Dynamic"', '"Autobiography Dynamic"'],
            'Range Rover' => ['"Vogue SE"', '"Autobiography"'],
            'Discovery 4' => ['SE', '"HSE Luxury"'],
            'Discovery Sport' => ['"Pure"', '"HSE Luxury"'],
            'Evoque' => ['"Pure"', '"Dynamic"', '"Autobiography"'],
            'Defender' => ['110 "SE"', '90 "Hard Top"'],
            'Freelander 2' => ['S', '"SE"'],
        ]],
        'Cadillac' => ['logo' => 'Cadillac-logo', 'models' => [
            'Escalade' => ['"Premium Luxury"', '"Platinum"'],
            'Escalade ESV' => ['"Sport"', '"Premium Luxury"'],
            'CT5' => ['Luxury', '"Sport"', '"Premium Luxury"'],
            'XT5' => ['Premium Luxury', '"Platinum"'],
            'ATS' => ['3.6L "Premium"', '"V-Series"'],
        ]],
    ];

    private ?string $adminId = null;

    public function run(): void
    {
        $this->adminId = User::where('email', 'admin@gmail.com')->value('id');

        foreach ($this->catalog as $makeName => $makeData) {
            $make = Make::firstOrCreate(
                ['name' => $makeName],
                ['logo' => $this->logoFor($makeData['logo']), 'status' => 1, 'created_by' => $this->adminId]
            );

            foreach ($makeData['models'] as $modelName => $packages) {
                $model = VModel::firstOrCreate(
                    ['make_id' => $make->id, 'name' => $modelName],
                    ['status' => 1, 'created_by' => $this->adminId]
                );

                foreach ($packages as $package) {
                    Package::firstOrCreate(
                        ['model_id' => $model->id, 'name' => $package],
                        ['make_id' => $make->id, 'status' => 1, 'created_by' => $this->adminId]
                    );
                }
            }
        }
    }

    /**
     * Resolve an uploaded logo filename from a keyword, or null when the file is absent.
     */
    private function logoFor(string $keyword): ?string
    {
        static $logos = null;

        if ($logos === null) {
            $logos = File::files(public_path('uploads/make/images'));
        }

        foreach ($logos as $file) {
            if (mb_stripos($file->getFilename(), $keyword) !== false) {
                return $file->getFilename();
            }
        }

        return null;
    }
}
