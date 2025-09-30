<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    //
    public function index()
    {
        if (session('role') == 'Manager') {
            $leave_requests = LeaveRequest::all();
        } else {
            $leave_requests = LeaveRequest::where('employee_id', session('employee_id'))->get();
        }
        return view('leave-requests.index', compact('leave_requests'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('leave-requests.create', compact('employees'));
    }

    public function store(Request $request)
    {   
        if (session('role') == 'Manager') {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $validated['status'] = 'pending';
        LeaveRequest::create($validated);

        } else {
            LeaveRequest::create([
                'employee_id' => session('employee_id'),
                'leave_type' => $request->leave_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'pending',
            ]);
            $validated['employee_id'] = session('employee_id');
        }
        return redirect()->route('leave-requests.index')->with('success', 'Leave request created successfully.');
    }

     public function edit(LeaveRequest $leaveRequest)
    {   
        $employees = Employee::all();
        return view('leave-requests.edit', compact('leaveRequest', 'employees'));
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $leaveRequest->update($validated);
        return redirect()->route('leave-requests.index')->with('success', 'Leave request updated successfully.');
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        $leaveRequest->delete();
        return redirect()->route('leave-requests.index')->with('success', 'Leave request deleted successfully.');
    }

    public function confirm(int $id) 
    {
        $leave_request = LeaveRequest::find($id);
        $leave_request->status = 'approved';
        $leave_request->save();
        return redirect()->route('leave-requests.index')->with('success', 'Leave request confirmed successfully.');
        
    }
    public function reject(int $id) 
    {
        $leave_request = LeaveRequest::find($id);
        $leave_request->status = 'rejected';
        $leave_request->save();
        return redirect()->route('leave-requests.index')->with('success', 'Leave request rejected successfully.');
        
    }

}
