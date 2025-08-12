<x-app-layout>
    <div class="row align-items-center mb-2">
        <div class="col">
            <h4 class="page-title">Add Courriers</h4>
        </div>
        <div class="col-auto">
            <span class="text-muted">
                <a href="{{ url('/') }}" class="text-decoration-none">Home</a> /
                <a href="{{ route('courriers.index') }}" class="text-decoration-none">Courriers</a> /
                Add Courrier
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Add Courrier</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('courriers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Type of courrier -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="type" class="form-label">Type de courrier <span class="text-danger">*</span></label>
                                <select class="form-select" id="type" name="type" onchange="updateForm()" required>
                                    <option value="entrant" {{ old('type', $type) == 'entrant' ? 'selected' : '' }}>Entrant</option>
                                    <option value="sortant" {{ old('type', $type) == 'sortant' ? 'selected' : '' }}>Sortant</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="entity_id" class="form-label">
                                    <span id="entity-label">{{ old('type', $type) == 'entrant' ? 'Expéditeur' : 'Destinataire' }}</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="entity_id"
                                    name="{{ old('type', $type) == 'entrant' ? 'expediteur_id' : 'destinataire_id' }}"
                                    required>
                                    <option id="default-option" value="" disabled selected>
                                        {{ old('type', $type) == 'entrant' ? 'Sélectionner Expéditeur' : 'Sélectionner Destinataire' }}
                                    </option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ (old('expediteur_id') == $user->id && old('type', $type) == 'entrant') 
                                                || (old('destinataire_id') == $user->id && old('type', $type) == 'sortant') 
                                                ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="date_field" class="form-label">
                                    <span id="date-label">{{ old('type', $type) == 'entrant' ? 'Reçu le' : 'Envoyé le' }}</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="date_field"
                                    name="{{ old('type', $type) == 'entrant' ? 'date_reception' : 'date_envoi' }}"
                                    value="{{ old(old('type', $type) == 'entrant' ? 'date_reception' : 'date_envoi') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="statut_id" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select" id="statut_id" name="statut_id" onchange="update()" required>
                                    <option value="" disabled {{ old('statut_id') ? '' : 'selected' }}>Select Statut</option>
                                    @foreach ($statuts as $statut)
                                        <option value="{{ $statut->id }}"
                                            {{ old('statut_id') == $statut->id ? 'selected' : '' }}>
                                            {{ $statut->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-3" id="commentaire-container" style="display: {{ old('statut_id') == 5 ? 'block' : 'none' }};">
                                <label for="commentaire" class="form-label">Commentaire sur le refus</label>
                                <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Entrez votre commentaire ici">{{ old('commentaire') }}</textarea>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                    <option value="" disabled {{ old('department_id') ? '' : 'selected' }}>Choose Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="nature" class="form-label">Nature <span class="text-danger">*</span></label>
                                <select class="form-select" id="nature" name="nature" required>
                                    <option value="" disabled {{ old('nature') ? '' : 'selected' }}>Select Nature</option>
                                    <option value="administratif" {{ old('nature') == 'administratif' ? 'selected' : '' }}>Administratif</option>
                                    <option value="officiel" {{ old('nature') == 'officiel' ? 'selected' : '' }}>Officiel</option>
                                    <option value="personnel" {{ old('nature') == 'personnel' ? 'selected' : '' }}>Personnel</option>
                                    <option value="commercial" {{ old('nature') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                                    <option value="legal" {{ old('nature') == 'legal' ? 'selected' : '' }}>Légal</option>
                                    <option value="urgent" {{ old('nature') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="reference_number" class="form-label">Référence <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="Enter reference" value="{{ old('reference_number') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="titre" name="titre" placeholder="Enter title" value="{{ old('titre') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="file" class="form-label">Fichier</label>
                                <input type="file" class="form-control" id="file" name="file">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required>{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function updateForm() {
        const type = document.getElementById('type').value;
        const entityLabel = document.getElementById('entity-label');
        const dateLabel = document.getElementById('date-label');
        const entitySelect = document.getElementById('entity_id');
        const dateField = document.getElementById('date_field');
        const defaultOption = document.getElementById('default-option');

        if (type === 'entrant') {
            entityLabel.textContent = 'Expéditeur';
            dateLabel.textContent = 'Reçu le';
            defaultOption.textContent = 'Sélectionner Expéditeur';
            entitySelect.setAttribute('name', 'expediteur_id');
            dateField.setAttribute('name', 'date_reception');
        } else {
            entityLabel.textContent = 'Destinataire';
            dateLabel.textContent = 'Envoyé le';
            defaultOption.textContent = 'Sélectionner Destinataire';
            entitySelect.setAttribute('name', 'destinataire_id');
            dateField.setAttribute('name', 'date_envoi');
        }
    }

    function update() {
        var statutId = document.getElementById('statut_id').value;
        if (statutId == 5) {
            document.getElementById('commentaire-container').style.display = 'block';
        } else {
            document.getElementById('commentaire-container').style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateForm();
        update();
    });
</script>
