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
                <h3>Task</h3>
                <p class="text-subtitle text-muted">Handle Employee Tasks</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Task</li>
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
                <h4 class="card-title mb-0">Edit Task</h4>
            </div>
            <div class="card-body">
        <form id="edit-task-form" action="{{ route('tasks.update', $task->id) }}" method="POST" class="needs-validation" novalidate>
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
                    <label for="title" class="form-label fw-semibold">Task Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                           id="title" name="title" value="{{ old('title', $task->title) }}" 
                           placeholder="Enter task title" required>
                    @error('title')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="assigned_to" class="form-label fw-semibold">Assign To <span class="text-danger">*</span></label>
                    <select class="form-select select2 @error('assigned_to') is-invalid @enderror" 
                            id="assigned_to" name="assigned_to" required>
                        <option value="" disabled>Select Employee</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" 
                                @selected(old('assigned_to', $task->assigned_to) == $employee->id)>
                                {{ $employee->fullname }} ({{ $employee->department->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="due_date" class="form-label fw-semibold">Due Date <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" 
                               id="due_date" name="due_date" 
                               value="{{ old('due_date', \Carbon\Carbon::parse($task->due_date)->format('Y-m-d\TH:i')) }}"
                               min="{{ date('Y-m-d\TH:i') }}" required>
                        <span class="input-group-text"></span>
                        @error('due_date')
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
                        <option value="Pending" @selected(old('status', $task->status) == 'Pending')>Pending</option>
                        <option value="On progress" @selected(old('status', $task->status) == 'On progress')>On Progress</option>
                        <option value="Done" @selected(old('status', $task->status) == 'Done')>Done</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Task Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="5" 
                              placeholder="Enter detailed task description" required>{{ old('description', $task->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="col-12">
                <hr class="my-4">
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i> Update Task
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
