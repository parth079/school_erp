@extends('app')

@section('page-title', 'Add Subject')
@section('title', 'Add Subject')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Create New Subject</h3>
    
    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf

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
            <label>Subject Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Subject Code *</label>
            <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g., MATH-101" required>
        </div>

        <div class="form-group">
            <label>Credits</label>
            <input type="number" name="credits" value="{{ old('credits', 1) }}" min="1">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Create Subject</button>
            <a href="{{ route('subjects.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
