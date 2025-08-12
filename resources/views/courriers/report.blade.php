<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title d-flex align-items-center">
                Rapport des Courriers
            </h4>
        </div>
    </div>
    <div class="row mb-4">
        <form method="GET" action="{{ route('courriers.reports') }}" class="d-flex justify-content-center align-items-end gap-3 flex-wrap">
            <div>
                <label for="month" class="form-label d-flex align-items-center gap-1">
                    <i class="la la-calendar text-secondary"></i> Mois
                </label>
                <input type="month" id="month" name="month" class="form-control" value="{{ request()->month }}" min="2020-01">
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="submit" name="export" value="pdf" class="btn btn-light border d-flex align-items-center gap-2">
                    <i class="la la-file-pdf text-danger"></i> <span>PDF</span>
                </button>
            </div>
        </form>
        
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body"> 
                    <h5 class="card-title">Rapport</h5>
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col"><i class="la la-envelope text-secondary"></i> Type de Courrier</th>
                                    <th scope="col"><i class="la la-sort-numeric-up text-secondary"></i> Nombre</th>
                                </tr>
                            </thead>
                            <tbody id="report-body">
                                <tr>
                                    <td><i class="la la-inbox text-primary"></i> Entrant</td>
                                    <td id="count-entrant">0</td>
                                </tr>
                                <tr>
                                    <td><i class="la la-paper-plane text-success"></i> Sortant</td>
                                    <td id="count-sortant">0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>