@extends('app')

@section('page-title', 'Notifications')
@section('title', 'Notifications')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Notifications</h2>
    @if($unreadCount > 0)
        <button class="btn btn-info" onclick="markAllRead()">Mark All as Read</button>
    @endif
</div>

<div class="card">
    @forelse($notifications as $notification)
        <div style="padding: 15px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong style="color: {{ $notification->is_read ? '#9ca3af' : '#1f2937' }};">{{ $notification->title }}</strong>
                <p style="color: #6b7280; margin: 5px 0; font-size: 14px;">{{ $notification->message }}</p>
                <small style="color: #9ca3af;">{{ $notification->created_at->diffForHumans() }}</small>
            </div>
            <form method="POST" action="{{ route('notifications.delete', $notification) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</button>
            </form>
        </div>
    @empty
        <p style="text-align: center; padding: 30px; color: #9ca3af;">No notifications</p>
    @endforelse
</div>

<div style="margin-top: 20px;">
    {{ $notifications->links() }}
</div>

<script>
function markAllRead() {
    fetch('{{ route('notifications.read-all') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(() => location.reload());
}
</script>
@endsection
