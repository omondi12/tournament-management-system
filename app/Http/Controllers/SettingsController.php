<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $autoAllocate = Setting::get('auto_allocate_points', 0);
        $pointsForWin = Setting::get('points_for_win', 3);
        $pointsForDraw = Setting::get('points_for_draw', 1);

        return view('settings.index', compact('autoAllocate', 'pointsForWin', 'pointsForDraw'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'auto_allocate_points' => 'required|boolean',
            'points_for_win' => 'required|integer|min:1',
            'points_for_draw' => 'required|integer|min:0',
        ]);

        Setting::set('auto_allocate_points', $request->auto_allocate_points);
        Setting::set('points_for_win', $request->points_for_win);
        Setting::set('points_for_draw', $request->points_for_draw);

        return back()->with('success', 'Settings updated successfully!');
    }
}
