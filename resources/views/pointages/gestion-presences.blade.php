<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">Gestion des Présences, Absences et Congés</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Liste des Employés</h5>
                    <form action="{{ route('gestion-presences.gp') }}" method="GET" class="d-flex align-items-center">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search by name"
                            value="{{ request('search') }}" style="width: 250px; height: 35px;">
                        <select name="department" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-light text-primary d-flex align-items-center">
                            <i class="la la-filter" style="font-size: 22px;"></i>
                            <span class="ms-2">Filter</span>
                        </button>
                        <a href="{{ route('gestion-presences.gp') }}"
                            class="btn btn-sm btn-light text-secondary ms-2 d-flex align-items-center">
                            <i class="la la-undo" style="font-size: 22px;"></i>
                            <span class="ms-2">Reset</span>
                        </a>
                    </form>
                </div>

                <div class="card-body">
                    <form action="{{ route('gestion-presences.store') }}" method="POST" id="pointage-form">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Nom de l'Employé</th>
                                        <th scope="col">Département</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Heure d'Entrée</th>
                                        <th scope="col">Heure de Sortie</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($employees as $employee)
                                        <tr>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->department->name }}</td>
                                            <td>
                                                <input type="date" name="date_range" id="date_range" class="form-control date-input"
                                                    value="{{ now()->format('Y-m-d') }}">
                                            </td>
                                            <td>
                                                <select name="type" class="form-select"
                                                    onchange="toggleFields(this)">
                                                    <option value="presence">Présence</option>
                                                    <option value="absence">Absence</option>
                                                    <option value="conge">Congé</option>
                                                </select>
                                            </td>
                                            <td class="heure-field">
                                                <input type="time" name="heure_entree" class="form-control"
                                                    value="{{ old('heure_entree') }}" disabled>
                                            </td>
                                            <td class="heure-field">
                                                <input type="time" name="heure_sortie" class="form-control"
                                                    value="{{ old('heure_sortie') }}" disabled>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary save-pointage"
                                                    data-employee-id="{{ $employee->id }}">
                                                    Enregistrer
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- <button type="button" class="btn btn-sm btn-success" id="save-all">
                            Enregistrer tous les pointages
                        </button> --}}
                    </form>
                    <div class="mt-3">
                        {{ $employees->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    function toggleFields(selectElement) {
        const row = selectElement.closest('tr');
        const heureEntreeField = row.querySelector('input[name="heure_entree"]');
        const heureSortieField = row.querySelector('input[name="heure_sortie"]');
        const motifField = row.querySelector('input[name="motif"]');
        const typeCongeField = row.querySelector('input[name="type_conge"]');

        const type = selectElement.value;

        if (type === 'presence') {
            heureEntreeField.disabled = false;
            heureSortieField.disabled = false;
        } else {
            heureEntreeField.disabled = true;
            heureSortieField.disabled = true;
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('select[name="type"]');
        selects.forEach(select => toggleFields(select));
    });
    document.addEventListener('DOMContentLoaded', function() {
        const saveButtons = document.querySelectorAll('.save-pointage');

        saveButtons.forEach(button => {
            button.addEventListener('click', function() {
                const row = button.closest('tr');
                const date = row.querySelector('input[name="date_range"]').value;
                // console.log(date);
                const type = row.querySelector('select[name="type"]').value;
                const heureEntree = row.querySelector('input[name="heure_entree"]').value;
                const heureSortie = row.querySelector('input[name="heure_sortie"]').value;

                const formData = {
                    date: date,
                    type: type,
                    heure_entree: heureEntree,
                    heure_sortie: heureSortie,
                    user_id: button.getAttribute('data-employee-id')
                };
                axios.post('/pointages/gestion-presences/store', formData)
                    .then(response => {
                        const row = button.closest('tr');
                        row.classList.add('bg-success', 'text-white');
                        setTimeout(() => row.classList.remove('bg-success', 'text-white'),
                            3000);
                        alert(response.data.message);
                    })
                    .catch(error => {
                        if (error.response && error.response.status === 409) {
                            alert(error.response.data.message);
                        } else {
                            alert('Une erreur est survenue. Veuillez réessayer.');
                        }
                    });

            });
        });
    });
</script>