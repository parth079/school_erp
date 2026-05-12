@extends('app')

@section('page-title', 'Enter Marks')
@section('title', 'Enter Student Marks')

@section('content')
<div class="card">
    <h3>Enter Exam Marks</h3>
    
    <form method="POST" action="{{ route('exams.store-marks') }}">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label>Exam *</label>
                <select name="exam_id" id="exam_select" onchange="updateSubjects()" required>
                    <option value="">Select Exam</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}">{{ $exam->name }} - {{ $exam->class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Subject *</label>
                <select name="subject_id" id="subject_select" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="marks_container" style="display: none;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Roll No.</th>
                        <th>Student Name</th>
                        <th>Marks (Out of 100)</th>
                    </tr>
                </thead>
                <tbody id="marks_list">
                </tbody>
            </table>

            <button type="submit" class="btn btn-success" style="margin-top: 20px;">Save Marks</button>
        </div>
    </form>
</div>

<script>
function updateSubjects() {
    const examId = document.getElementById('exam_select').value;
    if (!examId) return;

    // Get subjects and students for the exam
    fetch(`/exams/${examId}`)
        .then(r => r.json())
        .then(data => {
            // Populate subjects based on class
        });
}
</script>
@endsection
