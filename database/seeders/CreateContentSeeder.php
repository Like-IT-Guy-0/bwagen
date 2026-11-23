<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComments;
use App\Models\CommentsReply;
use App\Models\ContactForm;
use App\Models\Lead;
use App\Models\Make;
use App\Models\Newsletter;
use App\Models\User;
use App\Models\VModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CreateContentSeeder extends Seeder
{
    private const SEED = 20261122;

    private array $categories = [
        ['name' => 'Import Guides', 'description' => 'Step-by-step walkthroughs of sourcing, shipping and clearing an imported vehicle, including duty and landed-cost worked examples.'],
        ['name' => 'Buying Tips', 'description' => 'How to read auction sheets, judge condition and grade, and avoid the mistakes that cost buyers money.'],
        ['name' => 'Market News', 'description' => 'Auction volumes, price trends and the models moving fastest in the used import market.'],
        ['name' => 'Maintenance & Care', 'description' => 'Service schedules, hybrid battery health and keeping a Japanese-market car reliable on local roads.'],
        ['name' => 'Bwagen Updates', 'description' => 'Product releases and company news from the Bwagen team.'],
    ];

    /** [category, title, minutes ago, views, HTML body] */
    private array $blogs = [
        ['Import Guides', 'How to Calculate the Landed Cost of a Japanese Import', 42000, 4310,
            '<p>The sticker price on an auction listing is only the start. Landed cost is what you actually pay once the car stands on the tarmac at home, and buyers who budget from the FOB figure alone are the ones who end up stranded at the port.</p>'
            . '<p>Work in five layers on top of the FOB price:</p>'
            . '<ul><li><strong>Ocean freight</strong> - ro-ro is the cheapest and prices per meter of vehicle length; container shipping costs more but suits low-clearance and high-value cars.</li>'
            . '<li><strong>Marine insurance</strong> - usually a fraction of a percent of the invoice value, and never worth skipping.</li>'
            . '<li><strong>Customs duty and taxes</strong> - the dominant variable, driven by engine size, vehicle age at the year of manufacture and whether you qualify for a concession scheme.</li>'
            . '<li><strong>Port and agent charges</strong> - handling, terminal storage, customs agent fee and delivery order.</li>'
            . '<li><strong>Inland movement and registration</strong> - towing from the terminal, number plates and transfer of ownership.</li>'
            . '</ul>'
            . '<p>Engine capacity is the lever most buyers underestimate. A 1,500cc Aqua and a 2,700cc Prado sit in completely different duty brackets, so the cheaper-looking car in Japan is not automatically the cheaper car at home. Age is calculated on year of manufacture, not year of registration, which is why a 2015-registered 2013 build can fall into a worse slab than expected.</p>'
            . '<p>Build a margin of eight to ten percent on top of your estimate. Storage accrues daily once the vessel docks, and a single missing document can turn a two-week clearance into a two-month one.</p>'],
        ['Buying Tips', 'Reading a Japanese Auction Sheet Without Guessing', 36000, 3880,
            '<p>Every sheet is a compromise between what the seller admits and what the buyer wants to believe. Learning the vocabulary removes most of the guesswork.</p>'
            . '<p>The grade runs from <strong>S</strong> down through <strong>5</strong> and below, and it grades the interior separately from the exterior - a car shown as 4.5 B has a well-kept body and a slightly worn cabin. Below that, the numbers matter more than the letter: a honest 4 with a full service record beats a vague 4.5 with gaps.</p>'
            . '<p>Structure the sheet around four checks:</p>'
            . '<ul><li><strong>Repair history codes</strong> - written along the bottom. A single minor panel repair is normal on a seven-year-old car; two structural marks on the same side is a crash repair.</li>'
            . '<li><strong>Interior grade</strong> - smells, seat bolsters and pedal rubbers tell you more about real mileage than the odometer.</li>'
            . '<li><strong>Tyre and brake wear</strong> - original tyres on a car claiming 40,000km are plausible; worn discs at the same reading are not.</li>'
            . '<li><strong>Options listed</strong> - navigation, sunroof, leather and keyless entry change resale more than buyers expect.</li>'
            . '</ul>'
            . '<p>Then confirm the chassis number on the sheet against the plate in the engine bay photo. A mismatch, or a plate that has been repainted, is a hard stop regardless of how good the price looks.</p>'],
        ['Maintenance & Care', 'Hybrid Battery Health: What to Check Before You Buy', 29000, 5240,
            '<p>A used hybrid is only as good as its battery pack, and a replacement can cost more than the price gap between a hybrid and a petrol equivalent. Fortunately most of the story is visible before you commit.</p>'
            . '<p>Ask for a dealer scan of the pack: state of health, individual block voltages and any stored cooling faults. Cells that have drifted apart - more than roughly 0.05V between blocks - will keep throwing warnings even if the car drives fine today.</p>'
            . '<p>Then test the car cold. On the first few kilometres the engine should cycle on to charge and the SOC bars should move freely up and down. A gauge that sits pinned at full or empty is a protection mode, not a healthy pack. Listen for the inverter cooling pump; silence where you expect a hum usually means it has failed, and heat is what kills these batteries fastest.</p>'
            . '<ul><li>Idle in Drive with the air conditioning on for two minutes - the pack should accept and give charge.</li>'
            . '<li>Check the service book for battery ventilation cleaning, which dealers skip.</li>'
            . '<li>Confirm the regenerative braking responds normally downhill, without a warning light.</li>'
            . '</ul>'
            . '<p>Practical rule: a hybrid older than eight years with no documented battery check should be priced as if it needs a pack. If the seller will not fund the scan, walk away - the cars that fail this test are exactly the ones listed cheapest.</p>'],
        ['Market News', 'Why Kei Cars Keep the Used Import Market So Cheap', 23000, 2170,
            '<p>Japan builds more cars per year to a 660cc rule than most countries build in total, and that is the reason a N-BOX, Chiffon or Flair Crossover lands here for a fraction of a small car\'s price elsewhere.</p>'
            . '<p>Three forces create the supply. Kei vehicles are taxed and insured at the lowest tier, so ownership is cheap and turnover is fast. Fleet and lease contracts run three to four years, which floods the auctions with low-mileage examples at predictable intervals. And because the domestic market is enormous, rebuild and parts economics keep every generation serviceable long after it stops being fashionable.</p>'
            . '<p>Demand from Pakistan, Sri Lanka, Bangladesh and East Africa has responded exactly as you would expect: prices for 2017-2019 kei hatchbacks have firmed at auction while the yen has been weak, and the window between a strong auction result and a weak currency is where buyers make their margin.</p>'
            . '<p>The caveats are real too. Cabin width is fixed by regulation, motorway overtaking on 660cc is deliberate rather than casual, and a kei car tuned for city stop-start does not enjoy a loaded hill climb. For a second city car they remain the cheapest way to buy reliability; for a sole family vehicle, look at a 1,500cc hatchback instead.</p>'],
        ['Buying Tips', 'Toyota Aqua or Honda Fit: Which Compact Hybrid Fits You', 17000, 3390,
            '<p>These two dominate the entry end of the import market, and the choice comes down to how you actually drive rather than which brochure is better.</p>'
            . '<p>The Aqua wins on fuel. Its 1.5-litre THS-II setup returns real-world economy that the Fit\'s smaller engine cannot match in traffic, it is quieter at a steady cruise and the resale market understands it. Where it gives ground is cargo discipline: the battery under the boot floor eats depth, and the rear seat does not fold as flat as Honda manages.</p>'
            . '<p>The Fit wins on usability. Honda\'s fuel-tank-under-seat layout leaves a genuinely flat load bay with the Magic Seat positions, the driving position suits taller people, and the chassis feels more composed on a broken surface. Economy is still excellent, just not class-leading.</p>'
            . '<ul><li><strong>Sitting in traffic most days:</strong> Aqua.</li>'
            . '<li><strong>Carrying luggage, prams or stock:</strong> Fit.</li>'
            . '<li><strong>Keeping the car eight years:</strong> check both packs, but the Fit is simpler to live with once it is out of warranty.</li>'
            . '</ul>'
            . '<p>Price them on landed cost, not FOB. At the entry level the two are usually within a few hundred dollars of each other in Japan, so duty slabs and freight quotes decide the winner.</p>'],
        ['Import Guides', 'Clearing a Vehicle at Karachi Port: Documents and Timeline', 12500, 6120,
            '<p>Clearance is a paperwork exercise with a car attached. Have the file complete before the vessel arrives and the process takes days; chase a single missing page and it takes weeks of storage charges.</p>'
            . '<p>The mandatory set:</p>'
            . '<ul><li><strong>Original Bill of Lading</strong>, endorsed to you or to your bank if the purchase was financed.</li>'
            . '<li><strong>Commercial invoice and packing list</strong> matching the FOB figure declared.</li>'
            . '<li><strong>Export certificate</strong> from Japan, showing the chassis number, engine number and that the car was deregistered.</li>'
            . '<li><strong>Insurance certificate</strong> for the ocean leg.</li>'
            . '<li><strong>CNIC or passport copy</strong>, plus the concession documents if you are importing under a relief scheme.</li>'
            . '<li><strong>Valuation and duty challans</strong> generated by the appraising officer.</li>'
            . '</ul>'
            . '<p>The sequence after discharge is: manifest entry, appraisal and valuation, duty payment, terminal release order, gate pass, then towing out. Most delays sit in appraisal, because the declared model, variant and year must reconcile with the chassis plate exactly. A 2015 build listed as 2016 will be re-appraised at the older, less favourable rate, and the file goes back into the queue.</p>'
            . '<p>Budget for the terminal\'s free storage window and get a delivery order raised the day duty is paid. Photograph the car at the gate - any damage sustained while it sat in the yard is far easier to claim for while it is still on terminal ground.</p>'],
        ['Buying Tips', 'Seven Signs a Cheap Import Was Flood Damaged', 9200, 4870,
            '<p>Every auction season produces a batch of cars that were written off by typhoon or flood water and repaired well enough to photograph. They are cheap for a reason, and the cost shows up later as electrical faults that no workshop can pin down.</p>'
            . '<p>Look for:</p>'
            . '<ul><li><strong>A musty smell</strong> with an air freshener sitting on top of the dashboard.</li>'
            . '<li><strong>Mud or silt</strong> in the spare-wheel well, under the seat rails, behind the fuse box cover and inside the airbox.</li>'
            . '<li><strong>Fogging</strong> inside headlamps, tail lamps or the instrument cluster on a car with no accident history.</li>'
            . '<li><strong>Corrosion</strong> on bare metal brackets, seatbelt anchors or the earth straps under the bonnet.</li>'
            . '<li><strong>Replacement carpet</strong> that does not match the trim level, or underlay that feels damp.</li>'
            . '<li><strong>Intermittent warnings</strong> - reverse sensors, airbag light, infotainment reboots - which cluster together after water ingress.</li>'
            . '<li><strong>A rust-line seam</strong> along the inner wings or the spare-wheel pan where paint has been touched up.</li>'
            . '</ul>'
            . '<p>Cross-check the auction sheet. A genuine flood car is usually bought through a salvage channel, so ask for the sheet number and verify the grade and mileage were recorded - a listing that cannot produce one is telling you something.</p>'],
        ['Market News', 'Prado 150 or Fortuner: The Value Case for a Used 4x4', 6400, 2960,
            '<p>Both trucks share Toyota\'s ladder-frame thinking, but they price very differently once duty and age enter the calculation - and the gap has widened this season.</p>'
            . '<p>The Prado 150 carries the higher initial cost and keeps it. Its coil-sprung rear axle, wider cabin and stronger braking make it the better long-distance vehicle, and buyers at auction pay for that refinement in a way that holds across resale cycles. Expect the 2.7 to work hard with a full load; the 4.0 is the version to keep if you tow.</p>'
            . '<p>The Fortuner is the rational purchase. It is cheaper to buy, cheaper to duty at the same age, and its leaf-sprung rear carries weight that would flatten a Prado. Body-on-frame durability is broadly the same. What you give up is cabin quiet, ride composure empty, and the impression of status that lets a dealer add a margin.</p>'
            . '<p>Run the numbers on a three-year hold. In most markets the Prado recovers more of its cost on exit, which erases much of the entry premium. If you plan to keep the vehicle to ten years, the Fortuner\'s lower purchase price is simply better spent on tyres, suspension refresh and maintenance.</p>'],
        ['Maintenance & Care', 'The First 1,000km After Your Import Arrives', 2600, 1480,
            '<p>A car that has just travelled eight thousand kilometres by sea and sat on a terminal for two weeks needs a short settling period before it goes back to normal duty.</p>'
            . '<p>Start with fluids: engine oil, coolant, brake fluid and, on higher-mileage examples, the transmission fluid. Salt air and a long static voyage are unkind to brake fluid in particular, and a bleed costs very little. Check tyre pressures against the door placard, not what the yard set them to, and inspect the spare and the jack since neither has been looked at in years.</p>'
            . '<p>Then walk the car with the engine running. Listen for belt chirp on cold start, feel for a pulling handbrake, run every electrical accessory once, and confirm the air conditioning reaches temperature quickly - a condenser that sat open to a port environment may need cleaning before it performs.</p>'
            . '<ul><li>Reset the service interval so the next owner can see real history.</li>'
            . '<li>Rinse the underbody within the first month to remove road and terminal salt.</li>'
            . '<li>Keep the export certificate, invoice and bill of lading in one folder for resale.</li>'
            . '</ul>'
            . '<p>Book a proper service at the 1,000km mark rather than waiting for the domestic schedule. Nothing else you can do in that first month protects a warranty claim or a resale price as cheaply.</p>'],
        ['Bwagen Updates', 'Live Landed-Cost Estimates Are Now on Every Listing', 700, 820,
            '<p>Every stock page now shows an estimated landed cost next to the FOB price, calculated from the destination port you choose instead of a generic percentage.</p>'
            . '<p>The estimate combines current ocean freight for the vehicle\'s length, marine insurance, the duty slab for its engine capacity and year of manufacture, and typical terminal and agent charges for that port. Freight and duty tables are refreshed monthly, and the calculation is shown with its assumptions so you can see exactly what moved the number.</p>'
            . '<p>Treat it as a planning tool with a stated margin rather than a quotation. Where a real difference exists - a concession scheme, an unusual variant, or a vehicle imported under a personal allowance - the listing team will confirm the correct figure. Ask for a quote on any stock and the estimate carries straight through to the paperwork.</p>'
            . '<p>Send corrections to the duty tables through the contact form; the ones buyers flag are the fastest route to keeping these numbers honest.</p>'],
    ];

    private array $commenters = [
        ['Bilal Ahmed', 'bilal.ahmed92@example.com', 'Karachi'],
        ['Ayesha Khan', 'ayesha.khan@example.com', 'Lahore'],
        ['Usman Tariq', 'usman.tariq@example.com', 'Islamabad'],
        ['Daniyal Raza', 'd.raza@harborline.example', 'Karachi'],
        ['Hina Sheikh', 'hina.sheikh@example.com', 'Multan'],
        ['Faisal Mehmood', 'faisalm@example.com', 'Faisalabad'],
        ['Zainab Farooq', 'zainab.farooq@example.com', 'Rawalpindi'],
        ['Hamza Iqbal', 'hamza.iqbal@swiftmotors.example', 'Sialkot'],
        ['Nadia Pervez', 'nadia.pervez@example.com', 'Peshawar'],
        ['Imran Yousaf', 'imran.yousaf@example.com', 'Hyderabad'],
        ['Kashif Mahmood', 'kashif.m@portcity.example', 'Karachi'],
        ['Sana Ullah', 'sana.ullah@example.com', 'Quetta'],
    ];

    private array $supportReplies = [
        'Thank you for the detailed question. Send us the auction sheet number and we will verify the grade and mileage against the auction house record before you commit.',
        'Good observation - that figure is the current monthly table. Duty is appraised on year of manufacture, so the exact slab depends on the plate in the engine bay. Share the chassis number and we will rework it.',
        'Appreciate you raising this. We only publish stock where the export certificate and chassis photos reconcile, and we will double-check this listing.',
        'That is the right call for a car of that age. Ask the workshop for a printed pack-health scan before payment, and keep it with the file for resale.',
        'Thanks for reading. We have added that point to the guide so the timeline reflects the current terminal process.',
    ];

    public function run(): void
    {
        mt_srand(self::SEED);

        $this->adminId = User::where('email', 'admin@gmail.com')->value('id');

        $this->seedBlogs();
        $this->seedComments();
        $this->seedLeads();
        $this->seedContactForms();
        $this->seedNewsletters();
    }

    private ?string $adminId = null;

    private function seedBlogs(): void
    {
        if (Blog::count() > 0) {
            $this->command?->warn('Blogs already present, skipping.');

            return;
        }

        $categoryIds = [];

        foreach ($this->categories as $category) {
            $categoryIds[$category['name']] = BlogCategory::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description'], 'status' => 1, 'created_by' => $this->adminId]
            )->id;
        }

        $images = $this->blogImages();

        foreach ($this->blogs as $i => [$category, $title, $minutesAgo, $views, $content]) {
            $publishedAt = now()->subMinutes($minutesAgo);

            Blog::create([
                'category_id' => $categoryIds[$category],
                'title' => $title,
                'slug' => strtolower(str_replace(' ', '-', $title)),
                'image' => $images[$i % count($images)],
                'content' => $content,
                'views' => $views,
                'status' => 1,
                'created_by' => $this->adminId,
                'created_at' => $publishedAt,
                'updated_at' => $publishedAt->copy()->addHours(mt_rand(1, 48)),
            ]);
        }
    }

    private function seedComments(): void
    {
        if (BlogComments::count() > 0) {
            $this->command?->warn('Blog comments already present, skipping.');

            return;
        }

        $questions = [
            'Does the estimate include the agent fee at the terminal, or is that billed separately?',
            'I bought a 2018 example last month and the mileage on the sheet matched the car exactly. Great guidance.',
            'Please add a worked example for a 2,000cc SUV, the tables only cover cars under 1,500cc here.',
            'What is the safest way to verify the chassis number matches the export certificate before payment?',
            'My appraisal came out higher than the estimate shown. Is there a way to challenge the valuation?',
            'Useful read. How often are the freight tables refreshed?',
            'The salt damage point is important - I found corrosion on three brackets of a car I inspected last week.',
            'Would you recommend container shipping for a low-clearance coupe, or is ro-ro fine if it is strapped properly?',
            'Any guidance on hybrids that have sat on a terminal for six weeks before clearance?',
            'Booked a Prado through this process last year, cleared in four days. Paperwork really is everything.',
        ];

        foreach (Blog::orderBy('created_at', 'desc')->get() as $blogIndex => $blog) {
            $count = mt_rand(2, 5);

            for ($i = 0; $i < $count; $i++) {
                [$name, $email, $city] = $this->commenters[($blogIndex * 3 + $i) % count($this->commenters)];

                $postedAt = $blog->created_at->copy()
                    ->addDays(mt_rand(1, 40))
                    ->addMinutes(mt_rand(5, 1400));

                if ($postedAt->isFuture()) {
                    $postedAt = now()->subHours(mt_rand(1, 300));
                }

                $comment = BlogComments::create([
                    'blog_id' => $blog->id,
                    'name' => $name,
                    'email' => $email,
                    'website' => $i === 2 ? 'https://example.com/motors-' . strtolower($city) : null,
                    'content' => $questions[($blogIndex + $i * 2) % count($questions)]
                        . ($i === 1 ? ' Sent from ' . $city . '.' : ''),
                    'status' => 1,
                    'created_at' => $postedAt,
                    'updated_at' => $postedAt,
                ]);

                if ($i % 2 === 0) {
                    $repliedAt = $postedAt->copy()->addHours(mt_rand(3, 60));

                    if ($repliedAt->isFuture()) {
                        $repliedAt = now()->subHour();
                    }

                    CommentsReply::create([
                        'comment_id' => $comment->id,
                        'name' => 'Bwagen Support',
                        'email' => 'support@bwagen.test',
                        'content' => $this->supportReplies[($blogIndex + $i) % count($this->supportReplies)],
                        'status' => 1,
                        'created_at' => $repliedAt,
                        'updated_at' => $repliedAt,
                    ]);
                }
            }
        }
    }

    private function seedLeads(): void
    {
        if (Lead::count() > 0) {
            $this->command?->warn('Leads already present, skipping.');

            return;
        }

        $routes = [
            ['Pakistan', 'Karachi Port', 'Plot 42, Sultanabad Industrial Area', 'Karachi'],
            ['Pakistan', 'Port Qasim', 'House 17-B, Street 9, DHA Phase 5', 'Karachi'],
            ['Pakistan', 'Karachi Port', '220 MB, Gulberg III', 'Lahore'],
            ['Pakistan', 'Port Qasim', 'Chak 251 NB, Bajher Road', 'Faisalabad'],
            ['UAE', 'Jebel Ali', 'Warehouse 12, Al Quoz Industrial Area 3', 'Dubai'],
            ['Saudi Arabia', 'Jeddah Islamic Port', 'Plot 8, Al Salamah District', 'Jeddah'],
            ['Bangladesh', 'Chattogram Port', 'House 34, Road 11, Banani', 'Dhaka'],
            ['Sri Lanka', 'Colombo Port', 'No. 61, Galle Road', 'Colombo'],
            ['Kenya', 'Mombasa Port', 'Kilimani Mews, Argwings Kodhek Road', 'Nairobi'],
            ['Pakistan', 'Karachi Port', 'House 5, Sector 11-A, North Karachi', 'Karachi'],
            ['Oman', 'Sohar Port', 'Al Khuwair Business Complex', 'Muscat'],
            ['Afghanistan', 'Torkham Border', 'District 6, Wazir Akbar Khan', 'Kabul'],
        ];

        $names = [
            'Tariq Saeed', 'Mehwish Alam', 'Arslan Baig', 'Rabia Nawaz', 'Naveed Akhtar', 'Sadia Kamal',
            'Junaid Siddiqui', 'Amir Hayat', 'Farhan Aslam', 'Mahnoor Baig', 'Rehan Qureshi', 'Zubair Anwar',
            'Saima Aslam', 'Bilal Chaudhry', 'Owais Ahmed', 'Nimra Shahzad', 'Adnan Rauf', 'Shahzaib Khan',
        ];

        $comments = [
            'Looking for a 2018-2019 hybrid under 40,000km. Please send the landed cost and the earliest vessel.',
            'Need two Aqua units for resale, please advise the batch price and the current freight rate.',
            'Interested in a Prado with low mileage. Can you arrange a pre-purchase inspection before bidding?',
            'First import for personal use. I need the full duty breakdown before I commit.',
            'Please quote a kei hatchback with automatic and sunroof, budget is tight on the landed figure.',
            'Do you handle clearance myself or must I appoint my own agent at the port?',
            'Require a double-cab pickup for site use, diesel and 4WD preferred.',
            'Can you ship a container with two cars to reduce per-unit freight?',
            'Send me the auction sheets for anything graded 4.5 and above in the 1,500cc bracket.',
            'Need an estimate for a 7-seater SUV, delivery before the end of next month.',
        ];

        foreach ($names as $i => $name) {
            [$country, $port, $address, $city] = $routes[$i % count($routes)];
            $submittedAt = now()->subDays($i * 4 + mt_rand(0, 3))->subHours(mt_rand(0, 23));

            Lead::create([
                'name' => trim($name),
                'email' => strtolower(preg_replace('/[^a-z]/i', '', explode(' ', trim($name))[0]))
                    . '.' . strtolower(preg_replace('/[^a-z]/i', '', explode(' ', trim($name))[1] ?? 'buyer'))
                    . ($i % 4 === 0 ? $i : '') . '@example.com',
                'phone' => '+92-3' . mt_rand(0, 9) . mt_rand(1000000, 9999999),
                'destination_country' => $country,
                'destination_port' => $port,
                'address' => $address,
                'city' => $city,
                'comments' => $comments[$i % count($comments)],
                'status' => $i % 5 === 0 ? 0 : 1,
                'created_by' => $this->adminId,
                'created_at' => $submittedAt,
                'updated_at' => $submittedAt,
            ]);
        }
    }

    private function seedContactForms(): void
    {
        if (ContactForm::count() > 0) {
            $this->command?->warn('Contact form entries already present, skipping.');

            return;
        }

        $messages = [
            'I saw the Pearl White Voxy on the site. Is that price still FOB, and how soon can it ship?',
            'Please confirm whether the Prado TZ-G has a documented service history from Japan.',
            'Do you offer assistance with a concession import for an overseas Pakistani?',
            'Can you send more interior photographs of the Honda Vezel Hybrid Z?',
            'I need a quote for three March units for a rental fleet in Lahore.',
            'Is the Lexus LX 570 already cleared at Karachi or still on water?',
            'What warranty or return window applies to auction purchases?',
            'Please advise the difference between the two Sienta listings you have, one is marked Arrived.',
            'Looking for a manual RX-8, I understand they are rare at auction. Any chance of sourcing one?',
            'Do you arrange door delivery from the port, or do I need my own transporter?',
            'The Tesla Model 3 on your listings page is LHD - can it be registered here without extra inspection?',
            'Requesting a callback about the Fortuner GR-S, I am available after 6pm.',
            'Your landed-cost estimate for the Aqua matched my agent almost exactly. Very useful tool.',
            'Can you hold the N-BOX Custom for 48 hours while I transfer funds?',
        ];

        $enquirers = [
            'Asad Ullah', 'Hira Shahid', 'Kamran Lashari', 'Maliha Rehman', 'Saad Bin Tariq',
            'Waleed Anjum', 'Rida Fatima', 'Shoaib Dilawar', 'Humaira Sheikh', 'Talha Masood',
            'Zeeshan Haider', 'Alina Javed', 'Noman Siddiq', 'Irfan Begh',
        ];

        $makes = Make::pluck('id', 'name')->all();
        $models = VModel::with('make:id,name')->get()->keyBy('id');

        foreach ($enquirers as $i => $name) {
            $model = $models->values()->all()[($i * 7) % $models->count()];
            $makeName = $model->make->name ?? null;

            $submittedAt = now()->subDays($i * 3 + mt_rand(0, 2))->subHours(mt_rand(0, 23));
            $parts = preg_split('/\s+/', $name);

            ContactForm::create([
                'name' => $name,
                'email' => strtolower($parts[0]) . '.' . strtolower($parts[1]) . '@example.com',
                'phone' => '03' . mt_rand(0, 9) . '-' . mt_rand(1000000, 9999999),
                'make_id' => $makeName ? ($makes[$makeName] ?? null) : null,
                'model_id' => $model->id,
                'package_id' => null,
                'message' => $messages[$i % count($messages)],
                'status' => $i % 4 === 0 ? 0 : 1,
                'created_by' => $this->adminId,
                'created_at' => $submittedAt,
                'updated_at' => $submittedAt,
            ]);
        }
    }

    private function seedNewsletters(): void
    {
        if (Newsletter::count() > 0) {
            $this->command?->warn('Newsletter subscribers already present, skipping.');

            return;
        }

        $emails = [
            'fleet.desk@portcity.example', 'a.brival@swiftmotors.example', 'carspot.pk@gmaillike.example',
            'mohsin.trading@example.com', 'haroon.aswat@example.com', 'naila.k@domainhouse.example',
            'buyers.cell@example.com', 'reaz.auto@example.com', 'saquib.nishat@example.com',
            'hadiimports@example.com', 'karachi.motors@example.com', 'zeeshan.bikes@example.com',
            'alcock.trading@example.com', 'sara.homes@example.com', 'yousuf.enterprises@example.com',
            'gwadar.gateway@example.com', 'lahore.autos@example.com', 'multimotors@example.com',
            'faisal.trade@example.com', 'sialkot.motors@example.com', 'bahawalpur.autos@example.com',
            'abbottabad.cars@example.com', 'gujranwala.motors@example.com', 'sargodha.trades@example.com',
            'sukkur.autos@example.com', 'larkana.motors@example.com', 'mirpur.autos@example.com',
            'mardan.motors@example.com', 'thatta.cars@example.com', 'hub.cars@example.com',
        ];

        foreach ($emails as $i => $email) {
            $joinedAt = now()->subDays($i * 6 + mt_rand(0, 5))->subHours(mt_rand(0, 23));

            Newsletter::firstOrCreate(
                ['email' => $email],
                ['status' => 1, 'created_by' => $this->adminId, 'created_at' => $joinedAt, 'updated_at' => $joinedAt]
            );
        }
    }

    private function blogImages(): array
    {
        $images = array_values(array_map(
            fn ($file) => $file->getFilename(),
            File::files(public_path('uploads/blog/images'))
        ));

        if (!$images) {
            return ['placeholder.jpg'];
        }

        sort($images);

        // The cover images are distinct; a duplicated filename is the same photo and can fill the tail.
        return $images;
    }
}
