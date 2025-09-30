@extends('layouts.dashboard')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Employee Profile</h3>
                <p class="text-subtitle text-muted">Detailed information about {{ $employee->fullname }}</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $employee->fullname }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
         <a href="{{ route('employees.index') }}" class="btn btn-sm btn-primary me-2">
                            <i class="bi bi-chevron-left"></i>
        </a>
        <h4 class="card-title mb-0">Detail Employee</h4>
    </div>
    <div>
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil-square me-1"></i> Edit Profile
        </a>
    </div>
</div>
            <div class="card-body">
                <div class="row">
                    <!-- Employee Profile -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->fullname) }}&background=4e73df&color=ffffff&size=150" 
                                 class="rounded-circle shadow" width="150" height="150" alt="Profile">
                            <span class="position-absolute bottom-0 end-0 bg-{{ $employee->status == 'Active' ? 'success' : 'secondary' }} rounded-circle p-2 border border-3 border-white"></span>
                        </div>
                        
                        <h5 class="mb-1">{{ $employee->fullname }}</h5>
                        <p class="text-muted mb-2">{{ $employee->department->name }}</p>
                        
                        <div class="d-flex justify-content-center gap-3 mb-3">
                            <div class="text-center">
                                <div class="fw-bold">{{ \Carbon\Carbon::parse($employee->birth_date)->age }}</div>
                                <small class="text-muted">Age</small>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold">#{{ $employee->id }}</div>
                                <small class="text-muted">ID</small>
                            </div>
                        </div>
                        
                        <span class="badge bg-{{ $employee->status == 'Active' ? 'success' : 'secondary' }} px-3 py-2 rounded-pill">
                            {{ $employee->status }} Employee
                        </span>
                    </div>
                    
                    <!-- Employee Details -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="info-card mb-4">
                                    <h6 class="info-title">Personal Information</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <span class="text-muted">Email:</span>
                                            <span class="d-block fw-semibold">{{ $employee->email }}</span>
                                        </li>
                                        <li class="mb-2">
                                            <span class="text-muted">Phone:</span>
                                            <span class="d-block fw-semibold">{{ $employee->phone_number }}</span>
                                        </li>
                                        <li>
                                            <span class="text-muted">Birth Date:</span>
                                            <span class="d-block fw-semibold">
                                                {{ \Carbon\Carbon::parse($employee->birth_date)->format('d F Y') }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-2">
                                <div class="info-card mb-4">
                                    <h6 class="info-title">Employment Details</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <span class="text-muted">Hire Date:</span>
                                            <span class="d-block fw-semibold">
                                                {{ \Carbon\Carbon::parse($employee->hire_date)->format('d F Y') }}
                                            </span>
                                        </li>
                                        <li class="mb-2">
                                            <span class="text-muted">Department:</span>
                                            <span class="d-block fw-semibold">{{ $employee->department->name }}</span>
                                        </li>
                                        <li>
                                            <span class="text-muted">Position:</span>
                                            <span class="d-block fw-semibold">{{ $employee->role->title }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-12 mb-2">
                                <div class="info-card mb-4">
                                    <h6 class="info-title">Salary Information</h6>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="text-muted">Monthly Salary:</span>
                                            <h4 class="fw-bold text-primary mb-0">
                                                Rp {{ number_format($employee->salary, 2, ',', '.') }}
                                            </h4>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-muted">Annual Salary:</span>
                                            <h4 class="fw-bold text-primary mb-0">
                                                Rp {{ number_format($employee->salary * 12, 2, ',', '.') }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="info-card">
                                    <h6 class="info-title">Address</h6>
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-0">{{ $employee->address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i>
                        Last updated {{ $employee->updated_at->diffForHumans() }}
                    </small>
                    <div>
                        <small class="text-muted me-2">Employee since {{ $employee->created_at->format('M Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .info-card {
        background-color: #fff;
        border-radius: 0.5rem;
        padding: 1.25rem;
        height: 100%;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    .info-title {
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .card-header {
        background-color: #fff;
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .bg-light-primary {
        background-color: rgba(78, 115, 223, 0.1);
        color: #4e73df;
    }
    
    .btn-light-primary:hover {
        background-color: rgba(78, 115, 223, 0.2);
    }Years
    
    .rounded-pill {
        border-radius: 50rem !important;
    }
    
    .border-bottom {
        border-bottom: 1px solid #f0f0f0 !important;
    }
</style>
@endpush