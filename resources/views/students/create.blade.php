@extends('app')

@section('page-title', 'Add Student')
@section('title', 'Add Student')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Student Registration Form</h3>
    
    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Mobile *</label>
            <input type="text" name="mobile" value="{{ old('mobile') }}" required>
            @error('mobile')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
            @error('class_id')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Section *</label>
            <select name="section_id" required>
                <option value="">Select Section</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
            @error('section_id')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Academic Session *</label>
            <select name="academic_session_id" required>
                <option value="">Select Academic Session</option>
                @foreach($academicSessions as $session)
                    <option value="{{ $session->id }}" {{ old('academic_session_id') == $session->id ? 'selected' : '' }}>
                        {{ $session->name }}
                    </option>
                @endforeach
            </select>
            @error('academic_session_id')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender">
                <option value="">Select Gender</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" value="{{ old('city') }}">
        </div>

        <div class="form-group">
            <label>State</label>
            <input type="text" name="state" value="{{ old('state') }}">
        </div>

        <div class="form-group">
            <label>Postal Code</label>
            <input type="text" name="postal_code" value="{{ old('postal_code') }}">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Register Student</button>
            <a href="{{ route('students.index') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
