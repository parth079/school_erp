@extends('app')

@section('page-title', 'Attendance')
@section('title', 'Attendance Records')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Attendance</h2>
    @if(!auth()->user()->hasRole('student'))
        <a href="{{ route('attendance.create') }}" class="btn btn-primary">+ Mark Attendance</a>
    @endif
</div>

<div class="card">
    @if(auth()->user()->hasRole('student'))
        <div style="margin-bottom: 20px;">
            <a href="{{ route('attendance.my-report') }}" class="btn btn-primary">View My Attendance Report</a>
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Date</th>
                <th>Status</th>
                <th>Marked By</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendance as $record)
                <tr>
                    <td>{{ $record->student->user->name }}</td>
                    <td>{{ $record->attendance_date->format('d-m-Y') }}</td>
                    <td>
                        <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ $record->status == 'present' ? '#d1fae5' : ($record->status == 'absent' ? '#fee2e2' : '#fef3c7') }}; color: {{ $record->status == 'present' ? '#065f46' : ($record->status == 'absent' ? '#7f1d1d' : '#92400e') }};">
                            {{ ucfirst($record->status) }}
                        </span>
                    </td>
                    <td>{{ $record->markedBy->name ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #9ca3af;">No attendance records</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
