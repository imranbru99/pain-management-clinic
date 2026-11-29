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
                'phone' => '(612) 555-0149',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northspanpain.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0149',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'procedures@northspanpain.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0149',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northspan Pain Clinic',
            'company_phone' => '(612) 555-0149',
            'company_email' => 'hello@northspanpain.example',
            'whatsapp' => '16125550149',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pain Consult Visit', 'sku' => 'PN-CONSULT', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Image-Guided Injection Block', 'sku' => 'PN-INJ', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'Nerve Block Visit', 'sku' => 'PN-BLOCK', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Procedure Kit (day)', 'sku' => 'EQ-PROC', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Injectable Supply Pack', 'sku' => 'SUP-INJ', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Post-Proc Care Pack', 'sku' => 'SUP-CARE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 60],
            ['name' => 'Function Diary Pack', 'sku' => 'DOC-FUNC', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'PT Coordination Hour', 'sku' => 'PN-PT', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Greta Holm', 'email' => 'greta@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55402', 'address' => '800 Nicollet Mall'],
            ['name' => 'Dan Okonkwo', 'email' => 'dan@lakesidemed.com', 'phone' => '(612) 555-3310', 'company' => 'Lakeside Medicine', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '345 Wabasha St N'],
            ['name' => 'Priya Shah', 'email' => 'ops@edinaspine.com', 'phone' => '(612) 555-3399', 'company' => 'Edina Spine Partners', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55435', 'address' => '6401 France Ave S'],
            ['name' => 'Marcus Lee', 'email' => 'marcus.lee@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '8100 24th Ave S'],
            ['name' => 'Helen Ortiz', 'email' => 'helen@northstarot.org', 'phone' => '(612) 555-3177', 'company' => 'Northstar OT Collective', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2801 Hennepin Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pain consult — lumbar function goals', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 275],
            ['customer' => 1, 'title' => 'Injection day — Lakeside referral', 'service_type' => 'injection', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 950],
            ['customer' => 2, 'title' => 'Nerve block — diagnostic window', 'service_type' => 'block', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 780],
            ['customer' => 3, 'title' => 'PT coordination — Greta', 'service_type' => 'pt_coord', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 640, 'final_amount' => 620],
            ['customer' => 4, 'title' => 'Med stewardship review', 'service_type' => 'steward', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 210, 'final_amount' => 205],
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
                    'notes' => 'Seeded demo job for Northspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Consult — Greta Holm'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Procedure day — Lakeside referral'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'procedure',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Write Function Goals Before Injections',
                'excerpt' => 'Goals make outcomes measurable.',
                'cover' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northspan documents walk, work, and sleep targets so procedures have a scoreboard.",
            ],
            [
                'title' => 'What Happens on a Twin Cities Procedure Day',
                'excerpt' => 'Consent, imaging, recovery — one timeline.',
                'cover' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80',
                'body' => "Patients know arrival windows and aftercare before they sit in the waiting room.",
            ],
            [
                'title' => 'PT Coordination That Shares the Same Metrics',
                'excerpt' => 'Rehab should not invent a second plan.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "We hand PT partners the same function scorecard used in clinic.",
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
            ['category' => 'issues', 'title' => 'Incomplete imaging before procedure day', 'body' => "1. Hold the block.
2. Request missing studies.
3. Update prior-auth notes.
4. Reschedule with the patient."],
            ['category' => 'issues', 'title' => 'Poor response after diagnostic block', 'body' => "Document response window, revisit differentials, and adjust the pathway with the clinician."],
            ['category' => 'guides', 'title' => 'Prep for injection day', 'body' => "1. Arrange a driver if instructed.
2. Hold blood thinners per orders.
3. Bring medication list.
4. Wear loose clothing."],
            ['category' => 'guides', 'title' => 'From consult to multimodal plan', 'body' => "Consult.
Goals set.
Procedure or PT path.
Follow-up metrics.
Stewardship if needed.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a pain plan job.
3. Schedule consults and procedure days.
4. Track procedure kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Procedure kit still checked out after day ends', 'body' => "Return kits on completed jobs. Adjust stock after count. Close open equipment holds."],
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
