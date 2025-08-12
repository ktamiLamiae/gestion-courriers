<x-app-layout>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="page-title">Edit Courrier</h4>
        </div>
        <div class="col-auto">
            <span class="text-muted">
                <a href="{{ url('/') }}" class="text-decoration-none">Home</a> /
                <a href="{{ route('courriers.index') }}" class="text-decoration-none">Courriers</a> / Détails
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-light">
                <div class="card-header d-flex justify-content-between align-items-center text-white">
                    <h5 class="card-title mb-0">{{ $courrier->titre }}</h5>
                    <span class="badge bg-light text-dark">{{ ucfirst($courrier->type) }}</span>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Référence:</strong> {{ $courrier->reference_number }}</li>
                        <li class="list-group-item align-items-center">
                            <strong>Type:</strong>
                            <span class="badge bg-success text-white">{{ ucfirst($courrier->type) }}</span>
                        </li>
                        <li class="list-group-item"><strong>Nature:</strong> {{ $courrier->nature }}</li>
                        <li class="list-group-item"><strong>Description:</strong> {{ $courrier->description }}</li>
                        <li class="list-group-item"><strong>Département:</strong> {{ $courrier->department->name }}</li>
                        <li class="list-group-item">
                            <strong>Statut:</strong>
                            <span class="badge bg-{{ $courrier->status->slug == 'completed' ? 'success' : 'warning' }}">
                                {{ $courrier->status->name }}
                            </span>
                        </li>
                        @if ($courrier->type == 'entrant')
                            <li class="list-group-item"><strong>Date de réception:</strong>
                                {{ $courrier->date_reception ? $courrier->date_reception->format('d/m/Y') : 'N/A' }}
                            </li>
                            <li class="list-group-item"><strong>Expéditeur:</strong> {{ $courrier->expediteur->name }}
                            </li>
                        @else
                            <li class="list-group-item"><strong>Date d'envoi:</strong>
                                {{ $courrier->date_envoi ? $courrier->date_envoi->format('d/m/Y') : 'N/A' }}</li>
                            <li class="list-group-item"><strong>Destinataire:</strong>
                                {{ $courrier->destinataire->name }}</li>
                        @endif

                        @if ($courrier->pieceJointe)
                            <li class="list-group-item align-items-center">
                                <strong>Pièce jointe:</strong>
                                <a href="{{ Storage::url($courrier->pieceJointe->file_path) }}" target="_blank"
                                    class="badge bg-light text-dark">
                                    📎 Voir
                                </a>
                            </li>
                        @endif
                    </ul>

                    {{-- @if ($courrier->statut_id == 5)
                        <button id="reactivateButton" class="btn btn-warning btn-sm mt-3" data-courrier-id="{{ $courrier->id }}">
                            <i class="bi bi-arrow-clockwise"></i> Réactiver
                        </button>
                    @endif --}}


                    <div class="d-flex gap-2 justify-content-center mt-3">
                        @if ($courrier->statut_id == 5 || $courrier->statut_id == 4)
                            <button id="reactivateBtn" class="btn btn-warning btn-sm reactivateBtn"
                                data-courrier-id="{{ $courrier->id }}">
                                <i class="bi bi-arrow-clockwise"></i> Réactiver
                            </button>
                        @endif
                        <a href="{{ session('from_archives') ? route('courriers.archives') : route('courriers.index') }}" 
                            class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left-circle"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.querySelectorAll('#reactivateBtn').forEach(function(button) {
    button.addEventListener('click', function() {
        const courrierId = this.getAttribute('data-courrier-id');
        fetch(`/courriers/${courrierId}/reactiver`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    _method: 'PATCH',
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);  
                if (data.success) {
                    alert('Courrier réactivé avec succès!');
                    const badge = this.closest('.card-body').querySelector('.badge.bg-warning');
                    if (badge) {
                        // badge.classList.replace('bg-warning', 'bg-success');
                        badge.textContent = 'En attente';
                    }
                    this.remove();
                } else {
                    alert('Une erreur s\'est produite lors de la réactivation du courrier.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Une erreur s\'est produite.');
            });
    });
});

</script>
