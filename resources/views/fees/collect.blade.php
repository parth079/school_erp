@extends('app')

@section('page-title', 'Collect Fees')
@section('title', 'Collect Student Fees')

@section('content')
<div class="card" style="max-width: 800px;">
    <h3>Collect Fee Payment</h3>
    
    <form method="GET" action="{{ route('fees.collect') }}" style="margin-bottom: 30px;">
        <div class="form-group">
            <label>Select Class to View Students *</label>
            <select name="class_id" id="classSelect" required onchange="this.form.submit()">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    @if(count($students) > 0)
    <form method="POST" action="{{ route('fees.payment.store') }}">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label>Fee *</label>
                <select name="fee_id" required>
                    <option value="">Select Fee</option>
                    @foreach($students as $student)
                        @foreach($student->fees as $fee)
                            @if(!$fee->is_paid)
                                <option value="{{ $fee->id }}">
                                    {{ $student->user->name }} - {{ $fee->feeStructure->name }} (₹{{ number_format($fee->amount, 2) }})
                                </option>
                            @endif
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Amount Paid *</label>
                <input type="number" name="amount_paid" step="0.01" min="0" required>
            </div>
        </div>

        <div class="form-group">
            <label>Payment Method *</label>
            <select name="payment_method" required>
                <option value="cash">Cash</option>
                <option value="cheque">Cheque</option>
                <option value="bank_transfer">Bank Transfer</option>
                <option value="online">Online</option>
            </select>
        </div>

        <div class="form-group">
            <label>Payment Date *</label>
            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" placeholder="Any remarks..."></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Record Payment</button>
            <a href="{{ route('fees.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
    @else
    <div style="padding: 30px; text-align: center; color: #9ca3af; background: #f3f4f6; border-radius: 8px;">
        <p>Select a class to view students and their pending fees</p>
    </div>
    @endif
</div>
@endsection
