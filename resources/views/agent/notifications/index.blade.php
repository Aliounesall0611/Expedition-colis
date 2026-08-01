{{-- resources/views/agent/notifications/index.blade.php --}}
@extends('layouts.agent')

@section('title', 'Mes notifications')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-bell fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Mes notifications</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-circle me-1" style="color: #ffd078;"></i>
                                    {{ $nonLues }} notifications non lues
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @if($nonLues > 0)
                                <button class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;" onclick="marquerToutLu()">
                                    <i class="fas fa-check-double me-2"></i>
                                    Tout marquer comme lu
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('agent.notifications.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Filtre</label>
                    <select name="filtre" class="form-select">
                        <option value="toutes" {{ request('filtre') == 'toutes' ? 'selected' : '' }}>Toutes</option>
                        <option value="non_lues" {{ request('filtre') == 'non_lues' ? 'selected' : '' }}>Non lues</option>
                        <option value="lues" {{ request('filtre') == 'lues' ? 'selected' : '' }}>Lues</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Type</label>
                    <select name="type" class="form-select">
                        <option value="">Tous</option>
                        <option value="RETOUR_URGENT" {{ request('type') == 'RETOUR_URGENT' ? 'selected' : '' }}>Retour urgent</option>
                        <option value="DELAI_PROCHES" {{ request('type') == 'DELAI_PROCHES' ? 'selected' : '' }}>Délais proches</option>
                        <option value="RETOUR_INITIE" {{ request('type') == 'RETOUR_INITIE' ? 'selected' : '' }}>Retour initié</option>
                        <option value="LIVRAISON_TERMINEE" {{ request('type') == 'LIVRAISON_TERMINEE' ? 'selected' : '' }}>Livraison terminée</option>
                        <option value="ECHEC_LIVRAISON" {{ request('type') == 'ECHEC_LIVRAISON' ? 'selected' : '' }}>Échec livraison</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-muted">Recherche</label>
                    <input type="text" name="recherche" class="form-control" placeholder="Titre, message..." value="{{ request('recherche') }}">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste des notifications --}}
    <div class="card">
        <div class="card-body p-0">
            @if($notifications->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($notifications as $notification)
                        <div class="list-group-item list-group-item-action px-4 py-3 {{ !$notification->is_read ? 'bg-light' : '' }}"
                             style="border-left: 4px solid {{ !$notification->is_read ? '#ffd078' : 'transparent' }};">
                            <div class="d-flex align-items-start gap-3">
                                {{-- Icône --}}
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle p-2" style="background: {{ !$notification->is_read ? 'rgba(255, 208, 120, 0.2)' : '#f0f0f0' }};">
                                        <i class="fas {{ $notification->icone }} fa-lg" style="color: {{ !$notification->is_read ? '#b8860b' : '#6c757d' }};"></i>
                                    </div>
                                </div>

                                {{-- Contenu --}}
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 {{ !$notification->is_read ? 'fw-bold' : '' }}">
                                                {{ $notification->title }}
                                                @if(!$notification->is_read)
                                                    <span class="badge bg-primary ms-2" style="font-size: 0.6rem;">Nouveau</span>
                                                @endif
                                            </h6>
                                            <p class="mb-1 text-muted small">{{ $notification->message }}</p>
                                            <div class="d-flex gap-3 mt-1">
                                                <small class="text-muted">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-tag me-1"></i>
                                                    {{ str_replace('_', ' ', ucfirst(strtolower($notification->type))) }}
                                                </small>
                                                @if($notification->colis)
                                                    <small class="text-muted">
                                                        <i class="fas fa-box me-1"></i>
                                                        {{ $notification->colis->reference }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 flex-shrink-0">
                                            @if($notification->lien)
                                                <a href="{{ $notification->lien }}" class="btn btn-sm btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                                    Voir
                                                </a>
                                            @endif
                                            @if(!$notification->is_read)
                                                <button class="btn btn-sm btn-outline-secondary" onclick="marquerLu({{ $notification->id }})">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-3">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bell fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucune notification</h5>
                    <p class="text-muted">Vous n'avez pas encore de notifications.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Formulaire pour marquer comme lu --}}
<form id="markReadForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>
@endsection

@push('scripts')
<script>
function marquerLu(id) {
    if (confirm('Marquer cette notification comme lue ?')) {
        const form = document.getElementById('markReadForm');
        form.action = "{{ route('agent.notifications.mark-read', '') }}/" + id;
        form.submit();
    }
}

function marquerToutLu() {
    if (confirm('Marquer toutes les notifications comme lues ?')) {
        const form = document.getElementById('markReadForm');
        form.action = "{{ route('agent.notifications.mark-all-read') }}";
        form.submit();
    }
}
</script>
@endpush
