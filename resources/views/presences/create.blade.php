@extends('layouts.dashboard')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Presence</h3>
                <p class="text-subtitle text-muted">Handle Presences</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Presences</li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <a href="{{ route('presences.index') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <h4 class="card-title mb-0">Create Presence</h4>
            </div>
            @if($errors->any())
            <div class="alert alert-danger">
                <strong>There were some problems with your input:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="card-body">
                @if (session('role') == 'Manager')
                <form id="create-task-form" action="{{ route('presences.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_id" class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('employee_id') is-invalid @enderror" 
                                        id="employee_id" name="employee_id" required>
                                    <option value="" disabled selected>Select Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                            {{ $employee->fullname }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="date" class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       id="date" name="date" value="{{ old('date') }}" 
                                       placeholder="" required>
                                @error('date')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>      
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="" disabled {{ old('status') === null ? 'selected' : '' }}>Select Status</option>
                                    <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>Leave</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>                       
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="check_in" class="form-label fw-semibold">Check In <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('check_in') is-invalid @enderror" 
                                       id="check_in" name="check_in" value="{{ old('check_in') }}" 
                                       placeholder="" required>
                                @error('check_in')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="check_out" class="form-label fw-semibold">Check Out <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('check_out') is-invalid @enderror" 
                                       id="check_out" name="check_out" value="{{ old('check_out') }}" 
                                       placeholder="" required>
                                @error('check_out')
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
                                    <i class="bi bi-plus-circle me-2"></i> Create Presence
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                @else 
                <form action="{{ route('presences.store') }}" method="POST" id="presence-form">
                    @csrf
                    
                    <div class="mb-3 alert alert-warning"><b>Note</b> : Mohon izinkan akses lokasi, supaya presensi diterima.</div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Latitude</label>
                                <input type="text" class="form-control" name="latitude" id="latitude" readonly required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Longitude</label>
                                <input type="text" class="form-control" name="longitude" id="longitude" readonly required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div id="map" style="width: 100%; height: 300px; border-radius: 8px;"></div>
                        <small class="text-muted">Lokasi Anda saat ini</small>
                    </div>

                    <button type="submit" id="btn-present" class="btn btn-primary" disabled>
                        <i class="bi bi-check-circle me-2"></i> Present
                    </button>
                </form>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap" async defer></script>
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

        // Office location
        const officeLat = -6.8911104;
        const officeLon = 107.544576;
        const threshold = 0.01; // Approximately 1km

        let map;
        let marker;

        function initMap() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        
                        // Set input values
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lon;
                        
                        // Initialize map
                        map = new google.maps.Map(document.getElementById('map'), {
                            center: {lat: lat, lng: lon},
                            zoom: 16
                        });
                        
                        // Add marker
                        marker = new google.maps.Marker({
                            position: {lat: lat, lng: lon},
                            map: map,
                            title: 'Lokasi Anda'
                        });
                        
                        // Add office marker
                        new google.maps.Marker({
                            position: {lat: officeLat, lng: officeLon},
                            map: map,
                            title: 'Kantor',
                            icon: {
                                url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                            }
                        });
                        
                        // Check distance
                        const distance = calculateDistance(lat, lon, officeLat, officeLon);
                        const btnPresent = document.getElementById('btn-present');
                        
                        if (distance <= threshold) {
                            btnPresent.removeAttribute('disabled');
                            showAlert('success', 'Anda berada di kantor, silahkan melakukan presensi.');
                        } else {
                            showAlert('danger', `Anda berada ${distance.toFixed(2)} km dari kantor. Presensi hanya bisa dilakukan di area kantor.`);
                        }
                    },
                    function(error) {
                        console.error("Error getting location: ", error);
                        showAlert('danger', 'Gagal mendapatkan lokasi: ' + error.message);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            } else {
                showAlert('danger', 'Browser Anda tidak mendukung geolokasi');
            }
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            // Haversine formula to calculate distance between two coordinates
            const R = 6371; // Earth radius in km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} mt-3`;
            alertDiv.innerHTML = message;
            document.querySelector('#presence-form').prepend(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    </script>
@endpush