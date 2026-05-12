@extends('app')

@section('page-title', 'Create Fee Structure')
@section('title', 'Create Fee Structure')

@section('content')
<div class="card" style="max-width: 600px;">
    <h3>Create New Fee Structure</h3>
    
    <form method="POST" action="{{ route('fees.structures.store') }}">
        @csrf

        <div class="form-group">
            <label>Class *</label>
            <select name="class_id" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Fee Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Tuition Fee, Lab Fee" required>
        </div>

        <div class="form-group">
            <label>Amount *</label>
            <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount') }}" required>
        </div>

        <div class="form-group">
            <label>Frequency *</label>
            <select name="frequency" required>
                <option value="monthly">Monthly</option>
                <option value="quarterly">Quarterly</option>
                <option value="annual" selected>Annual</option>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Create Fee Structure</button>
            <a href="{{ route('fees.structures') }}" class="btn" style="background: #9ca3af; color: white;">Cancel</a>
        </div>
    </form>
</div>
@endsection
