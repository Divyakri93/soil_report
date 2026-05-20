@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Notifications</h2>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        @forelse($notifications as $notif)
        <div class="notification-item {{ $notif->is_read ? '' : 'unread' }}">
            <div class="notif-icon notif-type-{{ $notif->type }}">
                @if($notif->type === 'recommendation')<i class="bi bi-lightbulb"></i>
                @elseif($notif->type === 'alert')<i class="bi bi-exclamation-triangle"></i>
                @elseif($notif->type === 'weather')<i class="bi bi-cloud-rain"></i>
                @else<i class="bi bi-bell"></i>@endif
            </div>
            <div class="notif-content flex-grow-1">
                <div class="notif-title fw-medium">{{ $notif->title }}</div>
                <div class="notif-message text-muted small">{{ $notif->message }}</div>
                <div class="notif-time text-muted" style="font-size:0.75rem;">{{ $notif->created_at?->diffForHumans() }}</div>
            </div>
            @if(!$notif->is_read)
            <form method="POST" action="{{ route('notifications.read', $notif->_id) }}" class="ms-2">
                @csrf
                <button class="btn btn-sm btn-outline-secondary">Mark Read</button>
            </form>
            @endif
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>No notifications yet.
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="card-footer">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
