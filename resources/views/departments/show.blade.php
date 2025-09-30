@extends('layouts.dashboard')
@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Department</h3>
                <p class="text-subtitle text-muted">Handle Department</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Department</li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <a href="{{ route('departments.index') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <h4 class="card-title mb-0">Detail Department</h4>
            </div>
    <div class="container">
    <div class="row">
        <!-- Informasi Department -->
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title">{{ $department->name }}</h3>
                    <div class="mb-3">
                        <span class="badge bg-{{ $department->status === 'Active' ? 'success' : 'secondary' }}">
                            {{ $department->status }}
                        </span>
                        <small class="text-muted ms-2">
                            <i class="bi bi-calendar me-1"></i> Created {{ $department->created_at->format('d M Y') }}
                        </small>
                    </div>

                    <h5 class="text-muted">Description</h5>
                    <p class="border p-3 rounded bg-light">
                        {{ $department->description ?? 'No description provided.' }}
                    </p>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Basic Information</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Status:</strong> {{ $department->status }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Created At:</strong> {{ $department->created_at->format('d F Y') }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Last Updated:</strong> {{ $department->updated_at->diffForHumans() }}
                                </li>
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted">Statistics</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Total Employees:</strong> {{ $department->employees_count ?? 0 }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Active Projects:</strong> {{ $department->active_projects_count ?? 0 }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-md-4">
            <div class="card mb-4 border-light">
                <div class="card-body">
                    <h5 class="card-title">Department Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Edit Department
                        </a>
                        <form action="{{ route('departments.destroy', $department->id) }}" method="POST" class="d-inline delete-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
        <i class="bi bi-trash"></i> Delete
    </button>
</form>

                    </div>
                </div>
            </div>

            <div class="card border-light">
                <div class="card-body">
                    <h5 class="card-title">Quick Links</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="#" class="text-decoration-none">View Employees</a>
                            <span class="badge bg-primary rounded-pill">{{ $department->employees_count ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="#" class="text-decoration-none">Department Projects</a>
                            <span class="badge bg-primary rounded-pill">{{ $department->projects_count ?? 0 }}</span>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Performance Reports</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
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

        // sweetalert
        document.addEventListener('DOMContentLoaded', function () {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
    
    </script>
@endpush
