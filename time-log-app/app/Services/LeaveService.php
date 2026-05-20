<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\TimeLog;
use Exception;

class LeaveService
{
    const USER_ID = 1; // Assuming a single user for simplicity

    public function applyLeave($request)
    {
        $this->validateWorkReportExists(
            $request->start_date,
            $request->end_date
        );

        $this->createLeave($request);

        return true;
    }

    /**
     * Check if work report already exists
     * for any date in selected range.
     */
    private function validateWorkReportExists($startDate, $endDate)
    {
        $workLogExists = TimeLog::where('user_id', self::USER_ID)
            ->whereBetween(
                'work_date',
                [
                    $startDate,
                    $endDate
                ]
            )
            ->exists();

        if ($workLogExists) {
            throw new Exception(
                "Can't apply leave because work report already exists."
            );
        }
    }

    /**
     * Create leave entry
     */
    private function createLeave($request)
    {
        Leave::create([
            'user_id' => self::USER_ID,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description
        ]);
    }
}
