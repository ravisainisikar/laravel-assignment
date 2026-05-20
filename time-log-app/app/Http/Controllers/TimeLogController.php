<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;
use App\Services\TimeLogService;
use App\Http\Requests\TimeLogRequest;
use Exception;

class TimeLogController extends Controller
{
    const USER_ID = 1;

    public function index()
    {
        $projects = Project::all();
        $timeLogs = User::find(TimeLogController::USER_ID)->timeLogs()->with('project')->get();
        return view('time-log', compact('projects', 'timeLogs'));
    }

    public function store(TimeLogRequest  $request, TimeLogService $timeLogService)
    {
        try {

            $timeLogService->saveTimeLogs($request);
            return back()->with('success', 'Time log saved successfully.');

        } catch (Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}
