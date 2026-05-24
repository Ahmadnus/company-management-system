<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::create([
            'name'       => 'Sarah Mitchell',
            'email'      => 'manager@taskflow.com',
            'password'   => Hash::make('password'),
            'role'       => 'manager',
            'department' => 'Management',
            'position'   => 'Project Manager',
            'is_active'  => true,
        ]);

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

        $employees = collect([$emp1, $emp2, $emp3]);

        $customers = collect([
            [
                'name'      => 'Apex Solutions',
                'email'     => 'contact@apex.com',
                'company'   => 'Apex Solutions Ltd',
                'industry'  => 'Technology',
                'phone'     => '+1 212 555 0101',
                'address'   => 'New York, USA',
                'city'      => 'New York',
                'country'   => 'USA',
                'status'    => 'active',
                'source'    => 'website',
                'value'     => 45000,
                'avatar'    => null,
                'assigned'  => $emp1->id,
            ],
            [
                'name'      => 'Green Wave Corp',
                'email'     => 'info@greenwave.com',
                'company'   => 'Green Wave Corp',
                'industry'  => 'Energy',
                'phone'     => '+44 20 5555 0102',
                'address'   => 'London, UK',
                'city'      => 'London',
                'country'   => 'UK',
                'status'    => 'active',
                'source'    => 'referral',
                'value'     => 28000,
                'avatar'    => null,
                'assigned'  => $emp2->id,
            ],
            [
                'name'      => 'Nova Retail',
                'email'     => 'hello@novaretail.com',
                'company'   => 'Nova Retail Inc',
                'industry'  => 'Retail',
                'phone'     => '+49 30 5555 0103',
                'address'   => 'Berlin, Germany',
                'city'      => 'Berlin',
                'country'   => 'Germany',
                'status'    => 'prospect',
                'source'    => 'website',
                'value'     => 12000,
                'avatar'    => null,
                'assigned'  => $emp3->id,
            ],
        ])->map(function ($customer, $index) use ($manager, $employees) {
            return Customer::create([
                'name'        => $customer['name'],
                'email'       => $customer['email'],
                'phone'       => $customer['phone'],
                'company'     => $customer['company'],
                'industry'    => $customer['industry'],
                'address'     => $customer['address'],
                'city'        => $customer['city'],
                'country'     => $customer['country'],
                'status'      => $customer['status'],
                'source'      => $customer['source'],
                'value'       => $customer['value'],
                'avatar'      => $customer['avatar'],
                'assigned_to' => $employees[$index % $employees->count()]->id,
                'created_by'  => $manager->id,
            ]);
        });

        CustomerNote::create([
            'customer_id' => $customers[0]->id,
            'user_id'     => $manager->id,
            'title'       => 'Support priority',
            'body'        => 'Client requested faster response time for support tickets.',
            'is_private'  => true,
        ]);

        CustomerNote::create([
            'customer_id' => $customers[1]->id,
            'user_id'     => $emp2->id,
            'title'       => 'Design updates',
            'body'        => 'Asked for weekly progress updates during the design phase.',
            'is_private'  => true,
        ]);

        CustomerNote::create([
            'customer_id' => $customers[2]->id,
            'user_id'     => $emp3->id,
            'title'       => 'Sales follow-up',
            'body'        => 'Prospect asked for a proposal and price breakdown.',
            'is_private'  => true,
        ]);
    }
}