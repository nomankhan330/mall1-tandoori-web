<?php

namespace Tests\Feature;

use Database\Seeders\Mall1TandooriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandCenterApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_exact_ui_with_laravel_bridge(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('MALL1 TANDOORI');
        $response->assertSee('Leave & Overtime', false);
        $response->assertSee('/js/laravel-api-bridge.js');
    }

    public function test_admin_and_employee_auth_and_mysql_sync_flow(): void
    {
        $this->seed(Mall1TandooriSeeder::class);

        // 1. Wrong password rejected
        $this->postJson('/api/auth/login-admin', [
            'username' => 'admin',
            'password' => 'wrong',
        ])->assertStatus(401);

        // 2. Correct Admin login succeeds
        $this->postJson('/api/auth/login-admin', [
            'username' => 'admin',
            'password' => '123',
        ])->assertOk()->assertJsonPath('ok', true)->assertJsonPath('session.isAdmin', true);

        // 3. Bootstrap returns seeded employees & settings
        $boot = $this->getJson('/api/state/bootstrap')->assertOk();
        $boot->assertJsonCount(5, 'employees');
        $boot->assertJsonPath('session.username', 'admin');

        // 4. Sync Leave & Overtime to MySQL
        $this->postJson('/api/leave-overtime/sync', [
            'leaveRequests' => [[
                'id' => 'LR-TEST-1',
                'empUuid' => 'emp-2',
                'empId' => 'M1T-102',
                'empName' => 'Muhammad Irfan',
                'section' => 'Front',
                'leaveType' => 'Sick Leave',
                'fromDate' => '2026-12-03',
                'toDate' => '2026-12-03',
                'days' => 1,
                'reason' => 'Medical rest',
                'status' => 'APPROVED',
            ]],
            'overtimeLogs' => [[
                'id' => 'OT-TEST-1',
                'empUuid' => 'emp-1',
                'empId' => 'M1T-101',
                'empName' => 'Ustad Bilal Ahmed',
                'section' => 'Kitchen',
                'fixedDutyHours' => 12,
                'date' => '2026-12-03',
                'hours' => 2.5,
                'rateType' => 'Standard (1.5x)',
                'reason' => 'Dinner rush',
                'status' => 'APPROVED',
            ]],
        ])->assertOk();

        // Verify persisted in MySQL & returned by bootstrap
        $this->assertDatabaseHas('leave_requests', ['uid' => 'LR-TEST-1', 'status' => 'APPROVED']);
        $this->assertDatabaseHas('overtime_logs', ['uid' => 'OT-TEST-1', 'hours' => 2.5]);

        // 5. Logout & Direct Employee Login (M1T-101 / 123)
        $this->postJson('/api/auth/logout')->assertOk();
        $this->postJson('/api/auth/login-staff', [
            'username' => 'M1T-101',
            'password' => '123',
        ])->assertOk()->assertJsonPath('session.permission', 'EMPLOYEE_SELF');
    }
}
