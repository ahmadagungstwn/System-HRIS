@extends('layouts.dashboard')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Employee</h3>
                <p class="text-subtitle text-muted">Handle Employee Tasks</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Employee</li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <h4 class="card-title mb-0">Edit Employee</h4>
            </div>
            <div class="card-body">
                <form id="create-task-form" action="{{ route('employees.update', $employee->id) }}" enctype="multipart/form-data" action="{{ route('employees.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row">
                        @if(session('error'))
                            <div class="col-12">
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-octagon me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fullname" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('fullname') is-invalid @enderror" 
                                       id="fullname" name="fullname" value="{{ old('fullname', $employee->fullname) }}" 
                                       placeholder="Full Name" required>
                                @error('fullname')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $employee->email) }}" 
                                       placeholder="example@gmail.com" required>
                                @error('email')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="phone_number" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" name="phone_number" value="{{ old('phone_number', $employee->phone_number) }}" 
                                       placeholder="Phone Number" required>
                                @error('phone_number')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="department_id" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('department_id') is-invalid @enderror" 
                                        id="department_id" name="department_id" required>
                                    <option value="" disabled selected>Select Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="role_id" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('role_id') is-invalid @enderror" 
                                        id="role_id" name="role_id" required>
                                    <option value="" disabled selected>Select Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id', $employee->role_id) == $role->id)>
                                            {{ $role->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="birth_date" class="form-label fw-semibold">Birth Date <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="date" class="form-control @error('birth_date') datepicker is-invalid @enderror" 
                                           id="birth_date" name="birth_date" value="{{ old('birth_date', $employee->birth_date) }}"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('birth_date')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="hire_date" class="form-label fw-semibold">Hire Date <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="date" class="form-control @error('hire_date') datepicker is-invalid @enderror" 
                                           id="hire_date" name="hire_date" value="{{ old('hire_date', $employee->hire_date) }}"
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('hire_date')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="" disabled {{ old('status', $employee->status) === null ? 'selected' : '' }}>Select Status</option>
                                    <option value="Inactive" @selected(old('status', $employee->status) == 'Inactive')>Inactive</option>
                                    <option value="Active" @selected(old('status', $employee->status) == 'Active')>Active</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="salary" class="form-label fw-semibold">Salary <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('salary') is-invalid @enderror" 
                                       id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" 
                                       placeholder="" required>
                                @error('salary')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="5" 
                                          placeholder="Enter employee address..." required>{{ old('address', $employee->address) }}</textarea>
                                @error('address')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <hr class="my-4">
                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-2"></i> Update Employee
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script>
        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select Employee",
                allowClear: true
            });
            
            // Form validation
            (function() {
                'use strict';
                
                var forms = document.querySelectorAll('.needs-validation');
                
                Array.prototype.slice.call(forms)
                    .forEach(function(form) {
                        form.addEventListener('submit', function(event) {
                            if (!form.checkValidity()) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            
                            form.classList.add('was-validated');
                        }, false);
                    });
            })();
        });
    </script>
@endpush