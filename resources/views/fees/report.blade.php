@extends('app')

@section('page-title', 'Fee Report')
@section('title', 'Fee Collection Report')

@section('content')
<div class="grid" style="margin-bottom: 30px;">
    <div class="stat-card" style="border-top-color: var(--primary);">
        <h4>Total Fees</h4>
        <div class="value">₹ {{ number_format($totalFees, 2) }}</div>
    </div>
    <div class="stat-card" style="border-top-color: var(--success);">
        <h4>Fees Collected</h4>
        <div class="value">₹ {{ number_format($totalCollected, 2) }}</div>
    </div>
    <div class="stat-card" style="border-top-color: var(--danger);">
        <h4>Pending Fees</h4>
        <div class="value">₹ {{ number_format($pendingFees, 2) }}</div>
    </div>
</div>

<div class="card">
    <h3>Fee Status Summary</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Count</th>
                <th>Total Amount</th>
                <!-- <th>Percentage</th> -->
            </tr>
        </thead>
        <tbody>
            @foreach($feesByStatus as $status)
                <tr>
                    <td>{{ $status->is_paid ? 'Paid' : 'Pending' }}</td>
                    <td>{{ $status->count }}</td>
                    <td>₹ {{ number_format($status->total_amount, 2) }}</td>
                    <!-- <td>{{ number_format(($status->total_amount / $totalFees) * 100, 1) }}%</td> -->
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
