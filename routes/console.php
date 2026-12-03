<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('attendance:rollover')
    ->dailyAt('00:00')
    ->timezone('Asia/Karachi');
