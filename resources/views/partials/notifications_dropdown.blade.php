{{-- resources/views/partials/notifications_dropdown.blade.php --}}
<div class="dropdown-menu dropdown-menu-end p-0" style="width: 380px; max-height: 500px; overflow: hidden;">
    <div class="d-flex justify-content-between align-items-center p-3 border-bottom" style="background: #f8f9fa;">
        <h6 class="mb-0 fw-bold">
            <i class="fas fa-bell me-2" style="color: #ffd078;"></i>
            Notifications
            <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;" id="notificationBadge">
                {{ $notifications->where('is_read', false)->count() }}
            </span>
        </h6>
        @if($notifications->where('is_read', false)->count() > 0)
            <button class="btn btn-sm btn-link text-decoration-none" onclick="marquerToutLu()" style="color: #b8860b;">
                Tout marquer comme lu
            </button>
        @endif
    </div>

    <div id="notificationList" style="max-height: 350px; overflow-y: auto;">
        @if($notifications->count() > 0)
            @foreach($notifications as $notification)
                <div class="dropdown-item notification-item p-3 border-bottom {{ !$notification->is_read ? 'bg-light' : '' }}"
                     style="border-left: 4px solid {{ !$notification->is_read ? '#ffd078' : 'transparent' }}; cursor: pointer;"
                     onclick="window.location.href='{{ $notification->lien ?? '#' }}'">
                    <div class="d-flex align-items-start gap-2">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas {{ $notification->icone }} fa-lg" style="color: {{ $notification->couleur }};"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <small class="fw-bold {{ !$notification->is_read ? 'text-dark' : 'text-muted' }}">
                                    {{ $notification->title }}
                                </small>
                                @if(!$notification->is_read)
                                    <span class="badge bg-primary" style="font-size: 0.5rem;">Nouveau</span>
                                @endif
                            </div>
                            <p class="mb-0 small text-muted">{{ Str::limit($notification->message, 60) }}</p>
                            <small class="text-muted" style="font-size: 0.6rem;">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                        @if(!$notification->is_read)
                            <button class="btn btn-sm btn-link p-0 text-muted" onclick="event.stopPropagation(); marquerLu({{ $notification->id }})">
                                <i class="fas fa-check-circle"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-4">
                <i class="fas fa-bell fa-3x mb-2" style="color: #ffd078;"></i>
                <p class="text-muted mb-0">Aucune notification</p>
            </div>
        @endif
    </div>

    <div class="p-2 text-center border-top">
        <a href="{{ route(Auth::user()->isCommercant() ? 'commercant.notifications.index' : 'agent.notifications.index') }}"
           class="text-decoration-none small" style="color: #b8860b;">
            Voir toutes les notifications
            <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<script>
function marquerLu(id) {
    const url = "{{ route(Auth::user()->isCommercant() ? 'commercant.notifications.mark-read' : 'agent.notifications.mark-read', '') }}/" + id;

    fetch(url, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
}

function marquerToutLu() {
    const url = "{{ route(Auth::user()->isCommercant() ? 'commercant.notifications.mark-all-read' : 'agent.notifications.mark-all-read') }}";

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
}
</script>
