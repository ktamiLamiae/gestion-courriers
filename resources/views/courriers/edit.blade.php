<x-app-layout>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="page-title">Edit Courrier</h4>
        </div>
        <div class="col-auto">
            <span class="text-muted">
                <a href="{{ url('/') }}" class="text-decoration-none">Home</a> /
                <a href="{{ route('courriers.index') }}" class="text-decoration-none">Courriers</a> /
                Edit Courrier
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Edit Courrier</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('courriers.update', $courrier->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4">
                                <label for="type" class="form-label">Type de courrier <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="type" name="type" onchange="updateForm()"
                                    required>
                                    <option value="entrant" {{ $courrier->type == 'entrant' ? 'selected' : '' }}>Entrant
                                    </option>
                                    <option value="sortant" {{ $courrier->type == 'sortant' ? 'selected' : '' }}>Sortant
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="entity_id" class="form-label">
                                    <span
                                        id="entity-label">{{ $courrier->type == 'entrant' ? 'Expéditeur' : 'Destinataire' }}</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="entity_id"
                                    name="{{ $courrier->type == 'entrant' ? 'expediteur_id' : 'destinataire_id' }}"
                                    required>
                                    <option id="default-option" selected disabled>
                                        {{ $courrier->type == 'entrant' ? 'Sélectionner Expéditeur' : 'Sélectionner Destinataire' }}
                                    </option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ $courrier->expediteur_id == $user->id || $courrier->destinataire_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="date_field" class="form-label">
                                    <span
                                        id="date-label">{{ $courrier->type == 'entrant' ? 'Reçu le' : 'Envoyé le' }}</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="date_field"
                                    name="{{ $courrier->type == 'entrant' ? 'date_reception' : 'date_envoi' }}"
                                    value="{{ $courrier->type == 'entrant' ? \Carbon\Carbon::parse($courrier->date_reception)->format('Y-m-d') : \Carbon\Carbon::parse($courrier->date_envoi)->format('Y-m-d') }}"
                                    required>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="statut_id" class="form-label">Statut <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="statut_id" name="statut_id" onchange="update()" required>
                                    <option selected disabled>Select Statut</option>
                                    @foreach ($statuts as $statut)
                                        <option value="{{ $statut->id }}"
                                            {{ $courrier->statut_id == $statut->id ? 'selected' : '' }}>
                                            {{ $statut->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-3" id="commentaire-container" style="display: none;">
                                <label for="commentaire" class="form-label">Commentaire sur le refus</label>
                                <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Entrez votre commentaire ici"></textarea>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="department_id" class="form-label">Department <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                    <option selected disabled>Choose Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ $courrier->department_id == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="nature" class="form-label">Nature <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="nature" name="nature" required>
                                    <option selected disabled>Select Nature</option>
                                    <option value="administratif"
                                        {{ $courrier->nature == 'administratif' ? 'selected' : '' }}>Administratif
                                    </option>
                                    <option value="officiel" {{ $courrier->nature == 'officiel' ? 'selected' : '' }}>
                                        Officiel</option>
                                    <option value="personnel" {{ $courrier->nature == 'personnel' ? 'selected' : '' }}>
                                        Personnel</option>
                                    <option value="commercial"
                                        {{ $courrier->nature == 'commercial' ? 'selected' : '' }}>Commercial</option>
                                    <option value="legal" {{ $courrier->nature == 'legal' ? 'selected' : '' }}>Légal
                                    </option>
                                    <option value="urgent" {{ $courrier->nature == 'urgent' ? 'selected' : '' }}>Urgent
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="reference_number" class="form-label">Référence <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="reference_number" name="reference_number"
                                    value="{{ old('reference_number', $courrier->reference_number) }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="titre" class="form-label">Titre <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="titre" name="titre"
                                    value="{{ old('titre', $courrier->titre) }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="file" class="form-label">Fichier</label>
                                <input type="file" class="form-control" id="file" name="file">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $courrier->description) }}</textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button class="btn btn-sm btn-primary" type="submit">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
            } else {
                entityLabel.textContent = 'Destinataire';
                dateLabel.textContent = 'Envoyé le';
                defaultOption.textContent = 'Sélectionner Destinataire';
            }

            entitySelect.setAttribute('name', type === 'entrant' ? 'expediteur_id' : 'destinataire_id');
            dateField.setAttribute('name', type === 'entrant' ? 'date_reception' : 'date_envoi');
        }
        function update() {
            var statutId = document.getElementById('statut_id').value;
            if (statutId == 5) {
                document.getElementById('commentaire-container').style.display = 'block';
            } else {
                document.getElementById('commentaire-container').style.display = 'none';
            }
        }
    </script>
</x-app-layout>
