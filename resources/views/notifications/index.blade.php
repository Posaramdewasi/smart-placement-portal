@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Notifications</h1>
        </div>
        <div class="col-md-4 text-end">
            @if($notifications->where('read_at', null)->count() > 0)
                <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-check-all me-2"></i>Mark All as Read
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($notifications as $notification)
            <div class="col-md-12 mb-3">
                <div class="card {{ $notification->read_at ? '' : 'border-primary' }}">
                    <div class="card-body">
                        <div class="row align-items-start">
                            <div class="col-md-10">
                                <h6 class="card-title">
                                    {{ $notification->title }}
                                    @if(!$notification->read_at)
                                        <span class="badge bg-primary">New</span>
                                    @endif
                                </h6>
                                <p class="card-text text-muted">{{ $notification->message }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.markAsRead', $notification) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success" title="Mark as Read">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('notifications.delete', $notification) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-bell-slash text-muted mb-3" style="font-size: 3rem;"></i>
                        <p class="text-muted">You're all caught up! No notifications.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
