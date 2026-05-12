@extends('app')

@section('page-title', $class->name)
@section('title', 'Class - ' . $class->name)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>{{ $class->name }}</h2>
        <a href="{{ route('classes.edit', $class) }}" class="btn btn-primary">Edit</a>
    </div>

    <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
        <div>
            <h4>Sections: {{ $class->sections->count() }}</h4>
            <ul style="list-style: none;">
                @foreach($class->sections as $section)
                    <li style="padding: 5px 0;">{{ $section->name }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h4>Subjects: {{ $class->subjects->count() }}</h4>
            <ul style="list-style: none;">
                @foreach($class->subjects as $subject)
                    <li style="padding: 5px 0;">{{ $subject->name }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h4>Students: {{ $class->students->count() }}</h4>
        </div>
    </div>
</div>
@endsection
