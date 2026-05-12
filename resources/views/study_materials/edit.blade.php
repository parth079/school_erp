@extends('app')

@section('page-title', 'Edit Study Material')
@section('title', 'Edit Study Material')

@section('content')
<div class="card" style="max-width: 700px;">
    <h3>Edit Study Material</h3>
    
    <form method="POST" action="{{ route('study-materials.update', $material) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Subject *</label>
            <select name="subject_id" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ old('subject_id', $material->subject_id) == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }} - {{ $subject->class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $material->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" value="{{ old('title', $material->title) }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $material->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Upload File (PDF, Images, Documents)</label>
            <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <small style="color: #6b7280; display: block; margin-top: 5px;">Max: 10MB. Allowed: PDF, JPG, PNG, DOC, DOCX (Leave empty to keep current file)</small>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Material</button>
            <a href="{{ route('study-materials.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
