@extends('app')

@section('page-title', 'Results')
@section('title', 'Exam Results')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3>Exam Results</h3>
    <a href="{{ route('results.create') }}" class="btn btn-primary">+ Add Result</a>
</div>
<div class="card">
    <h3>Exam Results</h3>

    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('results.index') }}" style="display: flex; gap: 10px;">
            <select name="exam_id" onchange="this.form.submit()">
                <option value="">All Exams</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                        {{ $exam->name }} - {{ $exam->class->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Student</th>
                <th>Exam</th>
                <th>Subject</th>
                <th>Marks Obtained</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($results as $result)
                <tr>
                    <td>{{ $result->student->user->name }}</td>
                    <td>{{ $result->exam->name }}</td>
                    <td>{{ $result->subject->name }}</td>
                    <td>{{ number_format($result->obtained_marks, 2) }} / {{ $result->total_marks }}</td>
                    <td>{{ number_format($result->percentage, 1) }}%</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 3px; font-weight: bold;
                        background: {{ $result->grade == 'A' ? '#d1fae5' : ($result->grade == 'F' ? '#fee2e2' : '#fef3c7') }};
                        color: {{ $result->grade == 'A' ? '#065f46' : ($result->grade == 'F' ? '#7f1d1d' : '#92400e') }};">
                            {{ $result->grade }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('results.show', $result) }}" class="btn btn-info" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="{{ route('results.edit', $result) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form method="POST" action="{{ route('results.destroy', $result) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">
                        No results found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection