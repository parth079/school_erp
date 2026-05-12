@extends('app')

@section('page-title', 'Edit Student')
@section('title', 'Edit Student - ' . $student->user->name)

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Edit Student Information</h3>
    
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" value="{{ old('name', $student->user->name) }}" required>
        </div>

        <div class="form-group">
            <label>Mobile *</label>
            <input type="text" name="mobile" value="{{ old('mobile', $student->mobile) }}" required>
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Section *</label>
            <select name="section_id" required>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ old('section_id', $student->section_id) == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
                <input
                    type="date"
                    name="date_of_birth"
                    value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender">
                <option value="">Select Gender</option>
                <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address">{{ old('address', $student->address) }}</textarea>
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" value="{{ old('city', $student->city) }}">
        </div>

        <div class="form-group">
            <label>State</label>
            <input type="text" name="state" value="{{ old('state', $student->state) }}">
        </div>

        <div class="form-group">
            <label>Postal Code</label>
            <input type="text" name="postal_code" value="{{ old('postal_code', $student->postal_code) }}">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
