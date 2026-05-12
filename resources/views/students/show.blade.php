@extends('app')

@section('page-title', 'View Student')
@section('title', $student->user->name)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between;">
        <div>
            <h2>{{ $student->user->name }}</h2>
            <p style="color: #6b7280; margin-top: 10px;">
                <strong>Admission No:</strong> {{ $student->admission_number }} |
                <strong>Roll No:</strong> {{ $student->roll_number }} |
                <strong>Class:</strong> {{ $student->class->name }} - {{ $student->section->name }}
            </p>
        </div>
        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
    </div>

    <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <h4>Personal Information</h4>
            <p><strong>Email:</strong> {{ $student->user->email }}</p>
            <p><strong>Mobile:</strong> {{ $student->mobile }}</p>
            <p><strong>Date of Birth:</strong> {{ $student->date_of_birth }}</p>
            <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>
        </div>
        <div>
            <h4>Academic Information</h4>
            <p><strong>Class:</strong> {{ $student->class->name }}</p>
            <p><strong>Section:</strong> {{ $student->section->name }}</p>
            <p><strong>Academic Session:</strong> {{ $student->academicSession->name }}</p>
            <p><strong>Status:</strong> {{ ucfirst($student->admission_status) }}</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 20px;">
    <div class="card">
        <h4>Attendance</h4>
        <p style="font-size: 24px; font-weight: bold; color: var(--success);">
            {{ number_format($student->getAttendancePercentage(), 1) }}%
        </p>
        <a href="{{ route('attendance.report') }}" class="btn btn-info">View Report</a>
    </div>
    <div class="card">
        <h4>Fees</h4>
        <p style="font-size: 24px; font-weight: bold; color: var(--primary);">
            ₹ {{ number_format($student->fees->sum('amount'), 2) }}
        </p>
        <a href="{{ route('fees.index') }}" class="btn btn-info">View Fees</a>
    </div>
    <div class="card">
        <h4>Results</h4>
        <p style="font-size: 24px; font-weight: bold; color: var(--warning);">
            {{ $student->results->count() }} Results
        </p>
        <a href="{{ route('results.index') }}" class="btn btn-info">View Results</a>
    </div>
</div>
@endsection
