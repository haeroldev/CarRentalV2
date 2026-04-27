@extends('layouts.app')

@section('title', 'Customers - Car Rental System')
@section('page-title', 'Customers')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Customer Management</h1>
    <p>Manage all your rental customers</p>
</div>

<!-- Customers Table -->
<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>All Customers ({{ $customers->total() }} Total)</h3>
        <button class="btn btn-primary" style="background-color: var(--primary-color); border: none;">
            <i class="bi bi-plus-circle"></i> Add Customer
        </button>
    </div>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Registered Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>#CUST{{ str_pad($customer->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $customer->firstname }}</td>
                    <td>{{ $customer->lastname }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->created_at->format('M d, Y') }}</td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" style="background-color: #dc3545; border: none; color: white;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">
                        <p style="color: #6c757d; font-size: 16px;">No customers found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $customers, 'itemLabel' => 'customers'])
</div>
@endsection
