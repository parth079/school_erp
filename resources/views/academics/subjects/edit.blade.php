@extends('app')

@section('page-title', 'Edit Subject')
@section('title', 'Edit Subject')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Edit Subject</h3>
    
    <form method="POST" action="{{ route('subjects.update', $subject) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $subject->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Subject Name *</label>
            <input type="text" name="name" value="{{ old('name', $subject->name) }}" required>
        </div>

        <div class="form-group">
            <label>Subject Code *</label>
            <input type="text" name="code" value="{{ old('code', $subject->code) }}" required>
        </div>

        <div class="form-group">
            <label>Credits</label>
            <input type="number" name="credits" value="{{ old('credits', $subject->credits) }}" min="1">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $subject->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Subject</button>
            <a href="{{ route('subjects.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
