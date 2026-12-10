<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\AttendanceCalendarMark;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\MonthApproval;
use App\Models\OvertimeLog;
use App\Models\PortalUser;
use App\Models\TaskItem;
use App\Models\WhatsappLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommandCenterController extends Controller
{
    public function stateVersion(): JsonResponse
    {
        $row = AppSetting::where('key', 'sync_version')->first();
        $v = is_array($row?->value) ? (int) ($row->value['v'] ?? 1) : 1;

        return response()->json(['v' => $v])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function bumpSyncVersion(): int
    {
        $row = AppSetting::where('key', 'sync_version')->first();
        $next = (is_array($row?->value) ? (int) ($row->value['v'] ?? 1) : 1) + 1;
        AppSetting::updateOrCreate(['key' => 'sync_version'], ['value' => ['v' => $next]]);

        return $next;
    }

    public function bootstrap(Request $request): JsonResponse
    {
        return response()->json($this->buildBootstrapPayload($request))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function buildBootstrapPayload(Request $request): array
    {
        $activeEmployees = Employee::where('is_resigned', false)->orderBy('id')->get()->map(fn ($e) => $this->serializeEmployee($e))->values();
        $resignedEmployees = Employee::where('is_resigned', true)->orderByDesc('updated_at')->get()->map(fn ($e) => $this->serializeResigned($e))->values();

        $settingsMap = AppSetting::pluck('value', 'key');
        $portalUserBranches = is_array($settingsMap['portal_user_branches'] ?? null) ? $settingsMap['portal_user_branches'] : [];

        $portalUsers = PortalUser::where('is_admin', false)->orderBy('id')->get()->map(fn ($u) => [
            'id' => $u->uid,
            'fullName' => $u->full_name,
            'username' => $u->username,
            'password' => '',
            'hasPassword' => true,
            'designation' => $u->designation,
            'section' => $u->section,
            'branch' => $portalUserBranches[$u->uid] ?? 'ALL',
            'permission' => $u->permission,
        ])->values();

        $waLogs = WhatsappLog::orderByDesc('id')->limit(60)->get()->map(function ($w) {
            $extra = is_array($w->payload) ? $w->payload : [];
            return array_merge($extra, [
                'id' => $w->uid,
                'type' => $w->type,
                'empUuid' => $w->emp_uuid,
                'empName' => $w->emp_name,
                'title' => $w->title,
                'message' => $w->message,
            ]);
        })->values();

        $leaveRequests = LeaveRequest::orderByDesc('id')->get()->map(fn ($r) => [
            'id' => $r->uid,
            'empUuid' => $r->emp_uuid,
            'empId' => $r->emp_id,
            'empName' => $r->emp_name,
            'section' => $r->section,
            'leaveType' => $r->leave_type,
            'fromDate' => (string) $r->from_date,
            'toDate' => (string) $r->to_date,
            'days' => (float) $r->days,
            'reason' => $r->reason,
            'status' => $r->status,
            'source' => $r->source,
            'createdBy' => $r->created_by,
            'decidedBy' => $r->decided_by,
            'decidedAt' => $r->decided_at?->toISOString(),
            'createdAt' => $r->created_at?->toISOString(),
        ])->values();

        $overtimeLogs = OvertimeLog::orderByDesc('id')->get()->map(fn ($o) => [
            'id' => $o->uid,
            'empUuid' => $o->emp_uuid,
            'empId' => $o->emp_id,
            'empName' => $o->emp_name,
            'section' => $o->section,
            'fixedDutyHours' => (float) $o->fixed_duty_hours,
            'date' => (string) $o->date,
            'hours' => (float) $o->hours,
            'rateType' => $o->rate_type,
            'reason' => $o->reason,
            'status' => $o->status,
            'source' => $o->source,
            'createdBy' => $o->created_by,
            'decidedBy' => $o->decided_by,
            'decidedAt' => $o->decided_at?->toISOString(),
            'createdAt' => $o->created_at?->toISOString(),
        ])->values();

        $tasks = TaskItem::orderByDesc('id')->get()->map(function ($t) {
            $extra = is_array($t->payload) ? $t->payload : [];
            return array_merge($extra, [
                'id' => $t->uid,
                'assignedToUuid' => $t->assigned_to_uuid,
                'handoverToUuid' => $t->handover_to_uuid,
                'assignedByRole' => $t->assigned_by_role,
                'details' => $t->details,
                'qty' => $t->qty,
                'deadline' => $t->deadline,
                'status' => $t->status,
                'rating' => $t->rating,
            ]);
        })->values();

        $attCalState = [];
        foreach (AttendanceCalendarMark::all() as $mark) {
            $attCalState[$mark->emp_uuid][$mark->date_key] = $mark->payload ?: $mark->status;
        }

        $monthApprovals = [];
        foreach (MonthApproval::all() as $ma) {
            $monthApprovals[$ma->approval_key] = [
                'status' => $ma->status,
                'days' => $ma->days ?: [],
            ];
        }

        return [
            'ok' => true,
            'syncVersion' => is_array($settingsMap['sync_version'] ?? null) ? (int) ($settingsMap['sync_version']['v'] ?? 1) : 1,
            'session' => $request->session()->get('m1t_session'),
            'employees' => $activeEmployees,
            'resigned' => $resignedEmployees,
            'recycledIds' => $settingsMap['recycled_ids'] ?? [],
            'waLogs' => $waLogs,
            'sections' => $settingsMap['sections'] ?? ['Operation', 'Kitchen', 'Front', 'Guards', 'Sweepers'],
            'designations' => $settingsMap['designations'] ?? ['Operation Manager', 'GM Sb', 'RM Sb', 'Supervisors', 'Guards', 'Admin', 'Employee'],
            'portalUsers' => $portalUsers,
            'adminNumbers' => $settingsMap['admin_numbers'] ?? [],
            'settings' => $settingsMap['settings'] ?? [
                'dutyStartTime' => '13:00',
                'timezone' => 'Asia/Karachi',
                'lastActivePktDate' => now('Asia/Karachi')->format('Y-m-d'),
                'voiceEnabled' => true,
                'viewportMode' => 'desktop',
                'employeeIdsEnabled' => true,
            ],
            'leaveOvertime' => [
                'leaveRequests' => $leaveRequests,
                'overtimeLogs' => $overtimeLogs,
            ],
            'tasks' => $tasks,
            'attCalState' => $attCalState,
            'monthApprovals' => $monthApprovals,
            'taskTransfers' => $settingsMap['task_transfers'] ?? [],
        ];
    }

    public function syncCoreState(Request $request): JsonResponse
    {
        if (! $request->session()->get('m1t_session')) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }

        $data = $request->all();

        DB::transaction(function () use ($data) {
            // 1. Sync Active & Resigned Employees
            if (isset($data['employees']) && is_array($data['employees'])) {
                $activeUuids = [];
                foreach ($data['employees'] as $emp) {
                    if (empty($emp['uuid'])) continue;
                    $activeUuids[] = $emp['uuid'];
                    $existing = Employee::where('uuid', $emp['uuid'])->first();

                    $passwordHash = $existing?->login_password ?: Hash::make('123');
                    if (! empty($emp['loginPassword']) && $emp['loginPassword'] !== '••••••••') {
                        $passwordHash = Hash::make($emp['loginPassword']);
                    }

                    $photoUrl = $this->persistBase64IfNeeded($emp['photo'] ?? $emp['photo_url'] ?? null, 'photo', $emp['uuid']);
                    $cnicDocUrl = $this->persistBase64IfNeeded($emp['cnicDoc'] ?? $emp['cnic_doc_url'] ?? null, 'cnic', $emp['uuid']);

                    $payload = $emp;
                    unset($payload['photo'], $payload['cnicDoc'], $payload['loginPassword']);

                    Employee::updateOrCreate(
                        ['uuid' => $emp['uuid']],
                        [
                            'emp_id' => $emp['empId'] ?? 'M1T-000',
                            'name' => $emp['name'] ?? 'Staff',
                            'section' => $emp['section'] ?? 'Operation',
                            'role' => $emp['role'] ?? 'Staff Member',
                            'whatsapp' => $emp['whatsapp'] ?? null,
                            'cnic' => $emp['cnic'] ?? null,
                            'fixed_duty_start' => $emp['fixedDutyStart'] ?? '13:00',
                            'fixed_duty_hours' => (float) ($emp['fixedDutyHours'] ?? 12),
                            'break_limit_mins' => (int) ($emp['breakLimitMins'] ?? 30),
                            'login_password' => $passwordHash,
                            'shift' => $emp['shift'] ?? null,
                            'notes' => $emp['notes'] ?? null,
                            'photo_url' => $photoUrl,
                            'cnic_doc_url' => $cnicDocUrl,
                            'status' => $emp['status'] ?? 'UNMARKED',
                            'duty_in_time' => $emp['dutyInTime'] ?? null,
                            'duty_in_timestamp' => $emp['dutyInTimestamp'] ?? null,
                            'is_late' => (bool) ($emp['isLate'] ?? false),
                            'late_minutes' => (int) ($emp['lateMinutes'] ?? 0),
                            'absent_reason' => $emp['absentReason'] ?? null,
                            'leave_type' => $emp['leaveType'] ?? null,
                            'total_worked_minutes' => (int) ($emp['totalWorkedMinutes'] ?? 0),
                            'monthly_leaves_count' => (int) ($emp['monthlyLeavesCount'] ?? 0),
                            'weekly_leaves_count' => (int) ($emp['weeklyLeavesCount'] ?? 0),
                            'sequential_absent_days' => (int) ($emp['sequentialAbsentDays'] ?? 0),
                            'hidden_from_panel' => (bool) ($emp['hiddenFromPanel'] ?? false),
                            'is_resigned' => false,
                            'payload' => $payload,
                        ]
                    );
                }

                // Sync Resigned Records
                $resignedUuids = [];
                if (isset($data['resigned']) && is_array($data['resigned'])) {
                    foreach ($data['resigned'] as $res) {
                        $uuid = $res['uuid'] ?? ('res-' . ($res['empId'] ?? Str::random(8)));
                        $resignedUuids[] = $uuid;
                        $existing = Employee::where('uuid', $uuid)->first();
                        Employee::updateOrCreate(
                            ['uuid' => $uuid],
                            [
                                'emp_id' => $res['empId'] ?? 'M1T-RES',
                                'name' => $res['name'] ?? 'Resigned Staff',
                                'section' => $res['section'] ?? 'Operation',
                                'role' => $res['role'] ?? 'Staff',
                                'whatsapp' => $res['whatsapp'] ?? null,
                                'cnic' => $res['cnic'] ?? null,
                                'login_password' => $existing?->login_password ?: Hash::make('123'),
                                'photo_url' => $this->persistBase64IfNeeded($res['photo'] ?? null, 'photo', $uuid),
                                'is_resigned' => true,
                                'payload' => $res,
                            ]
                        );
                    }
                }

                // Delete removed employees/resigned records
                $keepUuids = array_unique(array_merge($activeUuids, $resignedUuids));
                if (! empty($keepUuids)) {
                    Employee::whereNotIn('uuid', $keepUuids)->delete();
                }
            }

            // 2. Sync Portal Users (non-admin) & their Branch assignments
            if (isset($data['portalUsers']) && is_array($data['portalUsers'])) {
                $keepUids = [];
                $branchMap = [];
                foreach ($data['portalUsers'] as $u) {
                    if (empty($u['username'])) continue;
                    $uid = $u['id'] ?? ('pu-' . Str::random(6));
                    $keepUids[] = $uid;
                    $branchMap[$uid] = ! empty($u['branch']) ? $u['branch'] : 'ALL';
                    $existing = PortalUser::where('uid', $uid)->orWhere('username', $u['username'])->first();
                    $passwordHash = $existing?->password ?: Hash::make('123');
                    if (! empty($u['password'])) {
                        $passwordHash = Hash::make($u['password']);
                    }
                    PortalUser::updateOrCreate(
                        ['uid' => $uid],
                        [
                            'full_name' => $u['fullName'] ?? $u['username'],
                            'username' => strtolower(trim($u['username'])),
                            'password' => $passwordHash,
                            'designation' => $u['designation'] ?? 'Staff',
                            'section' => $u['section'] ?? 'ALL',
                            'permission' => $u['permission'] ?? 'LIMITED',
                            'is_admin' => false,
                        ]
                    );
                }
                PortalUser::where('is_admin', false)->whereNotIn('uid', $keepUids)->delete();
                AppSetting::updateOrCreate(['key' => 'portal_user_branches'], ['value' => $branchMap]);
            }

            // 3. Sync WhatsApp Logs (latest 50 for fast TiDB sync)
            if (isset($data['waLogs']) && is_array($data['waLogs'])) {
                $keepWa = [];
                foreach (array_slice($data['waLogs'], 0, 50) as $idx => $w) {
                    $uid = $w['id'] ?? ('wa-' . md5(($w['title'] ?? '') . ($w['time'] ?? $idx) . ($w['message'] ?? '')));
                    $keepWa[] = $uid;
                    WhatsappLog::updateOrCreate(
                        ['uid' => $uid],
                        [
                            'type' => $w['type'] ?? 'ALERT',
                            'emp_uuid' => $w['empUuid'] ?? null,
                            'emp_name' => $w['empName'] ?? null,
                            'title' => $w['title'] ?? 'WhatsApp Alert',
                            'message' => $w['message'] ?? '',
                            'payload' => $w,
                        ]
                    );
                }
                if (empty($keepWa)) {
                    WhatsappLog::query()->delete();
                } else {
                    WhatsappLog::whereNotIn('uid', $keepWa)->delete();
                }
            }

            // 4. Sync Settings, Sections, Designations, Admin Numbers, Recycled IDs
            $settingPairs = [
                'settings' => $data['settings'] ?? null,
                'sections' => $data['sections'] ?? null,
                'designations' => $data['designations'] ?? null,
                'admin_numbers' => $data['adminNumbers'] ?? null,
                'recycled_ids' => $data['recycledIds'] ?? null,
            ];
            foreach ($settingPairs as $k => $v) {
                if ($v !== null) {
                    AppSetting::updateOrCreate(['key' => $k], ['value' => $v]);
                }
            }
        });

        $syncVersion = $this->bumpSyncVersion();

        return response()->json(['ok' => true, 'syncVersion' => $syncVersion, 'syncedAt' => now('Asia/Karachi')->toISOString()]);
    }

    public function syncLeaveOvertime(Request $request): JsonResponse
    {
        if (! $request->session()->get('m1t_session')) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }

        $leaves = $request->input('leaveRequests', []);
        $overtimes = $request->input('overtimeLogs', []);

        DB::transaction(function () use ($leaves, $overtimes) {
            $keepLeaves = [];
            foreach ($leaves as $r) {
                if (empty($r['id'])) continue;
                $keepLeaves[] = $r['id'];
                LeaveRequest::updateOrCreate(
                    ['uid' => $r['id']],
                    [
                        'emp_uuid' => $r['empUuid'] ?? '',
                        'emp_id' => $r['empId'] ?? null,
                        'emp_name' => $r['empName'] ?? 'Staff',
                        'section' => $r['section'] ?? null,
                        'leave_type' => $r['leaveType'] ?? 'Casual Leave',
                        'from_date' => $r['fromDate'] ?? now('Asia/Karachi')->format('Y-m-d'),
                        'to_date' => $r['toDate'] ?? now('Asia/Karachi')->format('Y-m-d'),
                        'days' => (float) ($r['days'] ?? 1),
                        'reason' => $r['reason'] ?? null,
                        'status' => $r['status'] ?? 'PENDING',
                        'source' => $r['source'] ?? 'MANUAL',
                        'created_by' => $r['createdBy'] ?? null,
                        'decided_by' => $r['decidedBy'] ?? null,
                        'decided_at' => ! empty($r['decidedAt']) ? $r['decidedAt'] : null,
                    ]
                );
            }
            if (empty($keepLeaves)) {
                LeaveRequest::query()->delete();
            } else {
                LeaveRequest::whereNotIn('uid', $keepLeaves)->delete();
            }

            $keepOt = [];
            foreach ($overtimes as $o) {
                if (empty($o['id'])) continue;
                $keepOt[] = $o['id'];
                OvertimeLog::updateOrCreate(
                    ['uid' => $o['id']],
                    [
                        'emp_uuid' => $o['empUuid'] ?? '',
                        'emp_id' => $o['empId'] ?? null,
                        'emp_name' => $o['empName'] ?? 'Staff',
                        'section' => $o['section'] ?? null,
                        'fixed_duty_hours' => (float) ($o['fixedDutyHours'] ?? 12),
                        'date' => $o['date'] ?? now('Asia/Karachi')->format('Y-m-d'),
                        'hours' => (float) ($o['hours'] ?? 0),
                        'rate_type' => $o['rateType'] ?? 'Standard (1.5x)',
                        'reason' => $o['reason'] ?? null,
                        'status' => $o['status'] ?? 'PENDING',
                        'source' => $o['source'] ?? 'MANUAL',
                        'created_by' => $o['createdBy'] ?? null,
                        'decided_by' => $o['decidedBy'] ?? null,
                        'decided_at' => ! empty($o['decidedAt']) ? $o['decidedAt'] : null,
                    ]
                );
            }
            if (empty($keepOt)) {
                OvertimeLog::query()->delete();
            } else {
                OvertimeLog::whereNotIn('uid', $keepOt)->delete();
            }
        });

        $syncVersion = $this->bumpSyncVersion();

        return response()->json(['ok' => true, 'syncVersion' => $syncVersion]);
    }

    public function syncTasksAndCalendar(Request $request): JsonResponse
    {
        if (! $request->session()->get('m1t_session')) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }

        $tasks = $request->input('tasks');
        $attCal = $request->input('attCalState');
        $monthApprovals = $request->input('monthApprovals');
        $taskTransfers = $request->input('taskTransfers');

        DB::transaction(function () use ($tasks, $attCal, $monthApprovals, $taskTransfers) {
            if (is_array($tasks)) {
                $keep = [];
                foreach ($tasks as $t) {
                    if (empty($t['id'])) continue;
                    $keep[] = $t['id'];
                    TaskItem::updateOrCreate(
                        ['uid' => $t['id']],
                        [
                            'assigned_to_uuid' => $t['assignedToUuid'] ?? null,
                            'handover_to_uuid' => $t['handoverToUuid'] ?? null,
                            'assigned_by_role' => $t['assignedByRole'] ?? 'Admin',
                            'details' => $t['details'] ?? '',
                            'qty' => (int) ($t['qty'] ?? 1),
                            'deadline' => $t['deadline'] ?? null,
                            'status' => $t['status'] ?? 'Pending Task',
                            'rating' => isset($t['rating']) ? (int) $t['rating'] : null,
                            'payload' => $t,
                        ]
                    );
                }
                if (empty($keep)) {
                    TaskItem::query()->delete();
                } else {
                    TaskItem::whereNotIn('uid', $keep)->delete();
                }
            }

            if (is_array($attCal)) {
                foreach ($attCal as $empUuid => $dates) {
                    if (! is_array($dates)) continue;
                    $keepDates = [];
                    foreach ($dates as $dateKey => $val) {
                        $keepDates[] = $dateKey;
                        $statusStr = is_array($val) ? ($val['status'] ?? 'Present') : (string) $val;
                        AttendanceCalendarMark::updateOrCreate(
                            ['emp_uuid' => $empUuid, 'date_key' => $dateKey],
                            ['status' => $statusStr, 'payload' => is_array($val) ? $val : ['status' => $statusStr]]
                        );
                    }
                    AttendanceCalendarMark::where('emp_uuid', $empUuid)->whereNotIn('date_key', $keepDates)->delete();
                }
            }

            if (is_array($monthApprovals)) {
                foreach ($monthApprovals as $key => $entry) {
                    [$empUuid, $monthPrefix] = array_pad(explode('_', $key, 2), 2, '');
                    MonthApproval::updateOrCreate(
                        ['approval_key' => $key],
                        [
                            'emp_uuid' => $empUuid,
                            'month_prefix' => $monthPrefix,
                            'status' => $entry['status'] ?? 'NOT_SUBMITTED',
                            'days' => $entry['days'] ?? [],
                        ]
                    );
                }
            }

            if (is_array($taskTransfers)) {
                AppSetting::updateOrCreate(['key' => 'task_transfers'], ['value' => $taskTransfers]);
            }
        });

        $syncVersion = $this->bumpSyncVersion();

        return response()->json(['ok' => true, 'syncVersion' => $syncVersion]);
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        if (! $request->session()->get('m1t_session')) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'file' => 'required|image|max:5120',
            'kind' => 'nullable|string|in:photo,cnic',
        ]);

        $kind = $request->input('kind', 'photo');
        $path = $request->file('file')->store("employees/{$kind}", 'public');

        return response()->json([
            'ok' => true,
            'url' => Storage::url($path),
            'path' => $path,
        ]);
    }

    public function sendGmailNotification(Request $request): JsonResponse
    {
        if (! $request->session()->get('m1t_session')) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }

        $data = $request->validate([
            'to' => 'required|string|max:500',
            'subject' => 'required|string|max:200',
            'body' => 'required|string|max:4000',
            'meta' => 'nullable|array',
        ]);

        $recipients = array_values(array_filter(array_map('trim', explode(',', $data['to'])), fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)));
        if (empty($recipients)) {
            return response()->json(['ok' => false, 'message' => 'Please enter a valid Gmail address.'], 422);
        }

        if (config('mail.default') === 'log' || empty(config('mail.mailers.smtp.username'))) {
            return response()->json([
                'ok' => false,
                'message' => 'Gmail SMTP not configured yet. Add MAIL_MAILER=smtp, MAIL_HOST=smtp.gmail.com, MAIL_PORT=587, MAIL_USERNAME, MAIL_PASSWORD (Gmail App Password) in Vercel env vars.',
            ], 400);
        }

        try {
            $meta = is_array($data['meta'] ?? null) ? $data['meta'] : [];
            $viewData = [
                'subjectLine' => $data['subject'],
                'plainBody' => $data['body'],
                'meta' => $meta,
            ];

            Mail::send(
                ['html' => 'emails.executive-notification'],
                $viewData,
                function ($message) use ($recipients, $data) {
                    $message->to($recipients)->subject($data['subject']);
                }
            );

            return response()->json([
                'ok' => true,
                'message' => 'Gmail notification sent to ' . implode(', ', $recipients),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gmail SMTP Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function cronRollover(Request $request): JsonResponse
    {
        $secret = env('CRON_SECRET');
        if ($secret && $request->bearerToken() !== $secret && $request->query('secret') !== $secret && ! $request->header('x-vercel-cron')) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized cron request'], 401);
        }

        Artisan::call('attendance:rollover');

        return response()->json([
            'ok' => true,
            'output' => trim(Artisan::output()),
            'ranAtPkt' => now('Asia/Karachi')->toDateTimeString(),
        ]);
    }

    public function setupMigrate(Request $request): JsonResponse
    {
        $secret = env('SETUP_SECRET') ?: env('CRON_SECRET') ?: 'm1t-setup-2026';
        if ($request->query('secret') !== $secret && $request->bearerToken() !== $secret) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized setup request. Pass ?secret=...'], 401);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            $migrateOut = trim(Artisan::output());

            Artisan::call('db:seed', ['--force' => true]);
            $seedOut = trim(Artisan::output());

            return response()->json([
                'ok' => true,
                'message' => 'TiDB MySQL tables migrated & seeded successfully!',
                'migrate' => $migrateOut,
                'seed' => $seedOut,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage(),
                'dbHost' => config('database.connections.mysql.host'),
                'dbPort' => config('database.connections.mysql.port'),
                'dbDatabase' => config('database.connections.mysql.database'),
                'dbUsername' => config('database.connections.mysql.username'),
                'sslOptions' => config('database.connections.mysql.options'),
            ], 500);
        }
    }

    private function persistBase64IfNeeded(?string $value, string $kind, string $uuid): ?string
    {
        if (! $value) return null;
        if (! str_starts_with($value, 'data:image/')) {
            return $value;
        }
        // On Vercel serverless (read-only filesystem), keep compressed Base64 safely in TiDB LONGTEXT
        if (env('MEDIA_STORAGE_MODE') === 'database' || env('VERCEL')) {
            return $value;
        }
        if (preg_match('/^data:image\/(png|jpe?g|webp|gif);base64,(.+)$/i', $value, $m)) {
            $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
            $binary = base64_decode($m[2]);
            if ($binary !== false) {
                $filename = "employees/{$kind}/{$uuid}-" . substr(md5($binary), 0, 10) . ".{$ext}";
                Storage::disk('public')->put($filename, $binary);
                return Storage::url($filename);
            }
        }
        return $value;
    }

    private function serializeEmployee(Employee $e): array
    {
        $base = is_array($e->payload) ? $e->payload : [];
        return array_merge($base, [
            'uuid' => $e->uuid,
            'empId' => $e->emp_id,
            'name' => $e->name,
            'section' => $e->section,
            'role' => $e->role,
            'whatsapp' => $e->whatsapp ?? '',
            'cnic' => $e->cnic ?? '',
            'fixedDutyStart' => $e->fixed_duty_start,
            'fixedDutyHours' => (float) $e->fixed_duty_hours,
            'breakLimitMins' => (int) $e->break_limit_mins,
            'loginPassword' => '••••••••',
            'shift' => $e->shift ?? '01:00 PM - 01:00 AM',
            'notes' => $e->notes ?? '',
            'photo' => $e->photo_url ?? '',
            'cnicDoc' => $e->cnic_doc_url ?? '',
            'status' => $e->status,
            'dutyInTime' => $e->duty_in_time ?? '',
            'dutyInTimestamp' => $e->duty_in_timestamp,
            'isLate' => (bool) $e->is_late,
            'lateMinutes' => (int) $e->late_minutes,
            'absentReason' => $e->absent_reason ?? '',
            'leaveType' => $e->leave_type ?? '',
            'totalWorkedMinutes' => (int) $e->total_worked_minutes,
            'monthlyLeavesCount' => (int) $e->monthly_leaves_count,
            'weeklyLeavesCount' => (int) $e->weekly_leaves_count,
            'sequentialAbsentDays' => (int) $e->sequential_absent_days,
            'hiddenFromPanel' => (bool) $e->hidden_from_panel,
        ]);
    }

    private function serializeResigned(Employee $e): array
    {
        $base = is_array($e->payload) ? $e->payload : [];
        return array_merge($base, [
            'uuid' => $e->uuid,
            'empId' => $e->emp_id,
            'name' => $e->name,
            'section' => $e->section,
            'role' => $e->role,
            'photo' => $e->photo_url ?? ($base['photo'] ?? ''),
        ]);
    }
}
