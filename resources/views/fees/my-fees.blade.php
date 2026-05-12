@extends('app')

@section('page-title', 'My Fees')
@section('title', 'My Fee Details')

@section('content')
<div class="card">
    <h3>Your Fee Summary</h3>
    
    @if($fees->count() > 0)
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
                <h4 style="color: #3730a3;">Total Fees</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--secondary);">₹ {{ number_format($fees->sum('amount'), 2) }}</p>
            </div>
            <div style="background: #d1fae5; padding: 15px; border-radius: 5px;">
                <h4 style="color: #065f46;">Paid</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--success);">₹ {{ number_format($fees->sum(function($f) { return $f->payments->sum('amount_paid'); }), 2) }}</p>
            </div>
            <div style="background: #fee2e2; padding: 15px; border-radius: 5px;">
                <h4 style="color: #7f1d1d;">Pending</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--danger);">₹ {{ number_format($fees->sum(function($f) { return $f->amount - $f->payments->sum('amount_paid'); }), 2) }}</p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Fee Type</th>
                    <th>Amount</th>
                    <th>Paid</th>
                    <th>Pending</th>
                    <th>Status</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fees as $fee)
                    <tr>
                        <td>{{ $fee->feeStructure->name }}</td>
                        <td>₹ {{ number_format($fee->amount, 2) }}</td>
                        <td>₹ {{ number_format($fee->payments->sum('amount_paid'), 2) }}</td>
                        <td>₹ {{ number_format($fee->amount - $fee->payments->sum('amount_paid'), 2) }}</td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ $fee->is_paid ? '#d1fae5' : '#fee2e2' }}; color: {{ $fee->is_paid ? '#065f46' : '#7f1d1d' }};">
                                {{ $fee->is_paid ? 'Paid' : 'Pending' }}
                            </span>
                        </td>
                        <td>{{ $fee->due_date->format('d-m-Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #9ca3af; padding: 30px;">No fees assigned</p>
    @endif
</div>
@endsection
