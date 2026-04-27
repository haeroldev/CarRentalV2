@extends('layouts.app')

@section('title', 'Bookings - Car Rental System')
@section('page-title', 'Bookings')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Booking Management</h1>
    <p>View and manage all rental bookings</p>
</div>

<!-- Bookings Table -->
<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>All Bookings</h3>
        <button class="btn btn-primary" style="background-color: var(--primary-color); border: none;">
            <i class="bi bi-plus-circle"></i> New Booking
        </button>
    </div>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Rental Date</th>
                    <th>Return Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#BK001</td>
                    <td>John Smith</td>
                    <td>Honda Civic 2023</td>
                    <td>2026-04-20</td>
                    <td>2026-04-25</td>
                    <td>$450</td>
                    <td><span class="badge-status badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>#BK002</td>
                    <td>Sarah Johnson</td>
                    <td>Toyota Corolla 2022</td>
                    <td>2026-04-18</td>
                    <td>2026-04-23</td>
                    <td>$350</td>
                    <td><span class="badge-status badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>#BK003</td>
                    <td>Mike Davis</td>
                    <td>BMW 320i 2023</td>
                    <td>2026-04-15</td>
                    <td>2026-04-20</td>
                    <td>$600</td>
                    <td><span class="badge-status badge-inactive">Completed</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>#BK004</td>
                    <td>Emily Brown</td>
                    <td>Mercedes C-Class 2022</td>
                    <td>2026-04-22</td>
                    <td>2026-04-27</td>
                    <td>$750</td>
                    <td><span class="badge-status badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>#BK005</td>
                    <td>David Wilson</td>
                    <td>Audi A4 2023</td>
                    <td>2026-04-21</td>
                    <td>2026-04-26</td>
                    <td>$550</td>
                    <td><span class="badge-status badge-active">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" style="background-color: #17a2b8; border: none; color: white;">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" style="background-color: #ffc107; border: none; color: black;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
