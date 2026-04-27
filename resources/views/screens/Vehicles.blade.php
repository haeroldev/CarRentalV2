@extends('layouts.app')

@section('title', 'Vehicles - Car Rental System')
@section('page-title', 'Vehicles')

@section('content')
<!-- Success Message -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Page Title -->
<div class="page-title">
    <h1>Vehicle Management</h1>
    <p>Manage all your rental vehicles</p>
</div>

<!-- Vehicles Table -->
<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>All Vehicles ({{ $vehicles->total() }} Total)</h3>
        <button class="btn btn-primary" style="background-color: var(--primary-color); border: none;" data-bs-toggle="modal" data-bs-target="#vehicleFormModal" onclick="resetForm()">
            <i class="bi bi-plus-circle"></i> Add Vehicle
        </button>
    </div>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Vehicle ID</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>License Plate</th>
                    <th>Type</th>
                    <th>Daily Rate</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                <tr>
                    <td>#VH{{ str_pad($vehicle->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $vehicle->make }}</td>
                    <td>{{ $vehicle->model }}</td>
                    <td>{{ $vehicle->license_plate }}</td>
                    <td><span class="badge" style="background-color: var(--primary-color); color: white;">{{ ucfirst($vehicle->vehicle_type) }}</span></td>
                    <td>${{ number_format($vehicle->price_per_day, 2) }}</td>
                    <td>
                        @if($vehicle->status === 'available')
                            <span class="badge-status badge-active">Available</span>
                        @elseif($vehicle->status === 'rented')
                            <span class="badge-status badge-inactive">Rented</span>
                        @elseif($vehicle->status === 'maintenance')
                            <span class="badge-status badge-warning">Maintenance</span>
                        @else
                            <span class="badge-status badge-secondary">Retired</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;" 
                                title="View Details"
                                data-bs-toggle="modal" data-bs-target="#vehicleFormModal" 
                                onclick="editVehicle({{ $vehicle->toJson() }})">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;" 
                                title="Edit"
                                data-bs-toggle="modal" data-bs-target="#vehicleFormModal" 
                                onclick="editVehicle({{ $vehicle->toJson() }})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" style="background-color: #dc3545; border: none; color: white;" 
                                title="Delete"
                                data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                onclick="setDeleteVehicle({{ $vehicle->id }}, '{{ $vehicle->make }} {{ $vehicle->model }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 30px;">
                        <p style="color: #6c757d; font-size: 16px;">No vehicles found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $vehicles, 'itemLabel' => 'vehicles'])
</div>

