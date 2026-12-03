<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Employee;
use App\Models\PortalUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class Mall1TandooriSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Admin + Default Portal Users (bcrypt hashed)
        $portalUsers = [
            ['uid' => 'master-admin', 'full_name' => 'Irfan Pitafi (Master Admin)', 'username' => 'admin', 'password' => '123', 'designation' => 'Admin', 'section' => 'ALL', 'permission' => 'FULL', 'is_admin' => true],
            ['uid' => 'pu-1', 'full_name' => 'Operation Manager', 'username' => 'opmanager', 'password' => '123', 'designation' => 'Operation Manager', 'section' => 'ALL', 'permission' => 'FULL', 'is_admin' => false],
            ['uid' => 'pu-2', 'full_name' => 'GM Sb', 'username' => 'gmsb', 'password' => '123', 'designation' => 'GM Sb', 'section' => 'ALL', 'permission' => 'FULL', 'is_admin' => false],
            ['uid' => 'pu-3', 'full_name' => 'RM Sb', 'username' => 'rmsb', 'password' => '123', 'designation' => 'RM Sb', 'section' => 'ALL', 'permission' => 'FULL', 'is_admin' => false],
            ['uid' => 'pu-4', 'full_name' => 'Kitchen Supervisor', 'username' => 'supervisor1', 'password' => '123', 'designation' => 'Supervisors', 'section' => 'Kitchen', 'permission' => 'LIMITED', 'is_admin' => false],
            ['uid' => 'pu-5', 'full_name' => 'Main Gate Guard', 'username' => 'guard1', 'password' => '123', 'designation' => 'Guards', 'section' => 'Guards', 'permission' => 'LIMITED', 'is_admin' => false],
        ];

        foreach ($portalUsers as $u) {
            PortalUser::updateOrCreate(
                ['username' => $u['username']],
                array_merge($u, ['password' => Hash::make($u['password'])])
            );
        }

        // 2. Default Employees
        $employees = [
            [
                'uuid' => 'emp-1', 'emp_id' => 'M1T-101', 'name' => 'Ustad Bilal Ahmed',
                'section' => 'Kitchen', 'role' => 'Head Tandoor Master', 'whatsapp' => '03001122334',
                'cnic' => '36601-4829102-1', 'fixed_duty_start' => '13:00', 'fixed_duty_hours' => 12,
                'break_limit_mins' => 30, 'shift' => '01:00 PM - 01:00 AM',
                'notes' => 'Senior BBQ & Kitchen specialist',
                'photo_url' => 'https://ui-avatars.com/api/?name=Bilal+Ahmed&background=ea580c&color=fff&size=128',
                'payload' => ['outLogs' => [], 'activeOut' => null, 'dailyLocks' => [], 'metrics' => ['daily' => 98, 'weekly' => 95, 'monthly' => 96], 'yearlyLeaves' => ['sick' => 0, 'tour' => 0, 'wifePregnancy' => 0]],
            ],
            [
                'uuid' => 'emp-2', 'emp_id' => 'M1T-102', 'name' => 'Muhammad Irfan',
                'section' => 'Front', 'role' => 'Front Floor Supervisor', 'whatsapp' => '03704079717',
                'cnic' => '', 'fixed_duty_start' => '13:00', 'fixed_duty_hours' => 12,
                'break_limit_mins' => 30, 'shift' => '01:00 PM - 01:00 AM',
                'notes' => 'Front Dining & VIP Hall Coordinator',
                'photo_url' => 'https://ui-avatars.com/api/?name=Muhammad+Irfan&background=d97706&color=fff&size=128',
                'payload' => ['outLogs' => [], 'activeOut' => null, 'dailyLocks' => [], 'metrics' => ['daily' => 92, 'weekly' => 94, 'monthly' => 91], 'yearlyLeaves' => ['sick' => 0, 'tour' => 0, 'wifePregnancy' => 0]],
            ],
            [
                'uuid' => 'emp-3', 'emp_id' => 'M1T-103', 'name' => 'Kamran Raza',
                'section' => 'Operation', 'role' => 'Operation Coordinator', 'whatsapp' => '',
                'cnic' => '', 'fixed_duty_start' => '13:00', 'fixed_duty_hours' => 12,
                'break_limit_mins' => 30, 'shift' => '01:00 PM - 01:00 AM',
                'notes' => 'Operation & Supply Control',
                'photo_url' => 'https://ui-avatars.com/api/?name=Kamran+Raza&background=0284c7&color=fff&size=128',
                'payload' => ['outLogs' => [], 'activeOut' => null, 'dailyLocks' => [], 'metrics' => ['daily' => 84, 'weekly' => 86, 'monthly' => 85], 'yearlyLeaves' => ['sick' => 0, 'tour' => 0, 'wifePregnancy' => 0]],
            ],
            [
                'uuid' => 'emp-4', 'emp_id' => 'M1T-104', 'name' => 'Asif Ali Guard',
                'section' => 'Guards', 'role' => 'Security Guard', 'whatsapp' => '03009876543',
                'cnic' => '', 'fixed_duty_start' => '13:00', 'fixed_duty_hours' => 12,
                'break_limit_mins' => 30, 'shift' => '01:00 PM - 01:00 AM',
                'notes' => 'Main Entrance Security',
                'photo_url' => 'https://ui-avatars.com/api/?name=Asif+Ali&background=16a34a&color=fff&size=128',
                'payload' => ['outLogs' => [], 'activeOut' => null, 'dailyLocks' => [], 'metrics' => ['daily' => 95, 'weekly' => 93, 'monthly' => 94], 'yearlyLeaves' => ['sick' => 0, 'tour' => 0, 'wifePregnancy' => 0]],
            ],
            [
                'uuid' => 'emp-5', 'emp_id' => 'M1T-105', 'name' => 'Sajid Masih',
                'section' => 'Sweepers', 'role' => 'Hygiene & Sweeper Staff', 'whatsapp' => '',
                'cnic' => '', 'fixed_duty_start' => '13:00', 'fixed_duty_hours' => 12,
                'break_limit_mins' => 30, 'shift' => '01:00 PM - 01:00 AM',
                'notes' => 'Dining & Kitchen Hygiene',
                'photo_url' => 'https://ui-avatars.com/api/?name=Sajid+Masih&background=7c3aed&color=fff&size=128',
                'payload' => ['outLogs' => [], 'activeOut' => null, 'dailyLocks' => [], 'metrics' => ['daily' => 78, 'weekly' => 81, 'monthly' => 80], 'yearlyLeaves' => ['sick' => 0, 'tour' => 0, 'wifePregnancy' => 0]],
            ],
        ];

        foreach ($employees as $emp) {
            Employee::updateOrCreate(
                ['uuid' => $emp['uuid']],
                array_merge($emp, ['login_password' => Hash::make('123')])
            );
        }

        // 3. Default Settings, Sections, Designations & Admin WhatsApp Numbers
        $defaults = [
            'sections' => ['Operation', 'Kitchen', 'Front', 'Guards', 'Sweepers'],
            'designations' => ['Operation Manager', 'GM Sb', 'RM Sb', 'Supervisors', 'Guards', 'Admin', 'Employee'],
            'admin_numbers' => [
                ['id' => 'adm-owner', 'name' => 'Irfan Pitafi (Owner)', 'phone' => '03704079717', 'role' => 'Owner'],
            ],
            'recycled_ids' => [],
            'task_transfers' => [],
            'settings' => [
                'dutyStartTime' => '13:00',
                'timezone' => 'Asia/Karachi',
                'lastActivePktDate' => now('Asia/Karachi')->format('Y-m-d'),
                'voiceEnabled' => true,
                'viewportMode' => 'desktop',
                'employeeIdsEnabled' => true,
            ],
        ];

        foreach ($defaults as $key => $value) {
            AppSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
