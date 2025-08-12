<x-app-layout>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="page-title">Modifier le Congé</h4>
        </div>
        {{-- <div class="col-auto">
            <a href="{{ route('conges.conges') }}" class="btn btn-sm btn-light text-secondary d-flex align-items-center">
                <i class="la la-arrow-left" style="font-size: 22px;"></i>
                <span class="ms-2">Retour</span>
            </a>
        </div> --}}
        <div class="col-auto">
            <span class="text-muted">
                <a href="{{ url('/') }}" class="text-decoration-none">Home</a> /
                <a href="{{ route('conges.conges') }}" class="text-decoration-none">Congés</a> /
                Edit Congé
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('conges.update', $conge) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Date de Début</label>
                                <input type="date" id="start_date" name="date_debut" class="form-control"
                                    value="{{ old('date_debut', $conge->date_debut) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="form-label">Date de Fin</label>
                                <input type="date" id="end_date" name="date_fin" class="form-control"
                                    value="{{ old('date_fin', $conge->date_fin) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="motif" class="form-label">Motif</label>
                            <textarea id="motif" name="motif" class="form-control" rows="3">{{ old('motif', $conge->motif) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="type_conge" class="form-label">Type de Congé</label>
                            <select id="type_conge" name="type_conge" class="form-select" required>
                                <option value="conge" {{ $conge->type_conge == 'conge' ? 'selected' : '' }}>Congé</option>
                                <option value="conge_maladie" {{ $conge->type_conge == 'conge_maladie' ? 'selected' : '' }}>Congé maladie</option>
                                <option value="conge_maternite" {{ $conge->type_conge == 'conge_maternite' ? 'selected' : '' }}>Congé maternité</option>
                                <option value="conge_paternite" {{ $conge->type_conge == 'conge_paternite' ? 'selected' : '' }}>Congé paternité</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="days_difference" class="form-label">Nombre de jours</label>
                            <input type="text" id="days_difference"  class="form-control" value="{{ old('days_difference', $conge->nb_jours) }}" readonly>
                        </div>

                        <div class="text-end">
                            <div class="d-grid gap-2 col-3 mx-auto">
                                <button class="btn btn-sm btn-primary" type="submit">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    function calculateDays() {
        var startDate = document.getElementById('start_date').value;
        var endDate = document.getElementById('end_date').value;

        if (startDate && endDate) {
            var start = new Date(startDate);
            var end = new Date(endDate);

            var diffTime = end - start;
            var diffDays = diffTime / (1000 * 3600 * 24);

            if (diffDays < 0) {
                alert('La date de fin doit être après la date de début.');
                document.getElementById('days_difference').value = '';
            } else {
                document.getElementById('days_difference').value = diffDays;
            }
        }
    }
    document.getElementById('start_date').addEventListener('change', calculateDays);
    document.getElementById('end_date').addEventListener('change', calculateDays);
</script>