<!-- Add/Edit Vehicle Modal -->
<div class="modal fade" id="vehicleFormModal" tabindex="-1" aria-labelledby="vehicleFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vehicleFormLabel">Add Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="vehicleForm" method="POST" action="{{ route('vehicles.store') }}">
                @csrf
                <input type="hidden" id="methodInput" name="_method" value="POST">
                <input type="hidden" id="vehicleId" name="vehicle_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="make" class="form-label">Make *</label>
                                <input type="text" class="form-control" id="make" name="make" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="model" class="form-label">Model *</label>
                                <input type="text" class="form-control" id="model" name="model" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="year" class="form-label">Year *</label>
                                <input type="number" class="form-control" id="year" name="year" min="1900" max="{{ date('Y') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color" class="form-label">Color</label>
                                <input type="text" class="form-control" id="color" name="color">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="registration_number" class="form-label">Registration Number *</label>
                                <input type="text" class="form-control" id="registration_number" name="registration_number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="license_plate" class="form-label">License Plate *</label>
                                <input type="text" class="form-control" id="license_plate" name="license_plate" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vehicle_type" class="form-label">Vehicle Type *</label>
                                <select class="form-control" id="vehicle_type" name="vehicle_type" required>
                                    <option value="">Select Type</option>
                                    <option value="sedan">Sedan</option>
                                    <option value="suv">SUV</option>
                                    <option value="truck">Truck</option>
                                    <option value="luxury">Luxury</option>
                                    <option value="van">Van</option>
                                    <option value="compact">Compact</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="seats" class="form-label">Seats *</label>
                                <input type="number" class="form-control" id="seats" name="seats" min="1" max="9" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type *</label>
                                <select class="form-control" id="fuel_type" name="fuel_type" required>
                                    <option value="">Select Fuel Type</option>
                                    <option value="petrol">Petrol</option>
                                    <option value="diesel">Diesel</option>
                                    <option value="hybrid">Hybrid</option>
                                    <option value="electric">Electric</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transmission" class="form-label">Transmission *</label>
                                <select class="form-control" id="transmission" name="transmission" required>
                                    <option value="">Select Transmission</option>
                                    <option value="manual">Manual</option>
                                    <option value="automatic">Automatic</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price_per_day" class="form-label">Daily Rate ($) *</label>
                                <input type="number" class="form-control" id="price_per_day" name="price_per_day" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mileage" class="form-label">Mileage (km) *</label>
                                <input type="number" class="form-control" id="mileage" name="mileage" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vin" class="form-label">VIN</label>
                                <input type="text" class="form-control" id="vin" name="vin">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="available">Available</option>
                                    <option value="rented">Rented</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="retired">Retired</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--primary-color); border: none;">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this vehicle?</p>
                <p><strong id="vehicleNameDisplay"></strong></p>
                <p style="color: #dc3545; font-weight: bold;">This action cannot be undone!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="background-color: #dc3545; border: none;">Delete Vehicle</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-active {
        background-color: #d4edda;
        color: #155724;
    }

    .badge-inactive {
        background-color: #f8d7da;
        color: #721c24;
    }

    .badge-warning {
        background-color: #fff3cd;
        color: #856404;
    }

    .badge-secondary {
        background-color: #e2e3e5;
        color: #383d41;
    }
</style>

@endsection

@section('extra-js')
<script>
    function resetForm() {
        document.getElementById('vehicleFormLabel').textContent = 'Add Vehicle';
        document.getElementById('vehicleForm').reset();
        document.getElementById('vehicleForm').action = "{{ route('vehicles.store') }}";
        document.getElementById('methodInput').value = 'POST';
        document.getElementById('vehicleId').value = '';
    }

    function editVehicle(vehicle) {
        document.getElementById('vehicleFormLabel').textContent = 'Edit Vehicle';
        document.getElementById('make').value = vehicle.make;
        document.getElementById('model').value = vehicle.model;
        document.getElementById('year').value = vehicle.year;
        document.getElementById('color').value = vehicle.color;
        document.getElementById('registration_number').value = vehicle.registration_number;
        document.getElementById('license_plate').value = vehicle.license_plate;
        document.getElementById('vehicle_type').value = vehicle.vehicle_type;
        document.getElementById('seats').value = vehicle.seats;
        document.getElementById('fuel_type').value = vehicle.fuel_type;
        document.getElementById('transmission').value = vehicle.transmission;
        document.getElementById('price_per_day').value = vehicle.price_per_day;
        document.getElementById('mileage').value = vehicle.mileage;
        document.getElementById('vin').value = vehicle.vin;
        document.getElementById('status').value = vehicle.status;
        document.getElementById('description').value = vehicle.description;
        document.getElementById('vehicleId').value = vehicle.id;
        
        // Update form to use PUT method
        document.getElementById('vehicleForm').action = "{{ route('vehicles.update', ':id') }}".replace(':id', vehicle.id);
        document.getElementById('methodInput').value = 'PUT';
    }

    function setDeleteVehicle(vehicleId, vehicleName) {
        document.getElementById('vehicleNameDisplay').textContent = vehicleName;
        document.getElementById('deleteForm').action = "{{ route('vehicles.destroy', ':id') }}".replace(':id', vehicleId);
    }
</script>
@endsection
