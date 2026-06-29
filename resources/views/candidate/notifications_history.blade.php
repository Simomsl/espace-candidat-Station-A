@extends('layouts.dashboard')

@section('title', __('History of Notifications - Station A'))

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h1 class="fw-bold text-dark mb-1">{{ __('Notification Center') }}</h1>
        <p class="text-muted mb-0">{{ __('Stay updated with notifications regarding your application, program assignments, and training events.') }}</p>
    </div>
    <div>
        <button onclick="markAllNotificationsAsRead()" class="btn btn-outline-primary btn-sm rounded-pill px-4">
            <i class="fa-solid fa-check-double me-1"></i>{{ __('Mark all as read') }}
        </button>
    </div>
</div>

<div class="card card-premium p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <tbody>
                @forelse($notifications as $notif)
                    <tr class="notification-row {{ !$notif->is_read ? 'table-warning bg-opacity-10 fw-bold' : '' }}" id="notif-row-{{ $notif->id }}">
                        <td style="width: 60px; text-align: center;">
                            @php
                                $icon = 'fa-bell';
                                $bg = 'bg-primary';
                                if($notif->type === 'new_message') { $icon = 'fa-envelope'; $bg = 'bg-info'; }
                                elseif($notif->type === 'status_change') { $icon = 'fa-circle-check'; $bg = 'bg-warning'; }
                                elseif($notif->type === 'program_assigned') { $icon = 'fa-graduation-cap'; $bg = 'bg-success'; }
                                elseif($notif->type === 'new_training') { $icon = 'fa-chalkboard-user'; $bg = 'bg-danger'; }
                                elseif($notif->type === 'training_reminder') { $icon = 'fa-clock'; $bg = 'bg-secondary'; }
                                elseif($notif->type === 'document_validation') { $icon = 'fa-file-shield'; $bg = 'bg-cyan'; }
                            @endphp
                            <div class="avatar-sm rounded-circle {{ $bg }} text-white d-flex align-items-center justify-content-center mx-auto" style="width: 40px; height: 40px;">
                                <i class="fa-solid {{ $icon }}"></i>
                            </div>
                        </td>
                        <td>
                            <div class="text-dark">{{ $notif->title }}</div>
                            <small class="text-muted d-block font-normal">{{ $notif->message }}</small>
                        </td>
                        <td style="width: 150px;" class="text-end">
                            <span class="text-muted small d-block">{{ $notif->created_at->diffForHumans() }}</span>
                        </td>
                        <td style="width: 100px;" class="text-end">
                            @if(!$notif->is_read)
                                <button onclick="markNotificationRead({{ $notif->id }})" class="btn btn-sm btn-outline-success rounded-pill px-3" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-check"></i> {{ __('Read') }}
                                </button>
                            @else
                                <span class="text-success small"><i class="fa-solid fa-circle-check"></i> {{ __('Read') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-bell-slash fs-2 mb-3 d-block text-muted"></i>
                            {{ __('You do not have any notifications yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection

@section('script')
<script>
function markNotificationRead(id) {
    fetch(`/dashboard/notifications/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            const row = document.getElementById(`notif-row-${id}`);
            if(row) {
                row.classList.remove('table-warning', 'bg-opacity-10', 'fw-bold');
                const btnCell = row.cells[3];
                btnCell.innerHTML = '<span class="text-success small"><i class="fa-solid fa-circle-check"></i> {{ __("Read") }}</span>';
            }
            // Update the layout unread count bell badge
            updateNotificationsDropdown();
        }
    });
}

function markAllNotificationsAsRead() {
    fetch('/dashboard/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            window.location.reload();
        }
    });
}
</script>
@endsection
