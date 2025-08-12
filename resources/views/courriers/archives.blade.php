<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">List of Archived Courriers</h4>
        </div>
        <div class="col-auto">
            <a href="{{ route('courriers.index') }}" class="btn btn-sm btn-secondary d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Back to Courriers List">
                <i class="la la-arrow-left" style="font-size: 22px;"></i>
                <span class="ms-2">Back to List</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Archived Courriers</h5>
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
                                @forelse ($courriers as $archive)
                                    <tr>
                                        <td>{{ $archive->courrier->reference_number }}</td>
                                        <td>{{ $archive->courrier->titre }}</td>
                                        <td>{{ ucfirst($archive->courrier->type) }}</td>
                                        <td>{{ $archive->courrier->department->name ?? 'N/A' }}</td>
                                        <td>
                                            @if ($archive->courrier->type === 'entrant')
                                                {{ $archive->courrier->date_reception ? $archive->courrier->date_reception->format('d/m/Y') : 'N/A' }}
                                            @else
                                                {{ $archive->courrier->date_envoi ? $archive->courrier->date_envoi->format('d/m/Y') : 'N/A' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($archive->courrier->pieceJointe)
                                                <a href="{{ Storage::url($archive->courrier->pieceJointe->file_path) }}" target="_blank" class="badge bg-light text-dark">
                                                    📎 Voir
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Aucune</span>
                                            @endif
                                        </td>
                                        <td>
                                           <div class="button-container">
                                                <a href="{{ route('courriers.show', $archive->courrier) }}" class="btn btn-sm btn-light text-info" data-bs-toggle="tooltip" data-bs-placement="top" title="View Courrier">
                                                    <i class="la la-eye" style="font-size: 22px;"></i>
                                                </a>
                                                {{-- <a href="{{ route('courriers.edit', $archive->courrier) }}" class="btn btn-sm btn-light text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Courrier">
                                                    <i class="la la-edit" style="font-size: 22px;"></i>
                                                </a> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No archived courriers found.</td>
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
