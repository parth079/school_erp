@extends('app')

@section('page-title', 'Edit Result')
@section('title', 'Edit Result')

@section('content')
<div class="card" style="max-width: 700px;">
    <h3>Edit Result</h3>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Display Custom Error --}}
    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('results.update', $result) }}">
        @csrf
        @method('PUT')

        {{-- Student --}}
        <div class="form-group">
            <label>Student *</label>
            <select name="student_id" required>
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option
                        value="{{ $student->id }}"
                        {{ old('student_id', $result->student_id) == $student->id ? 'selected' : '' }}
                    >
                        {{ $student->user->name ?? 'N/A' }}
                        @if($student->admission_no)
                            ({{ $student->admission_no }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Exam --}}
        <div class="form-group">
            <label>Exam *</label>
            <select name="exam_id" required>
                <option value="">Select Exam</option>
                @foreach($exams as $exam)
                    <option
                        value="{{ $exam->id }}"
                        {{ old('exam_id', $result->exam_id) == $exam->id ? 'selected' : '' }}
                    >
                        {{ $exam->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Subject --}}
        <div class="form-group">
            <label>Subject *</label>
            <select name="subject_id" required>
                <option value="">Select Subject</option>
                @foreach($subjects as $subject)
                    <option
                        value="{{ $subject->id }}"
                        {{ old('subject_id', $result->subject_id) == $subject->id ? 'selected' : '' }}
                    >
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Marks Obtained --}}
        <div class="form-group">
            <label>Marks Obtained *</label>
            <input
                type="number"
                name="obtained_marks"
                value="{{ old('obtained_marks', $result->obtained_marks) }}"
                min="0"
                max="100"
                step="0.01"
                placeholder="Enter marks out of 100"
                required
            >
            <small style="color: #6b7280;">Enter marks between 0 and 100.</small>
        </div>

        {{-- Buttons --}}
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Update Result</button>
            <a href="{{ route('results.index') }}"
               class="btn"
               style="background: #9ca3af; color: white;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection