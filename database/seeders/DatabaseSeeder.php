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
                'phone' => '(407) 555-0228',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@masquevault.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(407) 555-0228',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'handlers@masquevault.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(407) 555-0228',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Masquevault Characters',
            'company_phone' => '(407) 555-0228',
            'company_email' => 'hello@masquevault.example',
            'whatsapp' => '14075550228',
            'service_area' => 'Orlando, Kissimmee, Winter Park, Lake Nona & Central Florida',
            'tax_rate' => '6.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Princess Look Vault A', 'sku' => 'CH-PRINCESS-A', 'category' => 'inventory', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Hero Look Vault B', 'sku' => 'CH-HERO-B', 'category' => 'inventory', 'unit_cost' => 160, 'unit_price' => 0, 'stock_qty' => 5],
            ['name' => 'Handler Cool Kit', 'sku' => 'CH-COOL-KIT', 'category' => 'inventory', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Photo Prop Set', 'sku' => 'CH-PHOTO-PROP', 'category' => 'inventory', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Princess Party Hour', 'sku' => 'SVC-PRINCESS', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Hero Meet Block', 'sku' => 'SVC-HERO', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Dual Character Package', 'sku' => 'SVC-DUAL', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Grand Opening Block', 'sku' => 'SVC-OPEN', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Torres', 'email' => 'lila@lakenonaparties.example', 'phone' => '(407) 555-5501', 'company' => 'Lake Nona Party Planners', 'city' => 'Orlando', 'state' => 'FL', 'zip' => '32827', 'address' => '9101 Narcoossee Rd'],
            ['name' => 'Ben Avery', 'email' => 'ben@kissimmeehotels.example', 'phone' => '(407) 555-5510', 'company' => 'Kissimmee Hotel Events', 'city' => 'Kissimmee', 'state' => 'FL', 'zip' => '34741', 'address' => '5770 W Irlo Bronson'],
            ['name' => 'Nora Patel', 'email' => 'nora@winterparkpta.example', 'phone' => '(407) 555-5522', 'company' => 'Winter Park PTA', 'city' => 'Winter Park', 'state' => 'FL', 'zip' => '32789', 'address' => '1400 N Park Ave'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@orlandoretail.example', 'phone' => '(407) 555-5533', 'company' => 'Orlando Retail Collective', 'city' => 'Orlando', 'state' => 'FL', 'zip' => '32801', 'address' => '150 S Orange Ave'],
            ['name' => 'Maya Ruiz', 'email' => 'maya@celebrationbirthdays.example', 'phone' => '(407) 555-5544', 'company' => 'Celebration Birthdays', 'city' => 'Celebration', 'state' => 'FL', 'zip' => '34747', 'address' => '600 Market St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Princess party — Lake Nona', 'service_type' => 'princess', 'status' => 'scheduled', 'sq_ft' => 16, 'quoted_amount' => 250],
            ['customer' => 1, 'title' => 'Hero greet — Kissimmee hotel', 'service_type' => 'hero', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 360],
            ['customer' => 2, 'title' => 'Dual package — Winter Park', 'service_type' => 'dual', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Grand opening — Retail Collective', 'service_type' => 'opening', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
            ['customer' => 4, 'title' => 'Walk-on — Celebration birthday', 'service_type' => 'walkon', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Masquevault ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.50/100), 2) : 0,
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
            ['title' => 'Vault pull — Lake Nona princess'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Call time — Kissimmee hero greet'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'appearance',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Costume Vault Tags That Actually Stick',
                'excerpt' => 'Looks need IDs.',
                'cover' => 'https://images.unsplash.com/photo-1504196606672-aef5c9cefc92?auto=format&fit=crop&w=1200&q=80',
                'body' => "Masquevault tags every costume with cleaning status so weekend pulls are not a scavenger hunt.",
            ],
            [
                'title' => 'Florida Heat Plans for Character Visits',
                'excerpt' => 'Breaks are the product.',
                'cover' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shade stops and water windows are written into the run-sheet before midday calls.",
            ],
            [
                'title' => 'Photo Queues Without Chaos',
                'excerpt' => 'Lines need rules.',
                'cover' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We set time-per-guest targets so meet-and-greets stay kind to kids and performers.",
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
            ['category' => 'issues', 'title' => 'Costume arrived with missing glove', 'body' => "1. Check vault tag checklist.
2. Dispatch spare from warehouse.
3. Log cleaning gap.
4. Block look until repaired."],
            ['category' => 'issues', 'title' => 'Performer overheating mid-greet', 'body' => "Move to shade, start cool-down protocol, adjust remaining minutes, update booking notes."],
            ['category' => 'guides', 'title' => 'Prep checklist before an appearance', 'body' => "1. Confirm vault look and cleaning status.
2. Pack cool kit.
3. Verify address and parking.
4. Print photo-queue rules."],
            ['category' => 'guides', 'title' => 'From quote to appearance day', 'body' => "Quote.
Deposit.
Vault pull.
Travel window.
Appearance.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add host contacts.
2. Create an appearance booking.
3. Schedule vault pulls and call times.
4. Track costumes and cool kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: appearances, inventory, invoices, scheduling.
Staff: vault notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Vault inventory shows look unavailable', 'body' => "Return costumes from completed jobs. Confirm cleaning status. Check dual packages holding two looks."],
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
