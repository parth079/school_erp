@extends('app')

@section('page-title', 'Study Material Details')
@section('title', $material->title)

@section('content')
<div class="card">
    <div style="margin-bottom: 20px;">
        <h3>{{ $material->title }}</h3>
        <p style="color: #6b7280; margin-top: 5px;">Subject: {{ $material->subject->name }} | Class: {{ $material->class->name }}</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 30px;">
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">File Type</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ strtoupper($material->file_type) }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Uploaded By</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $material->uploadedBy->name }}</p>
        </div>
        <div style="background: #e0e7ff; padding: 15px; border-radius: 5px;">
            <h4 style="color: #3730a3; margin: 0;">Upload Date</h4>
            <p style="font-size: 18px; font-weight: bold; color: var(--secondary); margin: 10px 0 0 0;">{{ $material->created_at->format('d-m-Y') }}</p>
        </div>
    </div>

    @if($material->description)
        <div style="margin-bottom: 30px; padding: 15px; background: #f3f4f6; border-radius: 5px;">
            <h4>Description</h4>
            <p>{{ $material->description }}</p>
        </div>
    @endif

    <div style="display: flex; gap: 10px;">
        <a href="{{ route('study-materials.download', $material) }}" class="btn btn-success">⬇️ Download</a>
        @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
            <a href="{{ route('study-materials.edit', $material) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('study-materials.destroy', $material) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        @endif
    </div>
</div>
@endsection
