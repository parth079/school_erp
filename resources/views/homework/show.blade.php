@extends('app')

@section('page-title', 'Homework Details')
@section('title', $homework->title)

@section('content')
<div class="card">
    <div style="margin-bottom: 20px;">
        <h3>{{ $homework->title }}</h3>
        <p style="color: #6b7280; margin-top: 5px;">Subject: {{ $homework->subject->name }} | Class: {{ $homework->class->name }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 30px;">
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Due Date</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $homework->due_date->format('d-m-Y') }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Assigned By</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $homework->createdBy->name }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Status</h4>
            <p style="font-size: 18px; font-weight: bold; color: {{ now() > $homework->due_date ? 'var(--danger)' : 'var(--success)' }}; margin: 10px 0 0 0;">
                {{ now() > $homework->due_date ? 'Overdue' : 'Active' }}
            </p>
        </div>
    </div>

    <div style="margin-bottom: 30px; padding: 15px; background: #f3f4f6; border-radius: 5px;">
        <h4>Description</h4>
        <p>{{ $homework->description }}</p>
    </div>

    @if($homework->instructions)
        <div style="margin-bottom: 30px; padding: 15px; background: #f3f4f6; border-radius: 5px;">
            <h4>Instructions</h4>
            <p>{{ $homework->instructions }}</p>
        </div>
    @endif

    @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('homework.edit', $homework) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('homework.destroy', $homework) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    @endif
</div>
@endsection
