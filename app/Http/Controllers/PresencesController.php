<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PresencesController extends Controller
{
    //
    public function index()
    {
        if (session('role') == 'Manager') {
            $presences = Presence::all();  
        } else {
            $presences = Presence::where('employee_id', session('employee_id'))->get();
        }
        return view('presences.index', compact('presences'));
    }

    public function create()
    {   
        $employees = Employee::all();
        return view('presences.create', compact('employees'));
    }

    public function store(Request $request)
    {
        if (session('role') == 'Manager') { 
            $validated = $request->validate([
                'employee_id' => 'required',
                'check_in' => 'required|date',
                'check_out' => 'required|date',
                'date' => 'required|date',
                'status' => 'required|string',
            ]);
            Presence::create($validated);
        } else {
             Presence::create([
                'employee_id' => session('employee_id'),
                'check_in' => Carbon::now()->format('Y-m-d H:i:s'),
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'date' => Carbon::now()->format('Y-m-d'),
                'status' => 'Present', 
             ]);
        }
        return redirect()->route('presences.index')->with('success', 'Presence created successfully');
    }

    public function edit(Presence $presence)
    {   
        $employees = Employee::all();
        return view('presences.edit', compact('presence', 'employees'));
    }

    public function update(Request $request, Presence $presence)
    {
        $request->validate([
            'employee_id' => 'required',
            'check_in' => 'required',
            'check_out' => 'required',
            'date' => 'required|date',
            'status' => 'required|string',
        ]);

        $presence->update($request->all());
        return redirect()->route('presences.index')->with('success', 'Presence updated successfully');
    }

    public function destroy(Presence $presence)
    {
        $presence->delete();
        return redirect()->route('presences.index')->with('success', 'Presence deleted successfully');
    }

    public function show(Presence $presence)
    {
        return view('presences.show', compact('presence'));
    }
}
