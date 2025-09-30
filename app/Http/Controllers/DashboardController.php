<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Presence;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index(){
        $employees = Employee::all();
        $departments = Department::all();
        $presences = Presence::all();
        $payrolls = Presence::all();
        $tasks = Task::all();
        
        return view('dashboard.index', compact('employees', 'departments', 'presences', 'payrolls', 'tasks'));
    }

    public function presence()
{
    $data = Presence::where('status', 'present')
        ->selectRaw('MONTH(date) as month, COUNT(*) as total_present')
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

    // Siapkan array 12 bulan dengan default 0
    $temp = array_fill(1, 12, 0);

    // Isi jumlah yang ada dari query
    foreach ($data as $item) {
        $temp[(int)$item->month] = $item->total_present;
    }

    // Ubah ke array numerik mulai dari index 0 supaya Chart.js cocok
    return response()->json(array_values($temp));
}

}
