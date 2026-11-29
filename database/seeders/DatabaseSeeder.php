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
                'phone' => '(503) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bitforgetools.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@bitforgetools.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bitforge Tool Co',
            'company_phone' => '(503) 555-0614',
            'company_email' => 'hello@bitforgetools.example',
            'whatsapp' => '15035550614',
            'service_area' => 'Portland, Sellwood, Beaverton, Gresham & inner eastside',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Circular Saw Day', 'sku' => 'TL-SAW', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 22],
            ['name' => 'Impact Drill Kit Day', 'sku' => 'TL-IMP', 'category' => 'equipment', 'unit_cost' => 14, 'unit_price' => 35, 'stock_qty' => 30],
            ['name' => 'Tile Saw Day', 'sku' => 'TL-TILE', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 8],
            ['name' => 'Demo Hammer Day', 'sku' => 'TL-DEMO', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 6],
            ['name' => 'Flooring Nailer Kit Day', 'sku' => 'TL-FLR', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 10],
            ['name' => 'Weekend DIY Bundle', 'sku' => 'TL-DIY', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Blade Sharpen Service', 'sku' => 'SVC-SHP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Saw Blade Pack', 'sku' => 'SUP-BLD', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ellie Tran', 'email' => 'ellie@example.com', 'phone' => '(503) 555-7401', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '4000 SE Division St'],
            ['name' => 'Noah Briggs', 'email' => 'noah@eastsidebuilds.example', 'phone' => '(503) 555-7410', 'company' => 'Eastside Builds', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Stark St'],
            ['name' => 'Carmen Ruiz', 'email' => 'ops@sellwoodmakers.org', 'phone' => '(503) 555-7499', 'company' => 'Sellwood Makers', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE Spokane St'],
            ['name' => 'Jake Miller', 'email' => 'jake.miller@example.com', 'phone' => '(503) 555-7488', 'company' => null, 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '300 SW Watson Ave'],
            ['name' => 'Priya Shah', 'email' => 'priya@greshamreno.example', 'phone' => '(503) 555-7477', 'company' => 'Gresham Reno', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '200 NE Division'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'DIY weekend — Ellie Tran', 'service_type' => 'diy', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 129],
            ['customer' => 1, 'title' => 'Demo hammer — Eastside Builds', 'service_type' => 'specialty', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 190],
            ['customer' => 2, 'title' => 'Flooring kit — Sellwood Makers', 'service_type' => 'flooring', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 260],
            ['customer' => 3, 'title' => 'Saw + sharpen — Miller', 'service_type' => 'sharpen', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 60, 'final_amount' => 58],
            ['customer' => 4, 'title' => 'Power kit week — Gresham Reno', 'service_type' => 'power', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Bitforge ERP.',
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
            ['title' => 'Counter pickup — Ellie Tran'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Return inspect — Eastside Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'return',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Checkout Photos End Tool Arguments',
                'excerpt' => 'Condition is evidence.',
                'cover' => 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bitforge photographs batteries and blades so Portland returns stay fair.",
            ],
            [
                'title' => 'Weekend DIY Packages Beat Guessing',
                'excerpt' => 'Bundles save trips.',
                'cover' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Friday pickup kits include the saw, drill, and sander most Saturday jobs need.",
            ],
            [
                'title' => 'Specialty Tools Deserve Deposit Clarity',
                'excerpt' => 'High-value units need holds.',
                'cover' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Demo hammers and tile saws list deposits on the ticket before they leave.",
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
            ['category' => 'issues', 'title' => 'Battery dead at job site', 'body' => "1. Confirm pack was charged at checkout.
2. Offer swap if under SLA.
3. Log serial on the ticket.
4. Restage chargers."],
            ['category' => 'issues', 'title' => 'Missing blade in kit return', 'body' => "Charge replacement SKU, restock SUP-BLD, and note the kit incomplete."],
            ['category' => 'guides', 'title' => 'Prep for your first Bitforge rental', 'body' => "1. Know cut material.
2. Ask about blade type.
3. Bring ID and deposit method.
4. Note return time."],
            ['category' => 'guides', 'title' => 'From reserve to clean return', 'body' => "Reserve.
Pickup photo.
Use.
Clean.
Return photo.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental tickets.
3. Schedule pickups.
4. Track kits and blades.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: counter photos and returns."],
            ['category' => 'troubleshoot', 'title' => 'Kit shows complete but blade missing', 'body' => "Open the last return ticket, adjust stock, and flag the kit for recount."],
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
