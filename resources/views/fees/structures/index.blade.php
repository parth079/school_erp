@extends('app')

@section('page-title', 'Fee Structures')
@section('title', 'Fee Structure Management')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Fee Structures</h2>
    <a href="{{ route('fees.structures.create') }}" class="btn btn-primary">+ Create Fee Structure</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Class</th>
                <th>Amount</th>
                <th>Frequency</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($structures as $structure)
                <tr>
                    <td>{{ $structure->name }}</td>
                    <td>{{ $structure->class->name }}</td>
                    <td>₹ {{ number_format($structure->amount, 2) }}</td>
                    <td>{{ ucfirst($structure->frequency) }}</td>
                    <td>
                        <span style="padding: 3px 8px; border-radius: 3px; font-size: 12px; background: {{ $structure->is_active ? '#d1fae5' : '#fee2e2' }}; color: {{ $structure->is_active ? '#065f46' : '#7f1d1d' }};">
                            {{ $structure->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</button>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #9ca3af;">No fee structures found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
