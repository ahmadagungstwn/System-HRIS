<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    //
    public function index()
    {
        if (session('role') == 'Manager') {
            $payrolls = Payroll::all();
        } else {
            $payrolls = Payroll::where('employee_id', session('employee_id'))->get();
        }
        return view('payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::all(); // atau sesuai nama modelnya
        return view('payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'salary' => 'required|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'pay_date' => 'required|date',
        ]);

        // Default value jika null
        $salary = $validated['salary'];
        $bonuses = $validated['bonuses'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;

        // Hitung net_salary
        $net_salary = $salary + $bonuses - $deductions;

        Payroll::create([
            'employee_id' => $validated['employee_id'],
            'salary' => $salary,
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'net_salary' => $net_salary,
            'pay_date' => $validated['pay_date'],
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Payroll created successfully.');
    }

    public function edit(Payroll $payroll)
    {   
        $employees = Employee::all();
        return view('payrolls.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'salary' => 'required|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'pay_date' => 'required|date',
        ]);

        $salary = $validated['salary'];
        $bonuses = $validated['bonuses'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        $net_salary = $salary + $bonuses - $deductions;

        $payroll->update([
            'employee_id' => $validated['employee_id'],
            'salary' => $salary,
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'net_salary' => $net_salary,
            'pay_date' => $validated['pay_date'],
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('payrolls.index')->with('success', 'Payroll deleted successfully');
    }

    public function show(Payroll $payroll)
    {
        return view('payrolls.show', compact('payroll'));
    }

    public function print(Payroll $payroll)
    {
        return view('payrolls.print', compact('payroll'));
    }
}
