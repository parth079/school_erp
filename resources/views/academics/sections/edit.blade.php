@extends('app')

@section('page-title', 'Edit Section')
@section('title', 'Edit Section')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Edit Section</h3>
    
    <form method="POST" action="{{ route('sections.update', $section) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $section->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Section Name *</label>
            <input type="text" name="name" value="{{ old('name', $section->name) }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $section->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Section</button>
            <a href="{{ route('sections.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
