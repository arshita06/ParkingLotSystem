<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class vehicleController extends Controller
{
    public function vehicleForm()
    {
        return view('Vehicle.vehicleForm');
    }

    public function AcceptVehicleDetails(Request $request)
    {
        $Vehicle= new Vehicle();
        $validated = $request->validate([
            'vehicleNumber' => 'required|alpha_num',
            'vehicletype'  => 'required|in:car,bike,SUV,truck',
            'entryTime' => 'required',
            'exitTime' => 'required',
        ]);
        $Vehicle->create($validated);
        $Vehicle->save();

        return redirect()->route('vehicle')->with('success', 'Vehicle details Accepted Successfully');
    }
}
