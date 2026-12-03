<?php

namespace App\Console\Commands;

use App\Models\AppSetting;
use App\Models\Employee;
use Illuminate\Console\Command;

class AttendanceMidnightRollover extends Command
{
    protected $signature = 'attendance:rollover';

    protected $description = 'Reset daily attendance status at 12:00 AM PKT (Asia/Karachi)';

    public function handle(): int
    {
        $todayPkt = now('Asia/Karachi')->format('Y-m-d');
        $settingRow = AppSetting::firstOrCreate(['key' => 'settings'], ['value' => []]);
        $settings = is_array($settingRow->value) ? $settingRow->value : [];

        if (($settings['lastActivePktDate'] ?? '') === $todayPkt) {
            $this->info("Already rolled over for {$todayPkt}.");
            return self::SUCCESS;
        }

        Employee::where('is_resigned', false)->chunkById(100, function ($employees) {
            foreach ($employees as $emp) {
                $payload = is_array($emp->payload) ? $emp->payload : [];
                $payload['activeOut'] = null;
                $payload['dailyLocks'] = [];

                $emp->update([
                    'status' => 'UNMARKED',
                    'duty_in_time' => null,
                    'duty_in_timestamp' => null,
                    'is_late' => false,
                    'late_minutes' => 0,
                    'absent_reason' => null,
                    'leave_type' => null,
                    'payload' => $payload,
                ]);
            }
        });

        $settings['lastActivePktDate'] = $todayPkt;
        $settingRow->update(['value' => $settings]);
        $this->info("Midnight rollover completed for {$todayPkt} PKT.");

        return self::SUCCESS;
    }
}
