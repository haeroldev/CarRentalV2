@extends('layouts.app')

@section('title', 'Reports - Car Rental System')
@section('page-title', 'Reports')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Business Reports 📊</h1>
    <p>Comprehensive analysis of your car rental business</p>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-group">
        <label>Date Range:</label>
        <input type="date" class="form-control" style="max-width: 150px;">
        <span>to</span>
        <input type="date" class="form-control" style="max-width: 150px;">
    </div>
    <div class="filter-group">
        <select class="form-control" style="max-width: 200px;">
            <option value="">All Vehicles</option>
            <option value="sedan">Sedans</option>
            <option value="suv">SUVs</option>
            <option value="truck">Trucks</option>
            <option value="luxury">Luxury</option>
        </select>
    </div>
    <button class="btn btn-primary">
        <i class="bi bi-download"></i> Export PDF
    </button>
</div>

<!-- Key Metrics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-graph-up"></i></div>
        <div class="stat-card-value">$45,200</div>
        <div class="stat-card-label">Total Revenue</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-card-value">156</div>
        <div class="stat-card-label">Total Bookings</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-percent"></i></div>
        <div class="stat-card-value">87.5%</div>
        <div class="stat-card-label">Fleet Utilization</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-star"></i></div>
        <div class="stat-card-value">4.8/5</div>
        <div class="stat-card-label">Customer Rating</div>
    </div>
</div>

<!-- Reports Grid -->
<div class="reports-grid">
    <!-- Revenue Report -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-currency-dollar"></i> Revenue Report</h4>
            <span class="report-period">Jan - Apr 2026</span>
        </div>
        <div class="report-chart">
            <div class="chart-placeholder">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="report-stats">
            <div class="report-stat">
                <span class="label">Avg Monthly:</span>
                <span class="value">$11,300</span>
            </div>
            <div class="report-stat">
                <span class="label">Peak Month:</span>
                <span class="value">April - $12,450</span>
            </div>
        </div>
    </div>

    <!-- Booking Report -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-calendar-event"></i> Booking Trends</h4>
            <span class="report-period">Last 30 Days</span>
        </div>
        <div class="report-chart">
            <div class="chart-placeholder">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>
        <div class="report-stats">
            <div class="report-stat">
                <span class="label">Total Bookings:</span>
                <span class="value">45</span>
            </div>
            <div class="report-stat">
                <span class="label">Avg per Day:</span>
                <span class="value">1.5</span>
            </div>
        </div>
    </div>

    <!-- Fleet Performance -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-car-front"></i> Fleet Performance</h4>
            <span class="report-period">All Time</span>
        </div>
        <div class="report-list">
            <div class="fleet-item">
                <span class="vehicle-name">Honda Civic 2023</span>
                <span class="vehicle-stat">42 bookings</span>
            </div>
            <div class="fleet-item">
                <span class="vehicle-name">Toyota Corolla 2022</span>
                <span class="vehicle-stat">38 bookings</span>
            </div>
            <div class="fleet-item">
                <span class="vehicle-name">BMW 320i 2023</span>
                <span class="vehicle-stat">35 bookings</span>
            </div>
            <div class="fleet-item">
                <span class="vehicle-name">Mercedes C-Class 2022</span>
                <span class="vehicle-stat">28 bookings</span>
            </div>
            <div class="fleet-item">
                <span class="vehicle-name">Ford F-150 2023</span>
                <span class="vehicle-stat">13 bookings</span>
            </div>
        </div>
    </div>

    <!-- Customer Report -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-people"></i> Customer Insights</h4>
            <span class="report-period">Current Quarter</span>
        </div>
        <div class="report-stats">
            <div class="report-stat">
                <span class="label">New Customers:</span>
                <span class="value">28</span>
            </div>
            <div class="report-stat">
                <span class="label">Repeat Customers:</span>
                <span class="value">68</span>
            </div>
            <div class="report-stat">
                <span class="label">Total Customers:</span>
                <span class="value">142</span>
            </div>
            <div class="report-stat">
                <span class="label">Return Rate:</span>
                <span class="value">47.9%</span>
            </div>
        </div>
    </div>

    <!-- Occupancy Report -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-graph-up"></i> Vehicle Occupancy</h4>
            <span class="report-period">Last 30 Days</span>
        </div>
        <div class="occupancy-chart">
            <div class="occupancy-bar">
                <div class="occupancy-label">
                    <span>Sedan</span>
                    <span>92%</span>
                </div>
                <div class="occupancy-progress" style="width: 92%;">92%</div>
            </div>
            <div class="occupancy-bar">
                <div class="occupancy-label">
                    <span>SUV</span>
                    <span>85%</span>
                </div>
                <div class="occupancy-progress" style="width: 85%;">85%</div>
            </div>
            <div class="occupancy-bar">
                <div class="occupancy-label">
                    <span>Luxury</span>
                    <span>78%</span>
                </div>
                <div class="occupancy-progress" style="width: 78%;">78%</div>
            </div>
            <div class="occupancy-bar">
                <div class="occupancy-label">
                    <span>Truck</span>
                    <span>65%</span>
                </div>
                <div class="occupancy-progress" style="width: 65%;">65%</div>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="report-card">
        <div class="report-header">
            <h4><i class="bi bi-credit-card"></i> Payment Methods</h4>
            <span class="report-period">Current Month</span>
        </div>
        <div class="report-list">
            <div class="payment-method">
                <span class="method-name">Credit Card</span>
                <div class="method-bar">
                    <div class="method-progress" style="width: 65%;">65%</div>
                </div>
                <span class="method-value">$8,292</span>
            </div>
            <div class="payment-method">
                <span class="method-name">Debit Card</span>
                <div class="method-bar">
                    <div class="method-progress" style="width: 20%;">20%</div>
                </div>
                <span class="method-value">$2,551</span>
            </div>
            <div class="payment-method">
                <span class="method-name">Bank Transfer</span>
                <div class="method-bar">
                    <div class="method-progress" style="width: 10%;">10%</div>
                </div>
                <span class="method-value">$1,276</span>
            </div>
            <div class="payment-method">
                <span class="method-name">PayPal</span>
                <div class="method-bar">
                    <div class="method-progress" style="width: 5%;">5%</div>
                </div>
                <span class="method-value">$638</span>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Report Table -->
