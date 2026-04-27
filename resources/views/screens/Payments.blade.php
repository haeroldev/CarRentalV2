@extends('layouts.app')

@section('title', 'Payments - Car Rental System')
@section('page-title', 'Payments')

@section('content')
<!-- Page Title -->
<div class="page-title">
    <h1>Payment Management 💳</h1>
    <p>Manage and track all payment transactions</p>
</div>

<!-- Filter and Action Buttons -->
<div class="filter-section">
    <div class="filter-group">
        <input type="text" class="form-control" placeholder="Search by booking ID, customer, or transaction ID..." style="max-width: 400px;">
        <select class="form-control" style="max-width: 200px;">
            <option value="">All Status</option>
            <option value="paid">Paid</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
            <option value="refunded">Refunded</option>
        </select>
    </div>
    <button class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Record Payment
    </button>
</div>

<!-- Payment Summary Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-check-circle"></i></div>
        <div class="stat-card-value">$28,450</div>
        <div class="stat-card-label">Total Paid</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-hourglass"></i></div>
        <div class="stat-card-value">$5,200</div>
        <div class="stat-card-label">Pending Payments</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-x-circle"></i></div>
        <div class="stat-card-value">$1,100</div>
        <div class="stat-card-label">Failed Transactions</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon"><i class="bi bi-arrow-counterclockwise"></i></div>
        <div class="stat-card-value">$800</div>
        <div class="stat-card-label">Refunded</div>
    </div>
</div>

<!-- Payments Table -->
<div class="table-container">
    <h3>All Payments</h3>
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#TRX001</td>
                    <td>#BK001</td>
                    <td>John Smith</td>
                    <td>$450.00</td>
                    <td><span class="badge badge-info">Credit Card</span></td>
                    <td>2026-04-20</td>
                    <td><span class="badge-status badge-active">Paid</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-danger" title="Refund"><i class="bi bi-arrow-counterclockwise"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#TRX002</td>
                    <td>#BK002</td>
                    <td>Sarah Johnson</td>
                    <td>$350.00</td>
                    <td><span class="badge badge-info">Debit Card</span></td>
                    <td>2026-04-19</td>
                    <td><span class="badge-status badge-active">Paid</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-danger" title="Refund"><i class="bi bi-arrow-counterclockwise"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#TRX003</td>
                    <td>#BK004</td>
                    <td>Emily Brown</td>
                    <td>$750.00</td>
                    <td><span class="badge badge-warning">Bank Transfer</span></td>
                    <td>2026-04-22</td>
                    <td><span class="badge-status badge-pending">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-secondary" title="Cancel"><i class="bi bi-x-circle"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#TRX004</td>
                    <td>#BK005</td>
                    <td>Mike Davis</td>
                    <td>$600.00</td>
                    <td><span class="badge badge-info">PayPal</span></td>
                    <td>2026-04-21</td>
                    <td><span class="badge-status badge-active">Paid</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-danger" title="Refund"><i class="bi bi-arrow-counterclockwise"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#TRX005</td>
                    <td>#BK006</td>
                    <td>Lisa Wong</td>
                    <td>$500.00</td>
                    <td><span class="badge badge-info">Credit Card</span></td>
                    <td>2026-04-18</td>
                    <td><span class="badge-status badge-danger">Failed</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-success" title="Retry"><i class="bi bi-arrow-repeat"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>#TRX006</td>
                    <td>#BK007</td>
                    <td>Robert Chen</td>
                    <td>$650.00</td>
                    <td><span class="badge badge-info">Credit Card</span></td>
                    <td>2026-04-17</td>
                    <td><span class="badge-status badge-secondary">Refunded</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" title="View Details"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-secondary disabled" title="Already Refunded"><i class="bi bi-check-circle"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="pagination-container">
    <nav aria-label="Page navigation">
        <ul class="pagination">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">Previous</a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#">Next</a>
            </li>
        </ul>
    </nav>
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
        flex-wrap: wrap;
    }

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

    .badge-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .badge-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .badge-secondary {
        background-color: #e2e3e5;
        color: #383d41;
    }

    .pagination-container {
        margin-top: 20px;
        text-align: center;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }

    .badge-info {
        background-color: #cfe2ff;
        color: #084298;
    }

    .badge-warning {
        background-color: #fff3cd;
        color: #664d03;
    }
</style>
@endsection
