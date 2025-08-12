<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">Liste des Congés</h4>
        </div>
    </div>  
   <x-alerts />

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Congés des Employés</h5>
                    <form action="{{ route('conges.conges') }}" method="GET" class="d-flex align-items-center">
                        {{-- <input type="text" name="search" class="form-control me-2" placeholder="Rechercher par matricule ou nom" value="{{ request('search') }}" style="width: 250px; height: 35px;"> --}}
                        
                        <select name="department" class="form-select me-2" style="width: 200px; height: 35px;">
                            <option value="">Sélectionner un Département</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    
                        <button type="submit" class="btn btn-sm btn-light text-primary d-flex align-items-center">
                            <i class="la la-filter" style="font-size: 22px;"></i>
                            <span class="ms-2">Filtrer</span>
                        </button>
                    </form>
                    
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Département</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($conges as $conge)
                                    <tr>
                                        <td>{{ $conge->user->name }}</td>
                                        <td>{{ $conge->user->department->name }}</td>
                                        <td>
                                            <a href="{{ route('conges.edit', $conge) }}" class="btn btn-sm btn-light text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                                <i class="la la-edit" style="font-size: 22px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $conges->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
