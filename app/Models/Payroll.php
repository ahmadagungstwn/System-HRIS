<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    //
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'salary',
        'bonuses',
        'deductions',
        'net_salary',
        'pay_date'
    ];

    // App\Models\Payroll.php
    protected $casts = [
        'pay_date' => 'date',
    ];


    // Accessor untuk net_salary
    public function getNetSalaryAttribute()
    {
        return $this->salary + $this->bonuses - $this->deductions;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
