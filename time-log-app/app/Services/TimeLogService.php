<?php

namespace App\Services;

use App\Models\TimeLog;
use App\Models\Leave;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class TimeLogService
{
    const USER_ID = 1;
    const MAX_TASK_HOURS = 10;
    const DAILY_LIMIT_MINUTES = 600; // 10 hours in minutes

    public function saveTimeLogs(Request $request)
    {
        $date = $request->work_date;

        $this->validateTaskDate($date);

        if ($this->leaveExists($date)) {
            throw new Exception(
                'Cannot save time logs for a date you have applied leave for.'
            );
        }

        $existingMinutes = $this->getExistingMinutes($date);

        if (empty($request->tasks)) {
            throw new Exception(
                'Please add at least one task.'
            );
        }

        $taskRecords = [];
        $totalMinutes = 0;
        foreach ($request->tasks as $task) {
            $time = $this->validateTimeInput($task['time']);

            // Convert to minutes
            $taskMinutes = ($time['hours'] * 60) + $time['minutes'];
            $totalMinutes += $taskMinutes;

            $taskRecords[] = [
                'user_id' => self::USER_ID,
                'project_id' => $task['project_id'],
                'work_date' => $date,
                'task_description' => $task['task_description'],
                'minutes' => $taskMinutes
            ];
        }

        if (($existingMinutes + $totalMinutes) > self::DAILY_LIMIT_MINUTES) {
            throw new Exception(
                'Daily time limit is 10 hours only.'
            );
        }

        foreach ($taskRecords as $record) {
            TimeLog::create($record);
        }

        return true;
    }

    /**
     * Validate time input.
     */
    private function validateTimeInput($time)
    {
        preg_match('/(\d+):(\d+)/', $time, $timeSplit);

        //Check if the given time is in correct format
        if (empty($timeSplit)) {
            throw new Exception(
                'Time must be entered as numeric hours and minutes in HH:MM format.'
            );
        }

        $hours = $timeSplit[1] ?? 0;
        $minutes = $timeSplit[2] ?? 0;

        if ($hours < 0 || $minutes < 0) {
            throw new Exception(
                'Hours and minutes cannot be negative.'
            );
        }

        if ($minutes > 59) {
            throw new Exception(
                'Minutes must be between 0 and 59.'
            );
        }

        if ($hours > self::MAX_TASK_HOURS) {
            throw new Exception(
                sprintf(
                    'Task cannot exceed %d hours.',
                    self::MAX_TASK_HOURS
                )
            );
        }

        if ($hours == 0 && $minutes == 0) {
            throw new Exception(
                'Time should be greater than 0.'
            );
        }

        return ['hours' => $hours, 'minutes' => $minutes];
    }

    /**
     * Validate task date.
     */
    private function validateTaskDate($date)
    {
        $workDate = Carbon::parse($date);

        if ($workDate->isFuture()) {
            throw new Exception(
                'Future dates are not allowed.'
            );
        }
    }

    /**
     * Check if leave exists for the given date.
     */
    private function leaveExists($date)
    {
        return Leave::where('user_id', self::USER_ID)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->exists();
    }

    /**
     * Get already logged minutes for the given date.
     */
    private function getExistingMinutes($date)
    {
        return TimeLog::where('user_id', self::USER_ID)
            ->where('work_date', $date)
            ->sum('minutes');
    }
}
