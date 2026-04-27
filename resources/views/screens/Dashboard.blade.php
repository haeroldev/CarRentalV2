@extends('layouts.app')

@section('title', 'Dashboard - Car Rental System')
@section('page-title', 'Dashboard')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Welcome back, {{ auth()->user()->firstname ?? 'User' }}! 👋</h1>
    <p>Here's what's happening in your car rental system today</p>
</div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-car-front"></i></div>
                        <div class="stat-card-value">24</div>
                        <div class="stat-card-label">Total Vehicles</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-calendar-event"></i></div>
                        <div class="stat-card-value">8</div>
                        <div class="stat-card-label">Active Bookings</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-person-fill"></i></div>
                        <div class="stat-card-value">142</div>
                        <div class="stat-card-label">Total Customers</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-currency-dollar"></i></div>
                        <div class="stat-card-value">$12,450</div>
                        <div class="stat-card-label">Monthly Revenue</div>
                    </div>
                </div>

                <!-- Recent Bookings Table -->
                <div class="table-container">
                    <h3>Recent Bookings</h3>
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
                                </tr>
                                <tr>
                                    <td>#BK002</td>
                                    <td>Sarah Johnson</td>
                                    <td>Toyota Corolla 2022</td>
                                    <td>2026-04-18</td>
                                    <td>2026-04-23</td>
                                    <td>$350</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                </tr>
                                <tr>
                                    <td>#BK003</td>
                                    <td>Mike Davis</td>
                                    <td>BMW 320i 2023</td>
                                    <td>2026-04-15</td>
                                    <td>2026-04-20</td>
                                    <td>$600</td>
                                    <td><span class="badge-status badge-inactive">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>#BK004</td>
                                    <td>Emily Brown</td>
                                    <td>Mercedes C-Class 2022</td>
                                    <td>2026-04-22</td>
                                    <td>2026-04-27</td>
                                    <td>$750</td>
                                    <td><span class="badge-status badge-active">Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Available Vehicles Table -->
                <div class="table-container">
                    <h3>Available Vehicles</h3>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Vehicle ID</th>
                                    <th>Model</th>
                                    <th>License Plate</th>
                                    <th>Type</th>
                                    <th>Daily Rate</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#VH001</td>
                                    <td>Honda Civic 2023</td>
                                    <td>ABC-1234</td>
                                    <td>Sedan</td>
                                    <td>$50</td>
                                    <td><span class="badge-status badge-active">Available</span></td>
                                </tr>
                                <tr>
                                    <td>#VH002</td>
                                    <td>Toyota Corolla 2022</td>
                                    <td>XYZ-5678</td>
                                    <td>Sedan</td>
                                    <td>$45</td>
                                    <td><span class="badge-status badge-active">Available</span></td>
                                </tr>
                                <tr>
                                    <td>#VH003</td>
                                    <td>BMW 320i 2023</td>
                                    <td>BMW-9001</td>
                                    <td>Sedan</td>
                                    <td>$85</td>
                                    <td><span class="badge-status badge-inactive">Rented</span></td>
                                </tr>
                                <tr>
                                    <td>#VH004</td>
                                    <td>Mercedes C-Class 2022</td>
                                    <td>MERC-2023</td>
                                    <td>Luxury</td>
                                    <td>$120</td>
                                    <td><span class="badge-status badge-active">Available</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
@endsection