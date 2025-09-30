@extends('layouts.dashboard')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 style="font-size: 1.5rem; font-weight: 600; color: #333;">Role Details</h3>
                <p class="text-subtitle text-muted" style="color: #6c757d;">View detailed information about this role</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" style="background-color: transparent;">
                    <ol class="breadcrumb" style="padding: 0.5rem 1rem; background-color: #f8f9fa; border-radius: 0.375rem;">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: #4e73df;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('roles.index') }}" style="color: #4e73df;">Roles</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #6c757d;">{{ $role->title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card" style="border-radius: 0.5rem; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #fff; border-bottom: 1px solid #e3e6f0; padding: 1rem 1.35rem;">
                <div class="d-flex align-items-center">
                    <a href="{{ route('roles.index') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-chevron-left"></i>
                </a>
                    <h4 class="card-title mb-0" style="font-size: 1.25rem; font-weight: 600;">Detail: {{ $role->title }}</h4>
                </div>
            </div>
            
            <div class="card-body" style="padding: 2rem;">
                <div class="row">
                    <!-- Main Role Information -->
                    <div class="col-md-8">
                        <div class="mb-4">
                            <h5 style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1rem;">Role Description</h5>
                            <div style="background-color: #f8f9fa; border-left: 4px solid #4e73df; padding: 1rem; border-radius: 0.35rem;">
                                <p style="margin-bottom: 0; color: #5a5c69;">{{ $role->description ?? 'No description provided' }}</p>
                            </div>
                        </div>


                    </div>
                    
                    <!-- Sidebar Actions -->
                    <div class="col-md-4">
                        <div style="background-color: #fff; border-radius: 0.5rem; padding: 1.25rem; margin-bottom: 1.5rem; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);">
                            <h5 style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1rem;">Role Actions</h5>
                            <div class="d-grid gap-2">
                                <a href="{{ route('roles.edit', $role->id) }}" class="btn" style="background-color: #4e73df; color: white; border-radius: 0.35rem; padding: 0.5rem 1rem; text-align: center;">
                                    <i class="bi bi-pencil-square me-2"></i> Edit Role
                                </a>
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn w-100" style="background-color: #e74a3b; color: white; border-radius: 0.35rem; padding: 0.5rem 1rem; text-align: center;">
                                        <i class="bi bi-trash me-2"></i> Delete Role
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="card-footer" style="background-color: #f8f9fa; border-top: 1px solid #e3e6f0; padding: 1rem 1.35rem;">
                <small style="color: #858796;">
                    <i class="bi bi-clock-history me-1"></i>
                    Last updated {{ $role->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // SweetAlert for delete confirmation
        const deleteForms = document.querySelectorAll('.delete-form');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Delete Role?',
                    text: "Are you sure you want to delete this role? This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e74a3b',
                    cancelButtonColor: '#858796',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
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