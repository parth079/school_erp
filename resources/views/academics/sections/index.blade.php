@extends('app')

@section('page-title', 'Sections')
@section('title', 'Section Management')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Sections</h2>
    <a href="{{ route('sections.create') }}" class="btn btn-primary">+ Add Section</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Class</th>
                <th>Students</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sections as $section)
                <tr>
                    <td>{{ $section->name }}</td>
                    <td>{{ $section->class->name }}</td>
                    <td>{{ $section->students->count() }}</td>
                    <td>
                        <a href="{{ route('sections.edit', $section) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form method="POST" action="{{ route('sections.destroy', $section) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #9ca3af;">No sections found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
