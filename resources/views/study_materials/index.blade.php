@extends('app')

@section('page-title', 'Study Materials')
@section('title', 'Study Materials & LMS')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Study Materials</h2>
    @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin'))
        <a href="{{ route('study-materials.create') }}" class="btn btn-primary">+ Upload Material</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Subject</th>
                <th>Class</th>
                <th>Type</th>
                <th>Uploaded By</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
                <tr>
                    <td>{{ $material->title }}</td>
                    <td>{{ $material->subject->name }}</td>
                    <td>{{ $material->class->name }}</td>
                    <td>
                        <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: #e0e7ff; color: #3730a3;">
                            {{ strtoupper($material->file_type) }}
                        </span>
                    </td>
                    <td>{{ $material->uploadedBy->name }}</td>
                    <td>{{ $material->created_at->format('d-m-Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            {{-- Download Button --}}
                            <a href="{{ route('study-materials.download', $material) }}"
                            class="btn btn-primary"
                            style="padding: 5px 10px; font-size: 12px;">
                                Download
                            </a>

                            {{-- Delete Button --}}
                            @if(auth()->user()->hasRole('super-admin') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('teacher'))
                                <form action="{{ route('study-materials.destroy', $material) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this study material?');"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn"
                                            style="padding: 5px 10px;
                                                font-size: 12px;
                                                background-color: #dc2626;
                                                color: white;
                                                border: none;
                                                border-radius: 4px;
                                                cursor: pointer;">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">No study materials available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
