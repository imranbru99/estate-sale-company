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
                'phone' => '(614) 555-0612',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lotmark.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0612',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@lotmark.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lotmark Estate Sales',
            'company_phone' => '(614) 555-0612',
            'company_email' => 'hello@lotmark.example',
            'whatsapp' => '16145550612',
            'service_area' => 'Columbus, Dublin, Westerville, Upper Arlington & Central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sale Walkthrough', 'sku' => 'LM-WALK', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Full-Home Estate Sale', 'sku' => 'LM-FULL', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Partial Liquidation', 'sku' => 'LM-PART', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Pricing & Staging Day', 'sku' => 'LM-PRICE', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Sale Staffing Day', 'sku' => 'LM-STAFF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Post-Sale Cleanout', 'sku' => 'LM-CLEAN', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Lot Tags Bundle', 'sku' => 'SUP-TAGS', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Display Risers', 'sku' => 'SUP-RISE', 'category' => 'supplies', 'unit_cost' => 24, 'unit_price' => 0, 'stock_qty' => 25],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diane Holloway', 'email' => 'diane.holloway@example.com', 'phone' => '(614) 555-2201', 'company' => null, 'city' => 'Upper Arlington', 'state' => 'OH', 'zip' => '43221', 'address' => '2100 Arlington Ave'],
            ['name' => 'Kevin Pratt', 'email' => 'kevin.pratt@example.com', 'phone' => '(614) 555-2210', 'company' => null, 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5500 Frantz Rd'],
            ['name' => 'Amelia Soto', 'email' => 'amelia@centralohprobate.example', 'phone' => '(614) 555-2299', 'company' => 'Central Ohio Probate Counsel', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '100 E Broad St'],
            ['name' => 'Greg Winslow', 'email' => 'greg.winslow@example.com', 'phone' => '(614) 555-2188', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '30 W Main St'],
            ['name' => 'Nora Kim', 'email' => 'nora@shortnorthrealty.example', 'phone' => '(614) 555-2177', 'company' => 'Short North Realty', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43201', 'address' => '800 N High St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full estate sale — Holloway UA', 'service_type' => 'full_sale', 'status' => 'scheduled', 'sq_ft' => 2800, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Partial liquidation — Pratt Dublin', 'service_type' => 'partial', 'status' => 'in_progress', 'sq_ft' => 1900, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Probate sale — Central Ohio counsel', 'service_type' => 'full_sale', 'status' => 'quoted', 'sq_ft' => 2400, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Cleanout — Winslow Westerville', 'service_type' => 'cleanout', 'status' => 'completed', 'sq_ft' => 1600, 'quoted_amount' => 850, 'final_amount' => 820],
            ['customer' => 4, 'title' => 'Staging day — Short North Realty client', 'service_type' => 'pricing', 'status' => 'invoiced', 'sq_ft' => 2100, 'quoted_amount' => 450, 'final_amount' => 450],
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
                    'notes' => 'Seeded demo job for Lotmark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Walkthrough — Holloway UA'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pricing day — Pratt Dublin'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pricing',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Tag Every Lot Before Preview Hour',
                'excerpt' => 'Heirs and shoppers should see the same inventory.',
                'cover' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lotmark photographs and tags categories so Columbus sales open without floor chaos.",
            ],
            [
                'title' => 'Commission Clarity Beats Surprise Fees',
                'excerpt' => 'Settlement reports should read like a ledger.',
                'cover' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We break down category performance and residuals in one payout packet.",
            ],
            [
                'title' => 'Cleanout Is the Last Mile of the Sale',
                'excerpt' => 'Listing agents need broom-clean, not maybe piles.',
                'cover' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Post-sale hauling is scheduled before the weekend ends.",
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
            ['category' => 'issues', 'title' => 'High-value item needs research', 'body' => "1. Photograph details.
2. Log research notes.
3. Set reserve guidance.
4. Brief floor staff."],
            ['category' => 'issues', 'title' => 'Neighbor parking complaints on sale day', 'body' => "Post signage. Stagger entry. Note complaints on the job."],
            ['category' => 'guides', 'title' => 'How to request a Lotmark walkthrough', 'body' => "1. Share address and timeline.
2. List attorney contacts if probate.
3. Book assessment.
4. Receive commission plan."],
            ['category' => 'guides', 'title' => 'From walkthrough to payout', 'body' => "Walkthrough.
Stage.
Sale weekend.
Cleanout.
Settlement report.
Payout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a sale job.
3. Schedule staging and sale days.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sales, inventory, invoices, scheduling.
Staff: floor notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Settlement total mismatch', 'body' => "Reconcile category sheets. Confirm discounts. Recreate payout lines."],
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
