@extends('layouts.dashboard')

@section('content')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Payroll Details</h3>
                <p class="text-subtitle text-muted">View payroll entry</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('payrolls.index') }}">Payroll</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Payroll Information</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Employee:</label>
                        <p>{{ $payroll->employee->fullname ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Pay Date:</label>
                        <p>{{ \Carbon\Carbon::parse($payroll->pay_date)->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Salary:</label>
                        <p>Rp {{ number_format($payroll->salary, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Bonuses:</label>
                        <p>Rp {{ number_format($payroll->bonuses, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Deductions:</label>
                        <p>Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Net Salary:</label>
                        <p class="text-success fw-bold">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary me-2">Back</a>
                    <a href="{{ route('payrolls.print', $payroll->id) }}" target="_blank" class="btn btn-outline-dark me-2">
                                            <i class="bi bi-printer"></i> Print Slip
                    </a>
                    @if (session('role') == 'Manager')
                    <a href="{{ route('payrolls.edit', $payroll->id) }}" class="btn btn-primary">Edit Payroll</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
