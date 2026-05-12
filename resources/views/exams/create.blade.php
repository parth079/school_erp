@extends('app')

@section('page-title', 'Create Exam')
@section('title', 'Create New Exam')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Create New Exam</h3>
    
    <form method="POST" action="{{ route('exams.store') }}">
        @csrf

        <div class="form-group">
            <label>Exam Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Midterm, Final Exam" required>
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Academic Session *</label>
            <select name="academic_session_id" required>
                <option value="">Select Academic Session</option>
                @foreach($academicSessions as $session)
                    <option value="{{ $session->id }}" {{ $session->is_active ? 'selected' : '' }}>{{ $session->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Start Date *</label>
            <input type="date" name="start_date" value="{{ old('start_date') }}" required>
        </div>

        <div class="form-group">
            <label>End Date *</label>
            <input type="date" name="end_date" value="{{ old('end_date') }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Exam description">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Create Exam</button>
            <a href="{{ route('exams.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
