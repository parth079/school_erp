@extends('app')

@section('page-title', 'Exams')
@section('title', 'Exam Management')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Exams</h2>
    <a href="{{ route('exams.create') }}" class="btn btn-primary">+ Create Exam</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Exam Name</th>
                <th>Class</th>
                <th>Session</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Results</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exams as $exam)
                <tr>
                    <td>{{ $exam->name }}</td>
                    <td>{{ $exam->class->name }}</td>
                    <td>{{ $exam->academicSession->name }}</td>
                    <td>{{ $exam->start_date->format('d-m-Y') }}</td>
                    <td>{{ $exam->end_date->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('exams.results', $exam) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">View Results</a>
                    </td>
                    <td>
                        <a href="{{ route('exams.show', $exam) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="{{ route('exams.edit', $exam) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form method="POST" action="{{ route('exams.destroy', $exam) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">No exams found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
