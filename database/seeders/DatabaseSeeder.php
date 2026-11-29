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
                'phone' => '(718) 555-0355',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brickemberpizza.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(718) 555-0355',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ovens@brickemberpizza.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(718) 555-0355',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brickember Pizza',
            'company_phone' => '(718) 555-0355',
            'company_email' => 'hello@brickemberpizza.example',
            'whatsapp' => '17185550355',
            'service_area' => 'Williamsburg, Greenpoint, Bushwick & nearby Brooklyn delivery',
            'tax_rate' => '8.875',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cheese Pie', 'sku' => 'BE-PIE-CH', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Pepperoni Pie', 'sku' => 'BE-PIE-PEP', 'category' => 'service', 'unit_cost' => 7, 'unit_price' => 21, 'stock_qty' => 999],
            ['name' => 'Slice (cheese)', 'sku' => 'BE-SLICE', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 999],
            ['name' => 'Sicilian Sheet', 'sku' => 'BE-SIC', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 38, 'stock_qty' => 40],
            ['name' => 'Catering Tray (cut)', 'sku' => 'BE-CAT', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 30],
            ['name' => 'Lunch Combo', 'sku' => 'BE-LUNCH', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 14, 'stock_qty' => 999],
            ['name' => 'GF Crust Add-On', 'sku' => 'BE-GF', 'category' => 'service', 'unit_cost' => 3, 'unit_price' => 6, 'stock_qty' => 999],
            ['name' => 'House Hot Honey', 'sku' => 'RTL-HONEY', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 9, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Mia Torres', 'email' => 'mia@williamsburg.example', 'phone' => '(718) 555-8801', 'company' => 'Bedford Studio Lofts', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11211', 'address' => '200 N 7th St'],
            ['name' => 'Alex Kim', 'email' => 'alex.kim@example.com', 'phone' => '(718) 555-8810', 'company' => null, 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11222', 'address' => '150 Greenpoint Ave'],
            ['name' => 'Sofia Rossi', 'email' => 'sofia@bushwick.example', 'phone' => '(718) 555-8899', 'company' => 'Bushwick Warehouse Co', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11237', 'address' => '300 Troutman St'],
            ['name' => 'Noah Patel', 'email' => 'noah.patel@example.com', 'phone' => '(718) 555-8188', 'company' => null, 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11206', 'address' => '100 Broadway'],
            ['name' => 'Grace Liu', 'email' => 'grace@greenpoint.example', 'phone' => '(718) 555-8177', 'company' => 'Greenpoint Offices', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11222', 'address' => '50 Franklin St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Catering sheets — Bedford Lofts', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Whole pies — Kim', 'service_type' => 'wholepie', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 63],
            ['customer' => 2, 'title' => 'Sicilian party — Bushwick Co', 'service_type' => 'sicilian', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 152],
            ['customer' => 3, 'title' => 'Lunch specials — Patel', 'service_type' => 'lunch', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 140, 'final_amount' => 140],
            ['customer' => 4, 'title' => 'Office catering — Greenpoint', 'service_type' => 'catering', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 390, 'final_amount' => 390],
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
                    'notes' => 'Seeded demo job for Brickember ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.875/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2) : 0,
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
            ['title' => 'Catering walkthrough — Torres'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(15, 0),
                'ends_at' => now()->addDays(1)->setTime(16, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pie pickup — Kim'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Dough Counts That Survive Dinner Rush',
                'excerpt' => 'You cannot fire pies you never proofed.',
                'cover' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brickember sets overnight dough against forecast covers managers can see.",
            ],
            [
                'title' => 'Catering Sheets Need Route Windows',
                'excerpt' => 'Hot pizza dies in traffic without a plan.',
                'cover' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1200&q=80',
                'body' => "Catering jobs store cut style, headcount, and delivery slots.",
            ],
            [
                'title' => 'Slice Tops Are a Schedule',
                'excerpt' => 'Empty trays mid-afternoon are a prep failure.',
                'cover' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1200&q=80',
                'body' => "Slice bakes refresh on the clock, not when someone notices.",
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
            ['category' => 'issues', 'title' => 'Dough short for dinner', 'body' => "1. Check proofing log.
2. Adjust next batch.
3. Cap large catering if needed.
4. Note the miss for forecast review."],
            ['category' => 'issues', 'title' => 'Delivery late in zone', 'body' => "Call the guest, log ETA, and review route load on the job record."],
            ['category' => 'guides', 'title' => 'New catering order checklist', 'body' => "1. Confirm headcount.
2. Choose cut style.
3. Lock delivery window.
4. Assign dough batch.
5. Invoice deposit if required."],
            ['category' => 'guides', 'title' => 'From slice regular to weekly pie standing order', 'body' => "Pick toppings.
Set day/time.
Confirm address.
Invoice terms.
Track feedback."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create pie or catering jobs.
3. Schedule deliveries.
4. Track dough and toppings.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: oven and delivery updates."],
            ['category' => 'troubleshoot', 'title' => 'Cheese SKU shows stock but walk-in is empty', 'body' => "Adjust inventory after receiving. Link pies to open topping SKUs. Recount nightly."],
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
