<x-employe-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">Liste des Courriers</h4>
        </div>
    </div>

    <x-alerts />

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Courriers</h5>
                    <form action="{{ route('employe.courriers.index') }}" method="GET" class="d-flex align-items-center">
                        <!-- Type filter dropdown -->
                        <select name="type" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">Tous Types</option>
                            <option value="entrant" {{ request('type') == 'entrant' ? 'selected' : '' }}>Entrant</option>
                            <option value="sortant" {{ request('type') == 'sortant' ? 'selected' : '' }}>Sortant</option>
                        </select>
                        <!-- Search input -->
                        <input type="text" name="search" class="form-control me-2" placeholder="Rechercher un courrier..." value="{{ request('search') }}" style="width: 250px; height: 35px;">
                        <!-- Submit button -->
                        <button type="submit" class="btn btn-sm btn-light text-primary d-flex align-items-center">
                            <i class="la la-filter" style="font-size: 22px;"></i>
                            <span class="ms-2">Filtrer</span>
                        </button>
                        <!-- Reset button -->
                        <a href="{{ route('employe.courriers.index') }}" class="btn btn-sm btn-light text-secondary ms-2 d-flex align-items-center">
                            <i class="la la-undo" style="font-size: 22px;"></i>
                            <span class="ms-2">Réinitialiser</span>
                        </a>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Référence</th>
                                    <th scope="col">Titre</th>
                                    <th scope="col">Statut</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courriers as $courrier)
                                    <tr>
                                        <td>{{ $courrier->reference_number }}</td>
                                        <td>{{ $courrier->titre }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $courrier->status->nom ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="button-container">
                                                <a href="{{ route('employe.courriers.show', $courrier->id) }}" class="btn btn-sm btn-light text-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Voir Courrier">
                                                    <i class="la la-eye" style="font-size: 22px;"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $courriers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-employe-layout>
