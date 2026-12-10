<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Employee;
use App\Models\PortalUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function me(Request $request): JsonResponse
    {
        $session = $request->session()->get('m1t_session');
        $hasAdmin = PortalUser::where('is_admin', true)->exists();

        return response()->json([
            'authenticated' => (bool) $session,
            'session' => $session,
            'hasAdmin' => $hasAdmin,
        ]);
    }

    public function setupAdmin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fullName' => 'required|string|max:120',
            'username' => 'required|string|max:80',
            'password' => 'required|string|min:3|max:120',
        ]);

        $admin = PortalUser::updateOrCreate(
            ['uid' => 'master-admin'],
            [
                'full_name' => trim($data['fullName']),
                'username' => strtolower(trim($data['username'])),
                'password' => Hash::make($data['password']),
                'designation' => 'Admin',
                'section' => 'ALL',
                'permission' => 'FULL',
                'is_admin' => true,
            ]
        );

        $session = [
            'name' => $admin->full_name,
            'username' => $admin->username,
            'role' => 'Master Owner / Admin',
            'section' => 'ALL',
            'branch' => 'ALL',
            'permission' => 'FULL',
            'isAdmin' => true,
            'employeeUuid' => null,
        ];

        $request->session()->put('m1t_session', $session);
        $bootstrap = app(CommandCenterController::class)->buildBootstrapPayload($request);

        return response()->json(['ok' => true, 'session' => $session, 'bootstrap' => $bootstrap]);
    }

    public function loginAdmin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = strtolower(trim($data['username']));
        $admin = PortalUser::whereRaw('LOWER(username) = ?', [$username])
            ->where('is_admin', true)
            ->first();

        if (! $admin || ! $this->verifyPassword($data['password'], $admin->password)) {
            return response()->json(['ok' => false, 'message' => 'Invalid Master Admin credentials.'], 401);
        }

        $session = [
            'name' => $admin->full_name,
            'username' => $admin->username,
            'role' => 'Master Owner / Admin',
            'section' => 'ALL',
            'branch' => 'ALL',
            'permission' => 'FULL',
            'isAdmin' => true,
            'employeeUuid' => null,
        ];

        $request->session()->put('m1t_session', $session);
        $bootstrap = app(CommandCenterController::class)->buildBootstrapPayload($request);

        return response()->json(['ok' => true, 'session' => $session, 'bootstrap' => $bootstrap]);
    }

    public function loginStaff(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'designation' => 'nullable|string',
            'section' => 'nullable|string',
        ]);

        $username = strtolower(trim($data['username']));
        $password = $data['password'];
        $section = ! empty($data['section']) ? $data['section'] : 'ALL';
        $designation = ! empty($data['designation']) ? $data['designation'] : null;

        // 1. Check Portal Users
        $portalUser = PortalUser::whereRaw('LOWER(username) = ?', [$username])->first();
        if ($portalUser && $this->verifyPassword($password, $portalUser->password)) {
            $linkedEmp = Employee::where('is_resigned', false)
                ->where(function ($q) use ($portalUser) {
                    $q->whereRaw('LOWER(emp_id) = ?', [strtolower($portalUser->username)])
                      ->orWhereRaw('LOWER(name) = ?', [strtolower($portalUser->full_name)]);
                })->first();

            $branchSetting = AppSetting::where('key', 'portal_user_branches')->first();
            $branchMap = is_array($branchSetting?->value) ? $branchSetting->value : [];
            $userBranch = $branchMap[$portalUser->uid] ?? 'ALL';

            $session = [
                'name' => $portalUser->full_name,
                'username' => $portalUser->username,
                'role' => $designation ?: $portalUser->designation,
                'section' => $section !== 'ALL' ? $section : ($portalUser->section ?: 'ALL'),
                'branch' => $userBranch ?: 'ALL',
                'permission' => $portalUser->permission ?: 'LIMITED',
                'isAdmin' => $portalUser->is_admin || $portalUser->designation === 'Admin',
                'employeeUuid' => $linkedEmp?->uuid,
            ];

            $request->session()->put('m1t_session', $session);
            $bootstrap = app(CommandCenterController::class)->buildBootstrapPayload($request);

            return response()->json(['ok' => true, 'session' => $session, 'bootstrap' => $bootstrap]);
        }

        // 2. Check Direct Employee Login (by Emp ID or Name)
        $emp = Employee::where('is_resigned', false)
            ->where(function ($q) use ($username) {
                $q->whereRaw('LOWER(emp_id) = ?', [$username])
                  ->orWhereRaw('LOWER(name) = ?', [$username]);
            })->first();

        if ($emp && $this->verifyPassword($password, $emp->login_password)) {
            $empPayload = is_array($emp->payload) ? $emp->payload : [];
            $session = [
                'name' => $emp->name,
                'username' => $emp->emp_id,
                'role' => 'Employee',
                'section' => $emp->section ?: 'Staff',
                'branch' => $empPayload['branch'] ?? 'Mall-1 Burewala (Main)',
                'permission' => 'EMPLOYEE_SELF',
                'isAdmin' => false,
                'employeeUuid' => $emp->uuid,
            ];

            $request->session()->put('m1t_session', $session);
            $bootstrap = app(CommandCenterController::class)->buildBootstrapPayload($request);

            return response()->json(['ok' => true, 'session' => $session, 'bootstrap' => $bootstrap]);
        }

        return response()->json([
            'ok' => false,
            'message' => 'Invalid username/Employee ID or password! Ask Admin to grant access.',
        ], 401);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('m1t_session');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }

    private function verifyPassword(string $plain, ?string $stored): bool
    {
        if (! $stored) {
            return $plain === '123';
        }
        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
            return Hash::check($plain, $stored);
        }

        return hash_equals($stored, $plain);
    }
}
