@extends('app')

@section('page-title', 'Homework')
@section('title', 'Homework & Assignments')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Homework</h2>
    @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
        <a href="{{ route('homework.create') }}" class="btn btn-primary">+ Assign Homework</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Subject</th>
                <th>Class</th>
                <th>Due Date</th>
                <th>Assigned By</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($homework as $homeworke)
                <tr>
                    <td>{{ $homeworke->title }}</td>
                    <td>{{ $homeworke->subject->name }}</td>
                    <td>{{ $homeworke->class->name }}</td>
                    <td>{{ $homeworke->due_date->format('d-m-Y') }}</td>
                    <td>{{ $homeworke->createdBy->name }}</td>
                    <td>
                        <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ now() > $homeworke->due_date ? '#fee2e2' : '#d1fae5' }}; color: {{ now() > $homeworke->due_date ? '#7f1d1d' : '#065f46' }};">                            {{ now() > $homeworke->due_date ? 'Overdue' : 'Active' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('homework.show', $homeworke->id) }}"
                        class="btn btn-primary"
                        style="padding: 5px 10px; font-size: 12px;">
                            View
                        </a>

                        @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
                            <a href="{{ route('homework.edit', $homeworke->id) }}"
                            class="btn btn-primary"
                            style="padding: 5px 10px; font-size: 12px;">
                                Edit
                            </a>

                            <form method="POST"
                                action="{{ route('homework.destroy', $homeworke->id) }}"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger"
                                        style="padding: 5px 10px; font-size: 12px;">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">No homework assigned</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
