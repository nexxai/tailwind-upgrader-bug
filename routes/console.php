<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('dues:add-to-all')
    ->daily()
    ->withoutOverlapping();
Schedule::command('backup:clean')
    ->daily()
    ->at('01:30');
Schedule::command('backup:run')
    ->daily()
    ->at('01:30');
