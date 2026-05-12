@extends('app')

@section('page-title', 'Edit Class')
@section('title', 'Edit Class - ' . $class->name)

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Edit Class</h3>
    
    <form method="POST" action="{{ route('classes.update', $class) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Class Name *</label>
            <input type="text" name="name" value="{{ old('name', $class->name) }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $class->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Class</button>
            <a href="{{ route('classes.show', $class) }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
