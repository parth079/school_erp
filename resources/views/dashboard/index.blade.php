@extends('app')

@section('page-title', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="grid">
    @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
        <div class="stat-card">
            <h4>Total Students</h4>
            <div class="value">{{ $total_students ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h4>Total Teachers</h4>
            <div class="value">{{ $total_teachers ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h4>Total Staff</h4>
            <div class="value">{{ $total_staff ?? 0 }}</div>
        </div>
        <div class="stat-card">
            <h4>Total Fees</h4>
            <div class="value">₹ {{ number_format($total_fees ?? 0, 2) }}</div>
        </div>
        <div class="stat-card">
            <h4>Fees Collected</h4>
            <div class="value">₹ {{ number_format($total_fees_collected ?? 0, 2) }}</div>
        </div>
        <div class="stat-card">
            <h4>Pending Fees</h4>
            <div class="value">₹ {{ number_format($pending_fees ?? 0, 2) }}</div>
        </div>
    @elseif(auth()->user()->hasRole('student'))
        <div class="stat-card">
            <h4>Attendance %</h4>
            <div class="value">{{ number_format($attendance_percentage ?? 0, 1) }}%</div>
        </div>
        <div class="stat-card">
            <h4>Pending Fees</h4>
            <div class="value">₹ {{ number_format($pending_fees ?? 0, 2) }}</div>
        </div>
    @elseif(auth()->user()->hasRole('teacher'))
        <div class="stat-card">
            <h4>My Classes</h4>
            <div class="value">{{ $total_classes ?? 0 }}</div>
        </div>
    @endif
</div>

<div class="card">
    <h3>📊 Welcome to School ERP System</h3>
    <p style="color: #6b7280; line-height: 1.6;">
        This is your centralized School Management System. Select options from the sidebar to manage students, 
        academics, attendance, fees, exams, and more.
    </p>
</div>

@if(auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
    <div class="grid" style="margin-top: 30px;">
        <div class="card">
            <h3>Quick Links</h3>
            <a href="{{ route('students.create') }}" class="btn btn-primary">Add New Student</a><br><br>
            <a href="{{ route('attendance.create') }}" class="btn btn-primary">Mark Attendance</a><br><br>
            <a href="{{ route('fees.collect') }}" class="btn btn-primary">Collect Fees</a><br><br>
            <a href="{{ route('exams.enter-marks') }}" class="btn btn-primary">Enter Marks</a>
        </div>
    </div>
@endif
@endsection
