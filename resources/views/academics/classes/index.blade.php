@extends('app')

@section('page-title', 'Classes')
@section('title', 'Class Management')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Classes</h2>
    <a href="{{ route('classes.create') }}" class="btn btn-primary">+ Add Class</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Sections</th>
                <th>Students</th>
                <th>Subjects</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
                <tr>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->sections->count() }}</td>
                    <td>{{ $class->students->count() }}</td>
                    <td>{{ $class->subjects->count() }}</td>
                    <td>
                        <a href="{{ route('classes.show', $class) }}" class="btn btn-info" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="{{ route('classes.edit', $class) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form method="POST" action="{{ route('classes.destroy', $class) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: #9ca3af;">No classes found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
