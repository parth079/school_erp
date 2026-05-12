@extends('app')

@section('page-title', 'Fees')
@section('title', 'Fee Management')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Student Fees</h2>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('fees.collect') }}" class="btn btn-primary">💰 Collect Fee</a>
        <a href="{{ route('fees.structures') }}" class="btn btn-info">💳 Fee Structure</a>
        <a href="{{ route('fees.report') }}" class="btn btn-success">📊 Report</a>
    </div>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Fee Structure</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fees as $fee)
                <tr>
                    <td>{{ $fee->student->user->name }}</td>
                    <td>{{ $fee->feeStructure->name }}</td>
                    <td>₹ {{ number_format($fee->amount, 2) }}</td>
                    <td>{{ $fee->due_date->format('d-m-Y') }}</td>
                    <td>
                        <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ $fee->is_paid ? '#d1fae5' : '#fee2e2' }}; color: {{ $fee->is_paid ? '#065f46' : '#7f1d1d' }};">
                            {{ $fee->is_paid ? 'Paid' : 'Pending' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('fees.collect') }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Pay</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #9ca3af;">No fees found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
