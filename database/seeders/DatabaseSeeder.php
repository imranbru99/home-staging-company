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
                'phone' => '(615) 555-0714',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@showframe.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0714',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@showframe.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0714',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Showframe Staging',
            'company_phone' => '(615) 555-0714',
            'company_email' => 'hello@showframe.example',
            'whatsapp' => '16155550714',
            'service_area' => 'Nashville, Green Hills, Franklin, East Nashville & Davidson County',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Vacant Stage — 3BR Package', 'sku' => 'SF-VAC3', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Occupied Edit Day', 'sku' => 'SF-OCC', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Design Consult Visit', 'sku' => 'SF-CON', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Furniture Rental Month', 'sku' => 'SF-RENT', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Install Crew Day', 'sku' => 'SF-INST', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'De-Stage Pickup', 'sku' => 'SF-DE', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Accent Art Bundle', 'sku' => 'SF-ART', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Textile Soft Kit', 'sku' => 'SF-TEX', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 55],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lauren Hayes', 'email' => 'lauren@greenhillsrealty.example', 'phone' => '(615) 555-5501', 'company' => 'Green Hills Realty', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '2100 Abbott Martin Rd'],
            ['name' => 'Noah Patel', 'email' => 'noah@eastsideagents.example', 'phone' => '(615) 555-5510', 'company' => 'Eastside Agents', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37206', 'address' => '900 Main St'],
            ['name' => 'Claire Benson', 'email' => 'ops@franklinlistings.example', 'phone' => '(615) 555-5599', 'company' => 'Franklin Listings Co', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '120 4th Ave S'],
            ['name' => 'Jordan Miles', 'email' => 'jordan.miles@example.com', 'phone' => '(615) 555-5188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '500 Church St'],
            ['name' => 'Ava Soto', 'email' => 'ava@musiccitypm.example', 'phone' => '(615) 555-5177', 'company' => 'Music City PM', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37209', 'address' => '4400 Charlotte Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Vacant stage — Green Hills 3BR', 'service_type' => 'vacant', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Occupied edit — Eastside bungalow', 'service_type' => 'occupied', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 750],
            ['customer' => 2, 'title' => 'Design consult — Franklin Listings', 'service_type' => 'consult', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 275],
            ['customer' => 3, 'title' => 'Install day — Miles condo', 'service_type' => 'install', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'De-stage — Music City PM rental', 'service_type' => 'destage', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 450, 'final_amount' => 450],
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
                    'notes' => 'Seeded demo job for Showframe ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Consult walk — Green Hills'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install window — Eastside'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Room Plans Before the Truck',
                'excerpt' => 'Guesswork burns truck time.',
                'cover' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Showframe locks layouts on the design ticket before inventory pulls.",
            ],
            [
                'title' => 'De-Stage Dates Agents Can Trust',
                'excerpt' => 'Rentals should not linger.',
                'cover' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
                'body' => "End dates trigger pickup so inventory returns to the warehouse.",
            ],
            [
                'title' => 'Occupied Edits Without Family Drama',
                'excerpt' => 'Keep/remove lists matter.',
                'cover' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document what stays so install day is not a negotiation.",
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
            ['category' => 'issues', 'title' => 'Install delayed — photographer already booked', 'body' => "1. Check access notes on the install ticket.
2. Rebook crew or photo buffer.
3. Notify listing agent.
4. Log the change."],
            ['category' => 'issues', 'title' => 'Furniture tag missing at de-stage', 'body' => "Reconcile against pull list, photograph the room, and update inventory variance."],
            ['category' => 'guides', 'title' => 'Vacant staging timeline', 'body' => "1. Consult.
2. Room plan.
3. Inventory pull.
4. Install.
5. Photos.
6. De-stage."],
            ['category' => 'guides', 'title' => 'Preparing an occupied edit', 'body' => "Walk rooms.
Mark keep/remove.
Schedule edit day.
Confirm seller availability.
Install accents."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients/agents.
2. Create a staging job.
3. Schedule install/de-stage.
4. Track furniture SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stages, inventory, invoices, scheduling.
Staff: install notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Warehouse stock shows furniture still on site', 'body' => "Confirm de-stage completed. Scan tags in. Adjust stock_qty after reconciliation."],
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
