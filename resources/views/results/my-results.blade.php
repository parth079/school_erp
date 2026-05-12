@extends('app')

@section('page-title', 'My Results')
@section('title', 'My Exam Results')

@section('content')
<div class="card">
    <h3>Your Exam Results</h3>
    
    @if($results->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Exam</th>
                    <th>Subject</th>
                    <th>Marks Obtained</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $result)
                    <tr>
                        <td>{{ $result->exam->name }}</td>
                        <td>{{ $result->subject->name }}</td>
                        <td>{{ number_format($result->obtained_marks, 2) }} / {{ $result->total_marks }}</td>
                        <td>{{ number_format($result->percentage, 1) }}%</td>
                        <td>
                            <span style="padding: 5px 10px; border-radius: 3px; font-weight: bold; background: {{ $result->grade == 'A' ? '#d1fae5' : ($result->grade == 'F' ? '#fee2e2' : '#fef3c7') }}; color: {{ $result->grade == 'A' ? '#065f46' : ($result->grade == 'F' ? '#7f1d1d' : '#92400e') }};">
                                {{ $result->grade }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #9ca3af; padding: 30px;">No results available yet</p>
    @endif
</div>
@endsection
