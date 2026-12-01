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
                'phone' => '(916) 555-4702',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@twinbrookjc.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(916) 555-4702',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@twinbrookjc.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(916) 555-4702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Twinbrook Junior College',
            'company_phone' => '(916) 555-4702',
            'company_email' => 'hello@twinbrookjc.example',
            'whatsapp' => '19165554702',
            'service_area' => 'Sacramento, Elk Grove, Roseville, Folsom & Capital Region',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual In-State Tuition (12 cr)', 'sku' => 'TBJ-TU-12', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 1890, 'stock_qty' => 999],
            ['name' => 'Transfer Planning Intensive', 'sku' => 'TBJ-TR-INT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Two-Year Admissions Fee', 'sku' => 'TBJ-ADM', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 46, 'stock_qty' => 999],
            ['name' => 'Athletics Eligibility Review', 'sku' => 'TBJ-ATH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Counseling Session Pack (4)', 'sku' => 'TBJ-COUN4', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Summer Bridge Intensive Week', 'sku' => 'TBJ-BRG', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Student Athlete Gear Bundle', 'sku' => 'TBJ-GEAR', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 0, 'stock_qty' => 95],
            ['name' => 'Registrar Priority Transcript', 'sku' => 'TBJ-TRN', 'category' => 'supplies', 'unit_cost' => 100, 'unit_price' => 0, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(916) 555-4911', 'company' => null, 'city' => 'Sacramento', 'state' => 'CA', 'zip' => '95814', 'address' => '210 Campus Way'],
            ['name' => 'Sacramento Workforce Alliance', 'email' => 'workforce@twinbrookalliance.example', 'phone' => '(916) 555-4920', 'company' => 'Sacramento Workforce Alliance', 'city' => 'Elk Grove', 'state' => 'CA', 'zip' => '95814', 'address' => '800 College Plaza'],
            ['name' => 'Riley Santos', 'email' => 'riley.santos@example.com', 'phone' => '(916) 555-4899', 'company' => null, 'city' => 'Roseville', 'state' => 'CA', 'zip' => '95814', 'address' => '44 Scholar Lane'],
            ['name' => 'Roseville Skills Guild', 'email' => 'guild@twinbrookskills.example', 'phone' => '(916) 555-4888', 'company' => 'Roseville Skills Guild', 'city' => 'Folsom', 'state' => 'CA', 'zip' => '95814', 'address' => '90 Skills Parkway'],
            ['name' => 'Folsom Learning Collective', 'email' => 'collective@twinbrooklearn.example', 'phone' => '(916) 555-4877', 'company' => 'Folsom Learning Collective', 'city' => 'Sacramento', 'state' => 'CA', 'zip' => '95814', 'address' => '500 Valley Commons'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Admissions intake — Ellis', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 46],
            ['customer' => 1, 'title' => 'Program block — Workforce Alliance', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 189],
            ['customer' => 2, 'title' => 'Advanced track — Santos', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 185],
            ['customer' => 3, 'title' => 'Registrar desk — Skills Guild', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 75, 'final_amount' => 75],
            ['customer' => 4, 'title' => 'Continuing cohort — Learning Collective', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 8960, 'final_amount' => 8960],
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
                    'notes' => 'Seeded demo job for Twinbrook ERP.',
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
            ['title' => 'Transfer planning — Morgan Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Counseling — Riley Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Transfer Plans Need Visible Milestones',
                'excerpt' => 'Coaches and learners should read the same map.',
                'cover' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Twinbrook transfer pages publish GPA and course checkpoints before registration week.",
            ],
            [
                'title' => 'Athletics Holds Should Surface Early',
                'excerpt' => 'Eligibility surprises hurt rosters.',
                'cover' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP athletics flags sync to counseling and registrar dashboards before season start.",
            ],
            [
                'title' => 'Bridge Intensives Feed Fall Advising',
                'excerpt' => 'Summer skills belong on the student record.',
                'cover' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bridge attendance and rubric scores attach to fall transfer coaching notes.",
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
            ['category' => 'issues', 'title' => 'Learner missing document in admissions queue', 'body' => "1. Request official PDF.
2. Log receipt date.
3. Notify adviser.
4. Update portal checklist."],
            ['category' => 'issues', 'title' => 'Registration hold conflicts with program overload', 'body' => "Escalate to registrar; adjust hold flags; confirm schedule before add/drop deadline."],
            ['category' => 'guides', 'title' => 'First term after admissions intake', 'body' => "1. Pay fees.
2. Complete orientation.
3. Meet adviser.
4. Register courses.
5. Activate campus ID."],
            ['category' => 'guides', 'title' => 'From continuing ed to degree-seeking status', 'body' => "Finish cohort.
Apply via admissions.
Transfer ERP profile.
Meet registrar."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and programs.
2. Create admissions and program jobs.
3. Schedule appointments.
4. Track supplies and tool cribs.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, programs, invoices, registrar.
Staff: student services and appointment updates."],
            ['category' => 'issues', 'title' => 'Program billing row out of sync with registrar', 'body' => "Reconcile enrollment term; update program job; notify financial aid."],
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
    }
}
