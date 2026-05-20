<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use App\Services\LeaveService;
use Exception;

class LeaveController extends Controller
{
    const USER_ID = 1; // Assuming a single user for simplicity

    public function index()
    {
        $leaves = Leave::where('user_id', self::USER_ID)->latest()->get();

        return view('leave', compact('leaves'));
    }

    public function store(Request $request, LeaveService $leaveService)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:255'
        ]);

        try {
            $leaveService->applyLeave($request);
            return back()->with('success', 'Leave applied successfully.');
        } catch (Exception $e) {

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}
