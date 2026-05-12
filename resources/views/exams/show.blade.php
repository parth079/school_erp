@extends('app')

@section('page-title', 'Exam Details')
@section('title', $exam->name)

@section('content')
<div class="card">
    <div style="margin-bottom: 20px;">
        <h3>{{ $exam->name }}</h3>
        <p style="color: #6b7280; margin-top: 5px;">Class: {{ $exam->class->name }} | Session: {{ $exam->academicSession->name }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 30px;">
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Start Date</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $exam->start_date->format('d-m-Y') }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">End Date</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $exam->end_date->format('d-m-Y') }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Total Subjects</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $exam->class->subjects->count() }}</p>
        </div>
    </div>

    @if($exam->description)
        <div style="margin-bottom: 30px; padding: 15px; background: #f3f4f6; border-radius: 5px;">
            <h4>Description</h4>
            <p>{{ $exam->description }}</p>
        </div>
    @endif

    <div style="margin-bottom: 30px;">
        <h4>Subjects in this Exam</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Code</th>
                    <th>Credits</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exam->class->subjects as $subject)
                    <tr>
                        <td>{{ $subject->name }}</td>
                        <td>{{ $subject->code }}</td>
                        <td>{{ $subject->credits }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 20px; color: #9ca3af;">No subjects</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="display: flex; gap: 10px;">
        <a href="{{ route('exams.edit', $exam) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('exams.results', $exam) }}" class="btn btn-primary">View Results</a>
        <form method="POST" action="{{ route('exams.destroy', $exam) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
</div>
@endsection
