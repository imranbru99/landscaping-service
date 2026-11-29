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
                'phone' => '(503) 555-0173',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@terralinelandscapes.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0173',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crews@terralinelandscapes.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0173',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Terraline Landscapes',
            'company_phone' => '(503) 555-0173',
            'company_email' => 'hello@terralinelandscapes.example',
            'whatsapp' => '15035550173',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Gresham & metro eastside',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Design Consult Visit', 'sku' => 'LS-DES', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Planting Crew Day', 'sku' => 'LS-PLT', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Hardscape Crew Day', 'sku' => 'LS-HS', 'category' => 'service', 'unit_cost' => 520, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Mulch Yard (cubic)', 'sku' => 'SUP-MUL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 70],
            ['name' => 'Native Shrub Lot', 'sku' => 'SUP-PLT', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 120],
            ['name' => 'Patio Paver Pallet', 'sku' => 'SUP-PAV', 'category' => 'supplies', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Drainage Pipe Kit', 'sku' => 'SUP-DRN', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 40],
            ['name' => 'Maintenance Visit', 'sku' => 'LS-MNT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch St'],
            ['name' => 'Liam Hart', 'email' => 'liam@eastsidebuilds.com', 'phone' => '(503) 555-3310', 'company' => 'Eastside Builds', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '200 NE Division'],
            ['name' => 'Nora Ellis', 'email' => 'ops@beavertonpm.com', 'phone' => '(503) 555-3399', 'company' => 'Beaverton PM', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith'],
            ['name' => 'Owen Park', 'email' => 'owen.park@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Avenue'],
            ['name' => 'Chloe Ng', 'email' => 'chloe@oakandpine.org', 'phone' => '(503) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Hawthorne'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Front bed redesign — Brooks', 'service_type' => 'planting', 'status' => 'scheduled', 'sq_ft' => 480, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Patio + path hardscape', 'service_type' => 'hardscape', 'status' => 'in_progress', 'sq_ft' => 650, 'quoted_amount' => 12800],
            ['customer' => 2, 'title' => 'Seasonal maintenance — eastside', 'service_type' => 'maintain', 'status' => 'quoted', 'sq_ft' => 3200, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'French drain — Lake Oswego', 'service_type' => 'drain', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 3600, 'final_amount' => 3500],
            ['customer' => 4, 'title' => 'Design consult — Beaverton PM', 'service_type' => 'design', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 220, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Terraline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Consult — Brooks planting'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'design',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Hardscape layout — Eastside Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'hardscape',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Planting for Portland Rain, Not Magazine Drought',
                'excerpt' => 'Choose plants that like wet shoulders and dry summers.',
                'cover' => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=1200&q=80',
                'body' => "Terraline builds palettes around PNW clay and rain so beds do not drown in January.",
            ],
            [
                'title' => 'Hardscape Base Work You Cannot See Later',
                'excerpt' => 'Heave starts under the pavers.',
                'cover' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We specify base depth and edge restraints so winter freeze-thaw does not open joints by March.",
            ],
            [
                'title' => 'Drainage Fixes Beat Another Bag of Mulch',
                'excerpt' => 'Water paths first.',
                'cover' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1200&q=80',
                'body' => "When water hugs the foundation, Terraline maps the flow and corrects outlets before adding plants.",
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
            ['category' => 'issues', 'title' => 'Patio puddles after install', 'body' => "1. Check grade photos.
2. Verify edge drains.
3. Adjust joints or outlets.
4. Re-compact soft spots."],
            ['category' => 'issues', 'title' => 'Beds stay soggy into spring', 'body' => "Review soil amendments, mulch depth, and nearby downspouts. Schedule a drainage walk."],
            ['category' => 'guides', 'title' => 'Homeowner prep for planting day', 'body' => "1. Mark irrigation heads.
2. Clear hose access.
3. Secure pets.
4. Share parking notes."],
            ['category' => 'guides', 'title' => 'From consult to first season care', 'body' => "Consult.
Design.
Install.
Mulch.
Care notes.
Maintenance plan."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a yard job.
3. Schedule crews.
4. Track plants and mulch.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: yards, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Mulch stock zero before weekend installs', 'body' => "Confirm supplier drops. Adjust inventory after intake. Hold lots against open planting jobs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
