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
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="card-header d-flex align-items-center">
                        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-primary me-2">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <h4 class="card-title mb-0">Detail Task</h4>
                    </div>
                </div>
            </div>
        </div>
<div class="row">
    <!-- Main Detail -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h4 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i>{{ $task->title }}
                </h4>
                <p class="text-muted mb-4">{{ $task->description ?: 'No description provided.' }}</p>

                <div class="row g-4">
                    <!-- Assigned Employee -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <span class="me-3 text-success fs-4">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <div>
                                <div class="small text-muted">Assigned To</div>
                                <div class="fw-semibold">{{ $task->employee->fullname }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <span class="me-3 text-warning fs-4">
                                <i class="bi bi-calendar-event-fill"></i>
                            </span>
                            <div>
                                <div class="small text-muted">Due Date</div>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                                    <small class="text-muted d-block">
                                        ({{ \Carbon\Carbon::parse($task->due_date)->diffForHumans() }})
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Button Actions --}}
                <div class="mt-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                         @if (session('role') == 'Manager')
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                        @if ($task->status == 'Pending')
                            <a href="{{ route('tasks.done', $task->id) }}" class="btn btn-sm btn-success" title="Mark as Done">
                                <i class="bi bi-check-circle"></i>
                            </a>
                        @elseif ($task->status == 'Done')
                            <a href="{{ route('tasks.pending', $task->id) }}" class="btn btn-sm btn-warning" title="Mark as Pending">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body text-center">
                @php
                    $statusClass = match(strtolower($task->status)) {
                        'done' => 'success',
                        'on progress' => 'secondary',
                        'pending' => 'warning',
                        default => 'dark'
                    };
                    $statusIcon = match(strtolower($task->status)) {
                        'done' => 'check-circle-fill',
                        'on progress' => 'clock-fill',
                        'pending' => 'hourglass-split',
                        'cancelled' => 'x-circle-fill',
                        default => 'circle-fill'
                    };
                @endphp
                <i class="bi bi-{{ $statusIcon }} text-{{ $statusClass }} fs-1 mb-3"></i>
                <div>
                    <span class="badge bg-{{ $statusClass }} rounded-pill px-3 py-2">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-clock-history me-2"></i>Timeline
                </h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <div class="small text-muted">Created</div>
                        <div class="fw-semibold">{{ $task->created_at->format('d M Y, H:i') }}</div>
                    </li>
                    @if($task->updated_at != $task->created_at)
                    <li>
                        <div class="small text-muted">Last Updated</div>
                        <div class="fw-semibold">{{ $task->updated_at->format('d M Y, H:i') }}</div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
    </div>
</section>
</div>
@endsection
