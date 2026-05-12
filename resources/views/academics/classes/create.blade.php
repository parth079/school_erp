@extends('app')

@section('page-title', 'Add Class')
@section('title', 'Add Class')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Create New Class</h3>
    
    <form method="POST" action="{{ route('classes.store') }}">
        @csrf

        <div class="form-group">
            <label>Class Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Class 1, Grade 10" required>
            @error('name')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Class description">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Create Class</button>
            <a href="{{ route('classes.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
