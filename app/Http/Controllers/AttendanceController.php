<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // 1. Show the Dashboard with current status
    public function dashboard()
    {
        $user = Auth::user();

        // Check if the user has a record where 'check_out' is NULL
        $activeSession = $user->attendances()->whereNull('check_out')->first();

        // Convert to a simple boolean (True/False)
        $isWorking = $activeSession ? true : false;

        // Get the last 5 records for the history table
        $history = $user->attendances()->latest()->take(5)->get();

        return view('dashboard', compact('isWorking', 'history'));
    }

    // 2. Handle Check In
    public function checkIn()
    {
        $user = Auth::user();

        // SECURITY: Check if they are already working
        $isWorking = $user->attendances()->whereNull('check_out')->exists();

        if ($isWorking) {
            return back()->with('error', 'You are already checked in!');
        }

        // Create the record
        Attendance::create([
            'user_id' => $user->id,
            'check_in' => Carbon::now(),
            'check_out' => null,
        ]);

        return back()->with('status', 'Checked in successfully!');
    }

    // 3. Handle Check Out
    public function checkOut(Request $request)
    {
        $user = Auth::user();

        // 1. Find the open attendance record for today
        $attendance = Attendance::where('user_id', $user->id)
                                ->whereDate('check_in', Carbon::today())
                                ->whereNull('check_out') // Only find one that isn't finished
                                ->first();

        if ($attendance) {
            // 2. Update ONLY the check_out time
            $attendance->check_out = Carbon::now();
            $attendance->save();

            return redirect()->back()->with('status', 'Checked Out successfully!');
        }

        return redirect()->back()->with('error', 'You have not checked in yet.');
    }
}
