<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(404) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sporeshieldremediation.com'],
            [
                'name' => 'Lena Ortiz',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@sporeshieldremediation.com'],
            [
                'name' => 'Derek Quinn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'SporeShield Remediation',
            'company_phone' => '(404) 555-0192',
            'company_email' => 'hello@sporeshieldremediation.com',
            'whatsapp' => '14045550192',
            'service_area' => 'Atlanta, GA & metro',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Moisture / IR Inspection', 'sku' => 'MLD-IR-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'HEPA Air Scrubber (day)', 'sku' => 'MLD-AS-1', 'category' => 'equipment', 'unit_cost' => 22, 'unit_price' => 85, 'stock_qty' => 18],
            ['name' => 'Containment Setup (zone)', 'sku' => 'MLD-CT-1', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Mold Remediation Labor (hour)', 'sku' => 'MLD-CL-1', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Dehumidifier (day)', 'sku' => 'MLD-DH-1', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 75, 'stock_qty' => 14],
            ['name' => 'Antimicrobial Treatment (room)', 'sku' => 'MLD-AM-1', 'category' => 'supplies', 'unit_cost' => 24, 'unit_price' => 90, 'stock_qty' => 80],
            ['name' => 'PPE Kit (crew/day)', 'sku' => 'MLD-PPE-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Clearance Coordination Fee', 'sku' => 'MLD-CLX-1', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Brooks', 'email' => 'maya@example.com', 'phone' => '(404) 555-4401', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30309', 'address' => '1180 Peachtree St NE'],
            ['name' => 'Jonah Hale', 'email' => 'jonah@midtownbuilds.com', 'phone' => '(404) 555-4410', 'company' => 'Midtown Builds', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '675 Ponce de Leon Ave NE'],
            ['name' => 'Priya Nair', 'email' => 'ops@buckheadflats.com', 'phone' => '(678) 555-4499', 'company' => 'Buckhead Flats PM', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30326', 'address' => '3340 Peachtree Rd NE'],
            ['name' => 'Chris Vega', 'email' => 'chris.vega@example.com', 'phone' => '(770) 555-4188', 'company' => null, 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '250 E Ponce de Leon Ave'],
            ['name' => 'Hannah Cho', 'email' => 'hannah@piedmontrealty.org', 'phone' => '(404) 555-4177', 'company' => 'Piedmont Realty', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30305', 'address' => '3060 Peachtree Rd NW'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Basement leak — black mold on drywall', 'service_type' => 'black_mold', 'status' => 'scheduled', 'sq_ft' => 380, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'Unit bathroom — containment + remediation', 'service_type' => 'containment', 'status' => 'in_progress', 'sq_ft' => 220, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'Corridor moisture — IR inspection', 'service_type' => 'moisture_ir', 'status' => 'quoted', 'sq_ft' => 1400, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Crawlspace mold — vapor barrier reset', 'service_type' => 'attic_crawl', 'status' => 'completed', 'sq_ft' => 900, 'quoted_amount' => 7800, 'final_amount' => 7650],
            ['customer' => 4, 'title' => 'Listing — HVAC mold + clearance', 'service_type' => 'hvac', 'status' => 'invoiced', 'sq_ft' => 1900, 'quoted_amount' => 5400, 'final_amount' => 5280],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo mold job for SporeShield ERP. sq_ft is affected area.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.089, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.089, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.089, 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Moisture IR — Brooks basement'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Clearance staging — Midtown Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clearance',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What To Do After a Hidden Leak Before Mold Spreads',
                'excerpt' => 'Stop the water, document damage, and why scrubbing visible growth without containment can make things worse.',
                'cover' => 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1400&q=80',
                'body' => "Stop the water source if it is safe, photograph the area, and call SporeShield for a moisture inspection. Avoid scrubbing mold without containment — that can spread spores into HVAC and clean rooms. We map damp materials with meters and IR before recommending removal.",
            ],
            [
                'title' => 'Why Containment Matters More Than Bleach',
                'excerpt' => 'Bleach on porous materials does not replace HEPA removal under negative air.',
                'cover' => 'https://images.unsplash.com/photo-1581578017093-cd30efabea45?auto=format&fit=crop&w=1400&q=80',
                'body' => "Surface cleaners alone leave spores and wet cellulose in place. SporeShield builds sealed work zones, runs HEPA negative air, removes unsalvageable materials, and treats remaining surfaces so clearance sampling has a fair chance of passing.",
            ],
            [
                'title' => 'Atlanta Attics and Crawlspaces: Humidity Hotspots',
                'excerpt' => 'Roof leaks and poor ventilation feed growth on insulation and framing.',
                'cover' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1400&q=80',
                'body' => "Georgia humidity plus roof or plumbing leaks often show up first in attics and crawlspaces. SporeShield assesses vapor barriers and insulation, remediates contaminated materials, and recommends drying and airflow fixes so growth does not return after cleanup.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Musty odor returns after remediation', 'body' => "1. Re-check moisture meters on previously wet materials.\n2. Inspect HVAC returns and coils for recontamination.\n3. Confirm attic/crawlspace humidity sources are fixed.\n4. Coordinate clearance sampling if independent verification is required."],
            ['category' => 'issues', 'title' => 'Adjuster asks for mold remediation documentation', 'body' => "Export photos, moisture readings, containment notes, equipment logs, and daily notes from the job record. SporeShield stores these on the project so invoices match the remediation file."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before the crew arrives', 'body' => "Clear access to the work area. Secure pets. Note gate codes. Have insurance or HOA contacts ready. Do not scrub visible mold. Photograph the area if safe."],
            ['category' => 'guides', 'title' => 'Mold remediation timeline from inspection to clearance', 'body' => "Day 0: Moisture/IR inspection and scope.\nDay 0–1: Containment and negative air.\nDays 1–4: Removal, HEPA cleaning, antimicrobial treatment, drying.\nFinal: Clearance testing coordination and handoff."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers.\n2. Create a mold job with sq ft and quote.\n3. Schedule inspections and clearance stops.\n4. Track HEPA scrubbers and supplies.\n5. Invoice and record payments.\n6. Use AI Studio for blog drafts.\n7. Update Settings for phone, WhatsApp, tax."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Equipment stock shows zero but scrubbers are on trucks', 'body' => "Check open jobs still holding rented days. Return gear on completed projects. Adjust stock_qty on Products after physical count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
