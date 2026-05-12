@extends('app')

@section('page-title', 'Edit Homework')
@section('title', 'Edit Homework')

@section('content')
<div class="card" style="max-width: 700px;">
    <h3>Edit Homework</h3>
    
    <form method="POST" action="{{ route('homework.update', $homework) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Subject *</label>
            <select name="subject_id" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ old('subject_id', $homework->subject_id) == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }} - {{ $subject->class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $homework->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" value="{{ old('title', $homework->title) }}" required>
        </div>

        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" required>{{ old('description', $homework->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Instructions</label>
            <textarea name="instructions">{{ old('instructions', $homework->instructions) }}</textarea>
        </div>

        <div class="form-group">
            <label>Due Date *</label>
            <input type="date" name="due_date" value="{{ old('due_date', $homework->due_date->format('Y-m-d')) }}" required>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Homework</button>
            <a href="{{ route('homework.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
