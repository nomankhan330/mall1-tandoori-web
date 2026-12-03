<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_users', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 64)->unique();
            $table->string('full_name');
            $table->string('username', 100)->unique();
            $table->string('password');
            $table->string('designation', 100)->default('Admin');
            $table->string('section', 100)->default('ALL');
            $table->string('permission', 50)->default('LIMITED');
            $table->boolean('is_admin')->default(false);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 64)->unique();
            $table->string('emp_id', 50)->index();
            $table->string('name');
            $table->string('section', 100)->default('Operation');
            $table->string('role', 120)->default('Staff Member');
            $table->string('whatsapp', 40)->nullable();
            $table->string('cnic', 40)->nullable();
            $table->string('fixed_duty_start', 16)->default('13:00');
            $table->decimal('fixed_duty_hours', 5, 2)->default(12);
            $table->unsignedInteger('break_limit_mins')->default(30);
            $table->string('login_password');
            $table->string('shift', 100)->nullable();
            $table->text('notes')->nullable();
            $table->longText('photo_url')->nullable();
            $table->longText('cnic_doc_url')->nullable();
            $table->string('status', 32)->default('UNMARKED')->index();
            $table->string('duty_in_time', 32)->nullable();
            $table->unsignedBigInteger('duty_in_timestamp')->nullable();
            $table->boolean('is_late')->default(false);
            $table->unsignedInteger('late_minutes')->default(0);
            $table->string('absent_reason')->nullable();
            $table->string('leave_type', 80)->nullable();
            $table->unsignedInteger('total_worked_minutes')->default(0);
            $table->unsignedInteger('monthly_leaves_count')->default(0);
            $table->unsignedInteger('weekly_leaves_count')->default(0);
            $table->unsignedInteger('sequential_absent_days')->default(0);
            $table->boolean('hidden_from_panel')->default(false);
            $table->boolean('is_resigned')->default(false)->index();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 64)->unique();
            $table->string('emp_uuid', 64)->index();
            $table->string('emp_id', 50)->nullable();
            $table->string('emp_name');
            $table->string('section', 100)->nullable();
            $table->string('leave_type', 80);
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('days', 5, 1)->default(1);
            $table->text('reason')->nullable();
            $table->string('status', 32)->default('PENDING')->index();
            $table->string('source', 40)->default('MANUAL');
            $table->string('created_by', 120)->nullable();
            $table->string('decided_by', 120)->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        Schema::create('overtime_logs', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 64)->unique();
            $table->string('emp_uuid', 64)->index();
            $table->string('emp_id', 50)->nullable();
            $table->string('emp_name');
            $table->string('section', 100)->nullable();
            $table->decimal('fixed_duty_hours', 5, 2)->default(12);
            $table->date('date');
            $table->decimal('hours', 6, 2);
            $table->string('rate_type', 80)->default('Standard (1.5x)');
            $table->text('reason')->nullable();
            $table->string('status', 32)->default('PENDING')->index();
            $table->string('source', 40)->default('MANUAL');
            $table->string('created_by', 120)->nullable();
            $table->string('decided_by', 120)->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 64)->unique();
            $table->string('assigned_to_uuid', 64)->nullable()->index();
            $table->string('handover_to_uuid', 64)->nullable();
            $table->string('assigned_by_role', 80)->nullable();
            $table->text('details');
            $table->unsignedInteger('qty')->default(1);
            $table->string('deadline', 64)->nullable();
            $table->string('status', 64)->default('Pending Task')->index();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_calendar_marks', function (Blueprint $table) {
            $table->id();
            $table->string('emp_uuid', 64)->index();
            $table->string('date_key', 16)->index();
            $table->string('status', 32);
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->unique(['emp_uuid', 'date_key']);
        });

        Schema::create('month_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('approval_key', 100)->unique();
            $table->string('emp_uuid', 64)->index();
            $table->string('month_prefix', 16)->index();
            $table->string('status', 32)->default('NOT_SUBMITTED');
            $table->json('days')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 64)->unique();
            $table->string('type', 64)->nullable();
            $table->string('emp_uuid', 64)->nullable();
            $table->string('emp_name', 120)->nullable();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('month_approvals');
        Schema::dropIfExists('attendance_calendar_marks');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('overtime_logs');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('portal_users');
    }
};