<div class="table-container" style="margin-top: 40px;">
    <h3>Monthly Summary Report</h3>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Revenue</th>
                    <th>Bookings</th>
                    <th>Avg. Booking Value</th>
                    <th>Fleet Utilization</th>
                    <th>Total Customers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>January 2026</td>
                    <td>$10,500</td>
                    <td>38</td>
                    <td>$276.32</td>
                    <td>82%</td>
                    <td>35</td>
                </tr>
                <tr>
                    <td>February 2026</td>
                    <td>$10,800</td>
                    <td>40</td>
                    <td>$270.00</td>
                    <td>84%</td>
                    <td>38</td>
                </tr>
                <tr>
                    <td>March 2026</td>
                    <td>$11,450</td>
                    <td>42</td>
                    <td>$272.62</td>
                    <td>85%</td>
                    <td>41</td>
                </tr>
                <tr>
                    <td>April 2026</td>
                    <td>$12,450</td>
                    <td>45</td>
                    <td>$276.67</td>
                    <td>88%</td>
                    <td>28</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
    .filter-section {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-group {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .report-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 2px solid var(--light-bg);
        padding-bottom: 10px;
    }

    .report-header h4 {
        margin: 0;
        color: var(--secondary-color);
        font-weight: 600;
    }

    .report-period {
        font-size: 12px;
        color: #999;
        background: var(--light-bg);
        padding: 4px 8px;
        border-radius: 4px;
    }

    .chart-placeholder {
        background: var(--light-bg);
        height: 200px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-size: 14px;
        margin: 15px 0;
    }

    .report-stats {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .report-stat {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        background: var(--light-bg);
        border-radius: 4px;
    }

    .report-stat .label {
        color: #666;
        font-size: 14px;
    }

    .report-stat .value {
        font-weight: 600;
        color: var(--primary-color);
    }

    .report-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .fleet-item, .payment-method {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background: var(--light-bg);
        border-radius: 4px;
    }

    .vehicle-name, .method-name {
        font-weight: 500;
        color: var(--secondary-color);
    }

    .vehicle-stat, .method-value {
        color: var(--primary-color);
        font-weight: 600;
    }

    .occupancy-bar {
        margin-bottom: 15px;
    }

    .occupancy-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .occupancy-progress {
        background: linear-gradient(90deg, var(--primary-color), #FFB84D);
        height: 30px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 10px;
        color: white;
        font-weight: 600;
        font-size: 12px;
    }

    .payment-method {
        display: grid;
        grid-template-columns: 100px 1fr 80px;
        gap: 10px;
        align-items: center;
        padding: 10px 0;
    }

    .method-bar {
        height: 20px;
        background: var(--light-bg);
        border-radius: 10px;
        overflow: hidden;
    }

    .method-progress {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-color), #FFB84D);
        border-radius: 10px;
        min-width: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 10px;
        font-weight: 600;
    }
</style>
@endsection
