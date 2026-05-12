@extends('app')

@section('page-title', 'Edit Exam')
@section('title', 'Edit Exam')

@section('content')
<div class="card" style="max-width: 700px;">
    <h3>Edit Exam</h3>
    
    <form method="POST" action="{{ route('exams.update', $exam) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Exam Name *</label>
            <input type="text" name="name" value="{{ old('name', $exam->name) }}" required>
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $exam->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Academic Session *</label>
            <select name="academic_session_id" required>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}" {{ old('academic_session_id', $exam->academic_session_id) == $session->id ? 'selected' : '' }}>
                        {{ $session->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Start Date *</label>
            <input type="date" name="start_date" value="{{ old('start_date', $exam->start_date->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label>End Date *</label>
            <input type="date" name="end_date" value="{{ old('end_date', $exam->end_date->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $exam->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Exam</button>
            <a href="{{ route('exams.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
