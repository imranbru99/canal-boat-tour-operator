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
                'phone' => '(518) 555-3004',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lockspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(518) 555-3004',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@lockspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(518) 555-3004',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lockspan Canal Tours',
            'company_phone' => '(518) 555-3004',
            'company_email' => 'hello@lockspan.example',
            'whatsapp' => '15185553004',
            'service_area' => 'Albany, Erie Canal & Upstate New York canal-boat corridors',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Lock Brief', 'sku' => 'LS-BRIEF', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Vessel Match Desk', 'sku' => 'LS-VESSEL', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Towpath Stack', 'sku' => 'LS-TOW', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'LS-KIT', 'category' => 'service', 'unit_cost' => 36, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'LS-XFER', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Canal Credit Pack', 'sku' => 'LS-CANAL', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 0, 'stock_qty' => 34],
            ['name' => 'Private Planner Add-On', 'sku' => 'LS-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 205, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'LS-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(518) 555-3901', 'company' => null, 'city' => 'Albany', 'state' => 'NY', 'zip' => '12207', 'address' => '54 State St'],
            ['name' => 'Robert Hale', 'email' => 'robert@eriecanalclub.example', 'phone' => '(518) 555-3910', 'company' => 'Erie Canal Club', 'city' => 'Troy', 'state' => 'NY', 'zip' => '12180', 'address' => '100 River St'],
            ['name' => 'Patricia Chen', 'email' => 'ops@towpathserve.example', 'phone' => '(518) 555-3999', 'company' => 'Towpath Serve Collective', 'city' => 'Schenectady', 'state' => 'NY', 'zip' => '12305', 'address' => '200 State St'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(518) 555-3188', 'company' => null, 'city' => 'Cohoes', 'state' => 'NY', 'zip' => '12047', 'address' => '222 Remsen St'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@lockspannen.example', 'phone' => '(518) 555-3177', 'company' => 'Lockspan Network', 'city' => 'Albany', 'state' => 'NY', 'zip' => '12210', 'address' => '300 Lark St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 275],
            ['customer' => 1, 'title' => 'Vessel - Erie Canal', 'service_type' => 'vessel', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Towpath - Towpath Serve', 'service_type' => 'towpath', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 185],
            ['customer' => 3, 'title' => 'Kit - Ortiz', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Transfer - Lockspan Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 130, 'final_amount' => 130],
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
                    'notes' => 'Seeded demo job for Lockspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Vessel - Erie Canal'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'vessel',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lock Briefs Need Vessel Windows on Day One',
                'excerpt' => 'A vague lockage list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lockspan keeps kit holds and berth notes on one Albany board.",
            ],
            [
                'title' => 'Towpath Stacks Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a canal plan.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Towpath jobs attach stop notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose galley kit sizes.',
                'cover' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Vessel cancelled after towpath days locked', 'body' => "Open the vessel desk, hold towpath days, then update the tour with alternate berths."],
            ['category' => 'issues', 'title' => 'Galley kit short mid-tour', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First canal brief checklist', 'body' => "1. List lockages and guest count.
2. Note berth preferences.
3. Share vessel windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last towpath evening', 'body' => "Brief.
Vessel match.
Towpath stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create canal tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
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
    }
}
