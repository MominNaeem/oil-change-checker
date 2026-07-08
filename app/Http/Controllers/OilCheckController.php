<?php

namespace App\Http\Controllers;

use App\Models\OilCheck;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OilCheckController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'current_odometer' => ['required', 'integer', 'min:0'],
            'last_oil_change_date' => ['required', 'date', 'before:today'],
            'last_oil_change_odometer' => ['required', 'integer', 'min:0', 'lte:current_odometer'],
        ]);

        $kmSinceChange = $validated['current_odometer'] - $validated['last_oil_change_odometer'];
        $monthsSinceChange = Carbon::parse($validated['last_oil_change_date'])->diffInMonths(Carbon::today());

        $needsOilChange = $kmSinceChange > 5000 || $monthsSinceChange > 6;

        $record = OilCheck::create([
            'current_odometer' => $validated['current_odometer'],
            'last_oil_change_date' => $validated['last_oil_change_date'],
            'last_oil_change_odometer' => $validated['last_oil_change_odometer'],
            'needs_oil_change' => $needsOilChange,
        ]);

        return redirect()->route('result', $record->id);
    }

    public function result(OilCheck $oilCheck)
    {
        return view('result', ['check' => $oilCheck]);
    }
}
