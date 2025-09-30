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
                <h3>Leave Request</h3>
                <p class="text-subtitle text-muted">Handle Leave Requests</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Leave Requests</li>
                        <li class="breadcrumb-item active" aria-current="page">List</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-end mb-1">
                    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">New Leave Request</a>
                </div>
                @if(session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: '{{ session('success') }}',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        });
                    </script>
                @endif
                <div class="table-responsive">
                    <table class="table employee-table table-hover" id="table1">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                @if (session('role') == 'Manager')
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leave_requests as $leave_request)
                                <tr>
                                    <td class="fw-semibold">{{ optional($leave_request->employee)->fullname }}</td>
                                    <td>{{ ucfirst($leave_request->leave_type) }}</td>
                                    <td>{{ $leave_request->start_date }}</td>                                   
                                    <td>{{ $leave_request->end_date }}</td> 
                                    <td>
                                        <span class="badge bg-{{ $leave_request->status == 'approved' ? 'success' : ($leave_request->status == 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($leave_request->status) }}</span>
                                    </td>
                                    <td>
                                    @if (session('role') == 'Manager')
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('leave-requests.confirm', $leave_request->id) }}" class="btn btn-sm btn-outline-success" title="Confirm">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                            <a href="{{ route('leave-requests.reject', $leave_request->id) }}" class="btn btn-sm btn-outline-danger" title="Reject">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                            <a href="{{ route('leave-requests.edit', $leave_request->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('leave-requests.destroy', $leave_request->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
    <style>
        .employee-table {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .employee-table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        
        .employee-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .employee-table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .status-badge {
            min-width: 70px;
            display: inline-block;
            text-align: center;
        }
        
        .action-buttons {
            white-space: nowrap;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.825rem;
            border-radius: 0.25rem;
        }
        
        .salary-cell {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #2c3e50;
        }

        .badge {
        padding: 0.35rem 0.5rem;
        font-weight: 500;
        }
        
        .bg-warning-light {
            background-color: rgba(255, 193, 7, 0.1);
        }
        
        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
        }
        
        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.02);
        }
        
        .search-bar {
            width: 300px;
        }
    </style>
@endpush

@push('scripts')
<script>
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