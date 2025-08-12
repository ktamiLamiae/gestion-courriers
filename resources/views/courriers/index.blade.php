<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">List of Courriers</h4>
        </div>
        <div class="col-auto">
            <a href="{{ route('courriers.create') }}" class="btn btn-sm btn-primary d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Add New Courrier">
                <i class="la la-plus-circle" style="font-size: 22px;"></i>
                <span class="ms-2">Add Courrier</span>
            </a>
        </div>
    </div>
    <x-alerts />

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Courriers</h5>
                    <form action="{{ route('courriers.index') }}" method="GET" class="d-flex align-items-center">
                        <select name="type" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">All Types</option>
                            <option value="entrant" {{ request('type') == 'entrant' ? 'selected' : '' }}>Entrant</option>
                            <option value="sortant" {{ request('type') == 'sortant' ? 'selected' : '' }}>Sortant</option>
                        </select>
                        <select name="department" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="search" class="form-control me-2" placeholder="Search by reference or title" value="{{ request('search') }}" style="width: 250px; height: 35px;">
                        <button type="submit" class="btn btn-sm btn-light text-primary d-flex align-items-center">
                            <i class="la la-filter" style="font-size: 22px;"></i>
                            <span class="ms-2">Filter</span>
                        </button>
                        <a href="{{ route('courriers.index') }}" class="btn btn-sm btn-light text-secondary ms-2 d-flex align-items-center">
                            <i class="la la-undo" style="font-size: 22px;"></i>
                            <span class="ms-2">Reset</span>
                        </a>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Reference</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Pièces Jointes</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($courriers as $courrier)
                                    <tr>
                                        <td>{{ $courrier->reference_number }}</td>
                                        <td>{{ $courrier->titre }}</td>
                                        <td>{{ ucfirst($courrier->type) }}</td>
                                        <td>{{ $courrier->department->name ?? 'N/A' }}</td>
                                        {{-- <td>{{ $courrier->status->name ?? 'N/A' }}</td> --}}
                                        <td>
                                            @if ($courrier->type === 'entrant')
                                                {{ $courrier->date_reception ? $courrier->date_reception->format('d/m/Y') : 'N/A' }}
                                            @else
                                                {{ $courrier->date_envoi ? $courrier->date_envoi->format('d/m/Y') : 'N/A' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($courrier->pieceJointe)
                                            <a href="{{ Storage::url($courrier->pieceJointe->file_path) }}" target="_blank" class="badge bg-light text-dark">
                                                📎 Voir
                                            </a>
                                            @else
                                                <span class="badge bg-secondary">Aucune</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="button-container">
                                                <a href="{{ route('courriers.show', $courrier) }}" class="btn btn-sm btn-light text-info" data-bs-toggle="tooltip" data-bs-placement="top" title="View Courrier">
                                                    <i class="la la-eye" style="font-size: 22px;"></i>
                                                </a>
                                                @if(auth()->user()->role->name !== 'agent')
                                                    <a href="{{ route('courriers.edit', $courrier) }}" class="btn btn-sm btn-light text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Courrier">
                                                        <i class="la la-edit" style="font-size: 22px;"></i>
                                                    </a>
                                                    <form action="{{ route('courriers.destroy', $courrier) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-light text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Courrier">
                                                            <i class="la la-trash" style="font-size: 22px;"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No courriers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $courriers->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
