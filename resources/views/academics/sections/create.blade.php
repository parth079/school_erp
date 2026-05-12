@extends('app')

@section('page-title', 'Add Section')
@section('title', 'Add Section')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Create New Section</h3>
    
    <form method="POST" action="{{ route('sections.store') }}">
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
            <label>Section Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., A, B, C" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Create Section</button>
            <a href="{{ route('sections.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
