@extends('app')

@section('page-title', 'Students')
@section('title', 'Students')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Student Management</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Admission No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Class</th>
                <th>Section</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->admission_number }}</td>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>{{ $student->class->name ?? 'N/A' }}</td>
                    <td>{{ $student->section->name ?? 'N/A' }}</td>
                    <td>{{ $student->mobile }}</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 3px; background: {{ $student->admission_status == 'completed' ? '#d1fae5' : '#fef3c7' }}; color: {{ $student->admission_status == 'completed' ? '#065f46' : '#92400e' }};">
                            {{ ucfirst($student->admission_status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('students.show', $student) }}" class="btn btn-info" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 30px; color: #9ca3af;">No students found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $students->links() }}
</div>
@endsection
