<?php

namespace Database\Seeders;

use App\Models\{Customer, CustomerService, Message, Service, Task, TaskComment, TaskStatusHistory, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── المدير ────────────────────────────────────────────────
        $manager = User::create([
            'name'       => 'Sarah Mitchell',
            'email'      => 'manager@taskflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'manager',
            'department' => 'Management',
            'position'   => 'Project Manager',
            'is_active'  => true,
        ]);

        // ── الموظفون ──────────────────────────────────────────────
        $emp1 = User::create([
            'name'       => 'Alice Johnson',
            'email'      => 'alice@taskflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'employee',
            'department' => 'Engineering',
            'position'   => 'Senior Developer',
            'is_active'  => true,
        ]);

        $emp2 = User::create([
            'name'       => 'Bob Martinez',
            'email'      => 'bob@taskflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'employee',
            'department' => 'Design',
            'position'   => 'UI/UX Designer',
            'is_active'  => true,
        ]);

        $emp3 = User::create([
            'name'       => 'Carol Chen',
            'email'      => 'carol@taskflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'employee',
            'department' => 'Engineering',
            'position'   => 'Backend Developer',
            'is_active'  => true,
        ]);

        // ── العملاء ───────────────────────────────────────────────
        $customers = collect([
            ['name' => 'Apex Solutions',  'email' => 'contact@apex.com',    'company' => 'Apex Solutions Ltd', 'industry' => 'Technology', 'status' => 'active',   'value' => 45000, 'city' => 'New York'],
            ['name' => 'Green Wave Corp', 'email' => 'info@greenwave.com',   'company' => 'Green Wave Corp',    'industry' => 'Energy',     'status' => 'active',   'value' => 28000, 'city' => 'London'],
            ['name' => 'Nova Retail',     'email' => 'hello@novaretail.com', 'company' => 'Nova Retail Inc',    'industry' => 'Retail',     'status' => 'prospect', 'value' => 12000, 'city' => 'Berlin'],
        ])->map(fn($c) => Customer::create([
            ...$c,
            'created_by'  => $manager->id,
            'assigned_to' => $emp1->id,
        ]));

        // ── المهام ────────────────────────────────────────────────
        $tasks = [
            ['title' => 'Redesign Landing Page',             'priority' => 'high',   'status' => 'in_progress',  'due_date' => now()->addDays(7)],
            ['title' => 'API Integration — Payment Gateway', 'priority' => 'urgent', 'status' => 'new',          'due_date' => now()->addDays(3)],
            ['title' => 'Database Performance Audit',        'priority' => 'medium', 'status' => 'completed',    'due_date' => now()->subDays(2),  'progress' => 100],
            ['title' => 'Q3 Report Compilation',             'priority' => 'medium', 'status' => 'under_review', 'due_date' => now()->addDays(1),  'progress' => 90],
            ['title' => 'Mobile App Testing',                'priority' => 'high',   'status' => 'new',          'due_date' => now()->addDays(14)],
        ];

        $employees = [$emp1, $emp2, $emp3];

        foreach ($tasks as $i => $td) {
            $task = Task::create([
                ...$td,
                'description' => "Detailed description for task: {$td['title']}. This task requires careful attention.",
                'created_by'  => $manager->id,
                'start_date'  => now()->subDays(3),
                'progress'    => $td['progress'] ?? rand(0, 80),
                'customer_id' => $customers[$i % 3]->id,
            ]);

            $task->assignees()->attach($employees[$i % 3]->id, [
                'assigned_by' => $manager->id,
            ]);

            TaskStatusHistory::create([
                'task_id'    => $task->id,
                'changed_by' => $manager->id,
                'old_status' => null,
                'new_status' => $task->status,
                'note'       => 'Task created by manager',
            ]);

            TaskComment::create([
                'task_id' => $task->id,
                'user_id' => $manager->id,
                'body'    => 'Please ensure all requirements are met before marking complete.',
            ]);
        }

        // ── الرسائل ───────────────────────────────────────────────
        Message::create([
            'sender_id'   => $manager->id,
            'receiver_id' => $emp1->id,
            'body'        => 'Hey Alice, can you check the landing page task?',
        ]);

        Message::create([
            'sender_id'   => $emp1->id,
            'receiver_id' => $manager->id,
            'body'        => "Sure, I'll have it done by EOD.",
        ]);

        // ── أنواع الخدمات ─────────────────────────────────────────
        Service::insert([
            ['name' => 'استضافة ويب',    'description' => 'استضافة مواقع على خوادم سحابية',   'default_price' => 299, 'billing_cycle' => 'yearly',  'icon' => '🌐', 'is_active' => 1, 'created_by' => $manager->id, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'نطاق دومين',     'description' => 'تسجيل وتجديد أسماء النطاقات',       'default_price' => 49,  'billing_cycle' => 'yearly',  'icon' => '🔗', 'is_active' => 1, 'created_by' => $manager->id, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صيانة دورية',    'description' => 'صيانة وتحديث المواقع والتطبيقات',  'default_price' => 199, 'billing_cycle' => 'monthly', 'icon' => '🔧', 'is_active' => 1, 'created_by' => $manager->id, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'شهادة SSL',      'description' => 'تأمين الاتصال بشهادة SSL/TLS',     'default_price' => 99,  'billing_cycle' => 'yearly',  'icon' => '🔒', 'is_active' => 1, 'created_by' => $manager->id, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'بريد إلكتروني', 'description' => 'خدمة البريد الإلكتروني المؤسسي',   'default_price' => 149, 'billing_cycle' => 'yearly',  'icon' => '📧', 'is_active' => 1, 'created_by' => $manager->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // جلب الخدمات بعد الإدراج
        $hosting = Service::where('name', 'استضافة ويب')->first();
        $domain  = Service::where('name', 'نطاق دومين')->first();
        $maint   = Service::where('name', 'صيانة دورية')->first();
        $ssl     = Service::where('name', 'شهادة SSL')->first();
        $email   = Service::where('name', 'بريد إلكتروني')->first();

        $apex      = $customers[0]; // Apex Solutions
        $greenwave = $customers[1]; // Green Wave Corp
        $nova      = $customers[2]; // Nova Retail

        // ── اشتراكات العملاء ──────────────────────────────────────
        CustomerService::insert([

            // ── Apex Solutions — 3 خدمات ─────────────────────────

            // استضافة نشطة تنتهي بعد ~11 شهر
            [
                'customer_id' => $apex->id,
                'service_id'  => $hosting->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->subMonths(1)->toDateString(),
                'end_date'    => now()->subMonths(1)->addYear()->toDateString(),
                'status'      => 'active',
                'price'       => 299,
                'auto_renew'  => 1,
                'notes'       => 'خادم VPS - الخطة الاحترافية',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            // دومين ينتهي خلال 20 يوم — سيُرسل تنبيه
            [
                'customer_id' => $apex->id,
                'service_id'  => $domain->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->subDays(345)->toDateString(),
                'end_date'    => now()->addDays(20)->toDateString(),
                'status'      => 'active',
                'price'       => 49,
                'auto_renew'  => 0,
                'notes'       => 'apex-solutions.com',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            // شهادة SSL منتهية منذ 5 أيام
            [
                'customer_id' => $apex->id,
                'service_id'  => $ssl->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->subYear()->toDateString(),
                'end_date'    => now()->subDays(5)->toDateString(),
                'status'      => 'expired',
                'price'       => 99,
                'auto_renew'  => 0,
                'notes'       => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            // ── Green Wave Corp — 2 خدمات ─────────────────────────

            // صيانة شهرية نشطة
            [
                'customer_id' => $greenwave->id,
                'service_id'  => $maint->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->subMonths(3)->toDateString(),
                'end_date'    => now()->addMonths(9)->toDateString(),
                'status'      => 'active',
                'price'       => 199,
                'auto_renew'  => 1,
                'notes'       => 'صيانة شهرية تشمل التحديثات الأمنية',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            // بريد إلكتروني ينتهي خلال 10 أيام — تنبيه عاجل
            [
                'customer_id' => $greenwave->id,
                'service_id'  => $email->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->subDays(355)->toDateString(),
                'end_date'    => now()->addDays(10)->toDateString(),
                'status'      => 'active',
                'price'       => 149,
                'auto_renew'  => 0,
                'notes'       => '10 صناديق بريد - الخطة الأعمال',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            // ── Nova Retail — 1 خدمة ─────────────────────────────

            // استضافة معلقة - بانتظار تأكيد العميل
            [
                'customer_id' => $nova->id,
                'service_id'  => $hosting->id,
                'created_by'  => $manager->id,
                'start_date'  => now()->toDateString(),
                'end_date'    => now()->addYear()->toDateString(),
                'status'      => 'pending',
                'price'       => 249,
                'auto_renew'  => 0,
                'notes'       => 'بانتظار تأكيد العميل وإتمام الدفع',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

        ]);
    }
}
