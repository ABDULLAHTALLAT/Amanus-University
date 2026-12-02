<?php

/*
 * Route definitions: console.
 *
 * @author abdullah
 */
use Illuminate\Support\Facades\Schedule;

// Keep one year of audit history.
Schedule::command('model:prune', ['--model' => [App\Models\ActivityLog::class]])->daily();
