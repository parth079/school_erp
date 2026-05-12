@extends('app')

@section('page-title', 'Create Homework')
@section('title', 'Assign Homework')

@section('content')
<div class="card" style="max-width: 700px;">
    <h3>Assign New Homework</h3>
    
    <form method="POST" action="{{ route('homework.store') }}">
        @csrf

        <div class="form-group">
            <label>Subject *</label>
            <select name="subject_id" required>
                <option value="">Select Subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }} - {{ $subject->class->name }}</option>
                @endforeach
            </select>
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
            <label>Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Instructions</label>
            <textarea name="instructions">{{ old('instructions') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Assigned Date *</label>
                <input type="date" name="assigned_date" value="{{ old('assigned_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Due Date *</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" required>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Assign Homework</button>
            <a href="{{ route('homework.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
