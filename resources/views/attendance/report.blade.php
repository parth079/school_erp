@extends('app')

@section('page-title', 'Attendance Report')
@section('title', 'Attendance Report')

@section('content')
<div class="card">
    <h3>Attendance Report</h3>
    
    <form method="GET" action="{{ route('attendance.report') }}" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
        <div class="form-group" style="margin: 0;">
            <label>Class</label>
            <select name="class_id" onchange="this.form.submit();">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin: 0;">
            <label>Student</label>
            <select name="student_id" onchange="this.form.submit();">
                <option value="">Select Student</option>
                @if($student)
                    <option value="{{ $student->id }}" selected>{{ $student->user->name }}</option>
                @endif
            </select>
        </div>

        <div class="form-group" style="margin: 0;">
            <label>From Date</label>
            <input type="date" name="from_date" value="{{ $from_date }}" onchange="this.form.submit();">
        </div>

        <div class="form-group" style="margin: 0;">
            <label>To Date</label>
            <input type="date" name="to_date" value="{{ $to_date }}" onchange="this.form.submit();">
        </div>
    </form>

    @if($student)
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <div style="background: #d1fae5; padding: 15px; border-radius: 5px;">
                <h4 style="color: #065f46;">Attendance Percentage</h4>
                <p style="font-size: 32px; font-weight: bold; color: var(--success);">{{ number_format($percentage, 1) }}%</p>
            </div>
            <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
                <h4 style="color: #3730a3;">Total Days</h4>
                <p style="font-size: 32px; font-weight: bold; color: var(--secondary);">{{ $attendance->count() }}</p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendance as $record)
                    <tr>
                        <td>{{ $record->attendance_date->format('d-m-Y') }}</td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ $record->status == 'present' ? '#d1fae5' : '#fee2e2' }}; color: {{ $record->status == 'present' ? '#065f46' : '#7f1d1d' }};">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                        <td>{{ $record->remarks }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 30px; color: #9ca3af;">No records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #9ca3af; padding: 30px;">Select a student to view attendance report</p>
    @endif
</div>
@endsection
