@extends('app')

@section('page-title', 'Mark Attendance')
@section('title', 'Mark Attendance')

@section('content')
<div class="card" style="max-width: 900px;">
    <h3>Mark Attendance</h3>
    
    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label>Class *</label>
                <select id="class_select" onchange="updateSections()">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Section *</label>
                <select id="section_select" name="section_id" onchange="getStudents()" required>
                    <option value="">Select Section</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Attendance Date *</label>
            <input type="date" name="attendance_date" value="{{ old('attendance_date', date('Y-m-d')) }}" required>
        </div>

        <div id="students_container" style="display: none; margin-top: 30px;">
            <h4>Students Attendance</h4>
            <table class="table" style="margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Roll No.</th>
                        <th>Student Name</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody id="students_list">
                </tbody>
            </table>

            <button type="submit" class="btn btn-success" style="margin-top: 20px;">Save Attendance</button>
        </div>
    </form>
</div>

<script>
function getStudents() {
    const sectionId = document.getElementById('section_select').value;
    if (!sectionId) return;

    fetch(`{{ route('attendance.get-students') }}?section_id=${sectionId}`)
        .then(r => r.json())
        .then(students => {
            let html = '';
            students.forEach((student, index) => {
                html += `
                    <tr>
                        <td>${student.roll_number || 'N/A'}</td>
                        <td>${student.user.name}</td>
                        <td>
                            <select name="attendance[${student.id}]" required>
                                <option value="present">Present</option>
                                <option value="absent" selected>Absent</option>
                                <option value="late">Late</option>
                                <option value="leave">Leave</option>
                            </select>
                        </td>
                        <td><input type="text" name="remarks[${student.id}]" style="width: 100%; padding: 5px;"></td>
                    </tr>
                `;
            });
            document.getElementById('students_list').innerHTML = html;
            document.getElementById('students_container').style.display = 'block';
        });
}

function updateSections() {
    // Filter sections based on selected class
}
</script>
@endsection
